<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Akun - Monitoring Tol</title>
</head>
<body>

    <h2>Form Registrasi Akun</h2>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/register') }}" method="POST">
        @csrf <div>
            <label>Nama Lengkap:</label><br>
            <input type="text" name="nama" value="{{ old('nama') }}" required>
        </div><br>

        <div>
            <label>Username:</label><br>
            <input type="text" name="username" value="{{ old('username') }}" required>
        </div><br>

        <div>
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </div><br>

        <div>
            <label>Role / Jabatan:</label><br>
            <select name="role" required>
                <option value="">-- Pilih Role --</option>
                <option value="manager">Manager</option>
                <option value="supervisor">Supervisor (SPV)</option>
            </select>
        </div><br>

        <button type="submit">Daftarkan Akun</button>
    </form>

</body>
</html>