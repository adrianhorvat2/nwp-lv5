<!DOCTYPE html>
<html>
<head>
    <title>Upravljanje korisnicima</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .success { color: green; background: #d4edda; padding: 10px; margin-bottom: 10px; }
        .btn { padding: 8px 16px; margin: 2px; text-decoration: none; color: white; border: none; cursor: pointer; display: inline-block; }
        .btn-danger { background-color: #dc3545; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ddd; }
        .header-right { display: flex; align-items: center; gap: 15px; }
        .user-info { color: #666; }
        .lang-switcher a { margin-right: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div></div>
        <div class="header-right">
            <span class="user-info">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>

    <h1>Upravljanje korisnicima</h1>
    
    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <th>Ime</th>
            <th>Email</th>
            <th>Uloga</th>
            <th>Akcija</th>
        </tr>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>
                <form action="{{ route('admin.users.updateRole', $user) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="role">
                        <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>Student</option>
                        <option value="nastavnik" {{ $user->role == 'nastavnik' ? 'selected' : '' }}>Nastavnik</option>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    <button type="submit">Spremi</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>