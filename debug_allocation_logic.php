<?php

use App\Models\Batch;
use App\Models\User;
use App\Models\Project;

$batchId = 10;
$batch = Batch::findOrFail($batchId);
$lecturers = $batch->lecturers;
$lecturerIds = $lecturers->pluck('id')->toArray();

// Load Check
$lecturerLoad = array_fill_keys($lecturerIds, 0);
$existingLoads = Project::where('batch_id', $batchId)
    ->whereIn('supervisor_id1', $lecturerIds)
    ->selectRaw('supervisor_id1, COUNT(*) as cnt')
    ->groupBy('supervisor_id1')
    ->pluck('cnt', 'supervisor_id1')
    ->toArray();
foreach ($existingLoads as $lecId => $cnt) {
    $lecturerLoad[$lecId] = $cnt;
}

$output = "";
$output .= "Initial Load: " . json_encode($lecturerLoad) . "\n";

// Students
$students = User::whereHas('studentBatches', fn($q) => $q->where('batch_id', $batchId))
    ->with([
        'projects' => fn($q) => $q->where('batch_id', $batchId), 
        'aspirations' => fn($q) => $q->where('batch_id', $batchId)
    ])
    ->get()
    ->sortBy(function($student) {
        $asp = $student->aspirations->first();
        return $asp ? '0_'.$asp->created_at : '1_9999';
    });

$totalStudents = $students->count();
$limit = ceil($totalStudents / count($lecturerIds));

$output .= "Total Students: $totalStudents. Limit: $limit\n";

foreach ($students as $student) {
    $output .= "\n--------------------------------------------------\n";
    $output .= "Processing Student: {$student->username} (ID: {$student->id})\n";
    
    $currentProject = $student->projects->first();
    $output .= "Current Project: " . ($currentProject ? "ID {$currentProject->id}, Sup1: " . ($currentProject->supervisor_id1 ?? 'NULL') : "NONE") . "\n";
    
    // SKIP CHECK
    if ($currentProject && !empty($currentProject->supervisor_id1)) {
        $output .= "=> SKIPPED (Already has supervisor)\n";
        continue;
    }
    
    $aspiration = $student->aspirations->first();
    $output .= "Aspiration: " . ($aspiration ? "Yes (L1: {$aspiration->lecturer_id_1}, L2: {$aspiration->lecturer_id_2})" : "No") . "\n";
    
    $assignedLecId = null;
    
    // Priority 1
    if ($aspiration) {
        $l1 = $aspiration->lecturer_id_1;
        $l2 = $aspiration->lecturer_id_2;
        
        $load1 = $lecturerLoad[$l1] ?? 999;
        $load2 = $lecturerLoad[$l2] ?? 999;
        
        $output .= "Check NV1 (Lec $l1): Load $load1 vs Limit $limit\n";
        if ($l1 && $load1 < $limit) {
            $assignedLecId = $l1;
            $output .= "=> Matched NV1\n";
        } elseif ($l2 && $load2 < $limit) {
            $assignedLecId = $l2;
            $output .= "=> Matched NV2\n";
        }
    }
    
    // Priority 2
    if (!$assignedLecId) {
        asort($lecturerLoad);
        $output .= "Sorted Load for Random: " . json_encode($lecturerLoad) . "\n";
        $assignedLecId = array_key_first($lecturerLoad);
        $output .= "=> Random Pick: $assignedLecId\n";
    }
    
    if ($assignedLecId) {
        $lecturerLoad[$assignedLecId]++;
        $output .= "=> FINAL ASSIGNMENT: $assignedLecId (New Load: {$lecturerLoad[$assignedLecId]})\n";
    } else {
        $output .= "=> FAILED TO ASSIGN\n";
    }
}

file_put_contents('debug_result.txt', $output);
echo "Debug finished. Result written to debug_result.txt\n";
