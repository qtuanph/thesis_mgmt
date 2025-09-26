<div class="container">
    <h1>Đổi mật khẩu</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color:red">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('auth.profile.change-password.submit') }}" method="POST">
        @csrf
        <label>Mật khẩu hiện tại:</label><br>
        <input type="password" name="current_password" required><br><br>

        <label>Mật khẩu mới:</label><br>
        <input type="password" name="new_password" required><br><br>

        <label>Xác nhận mật khẩu mới:</label><br>
        <input type="password" name="new_password_confirmation" required><br><br>

        <button type="submit">Đổi mật khẩu</button>
    </form>
</div>
