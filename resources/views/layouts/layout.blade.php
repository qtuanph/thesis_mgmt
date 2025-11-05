<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản lý Đồ án Tốt nghiệp - CSE')</title>
    @vite([ 'resources/css/app.css', 'resources/js/app.js' ])
    @yield('extra-styles')
    
    <!-- FIX FONT RENDERING GLOBALLY -->
    <style>
        * {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif !important;
        }
        
        /* Fix Vietnamese font rendering */
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
        
        /* Fix uppercase text issues */
        .text-uppercase {
            text-transform: none !important;
        }
        
        /* Fix display titles */
        .display-1, .display-2, .display-3, .display-4, .display-5, .display-6 {
            font-weight: 700;
            line-height: 1.2;
        }
    </style>
</head>
<body>
    @yield('content')

    
</body>
</html>