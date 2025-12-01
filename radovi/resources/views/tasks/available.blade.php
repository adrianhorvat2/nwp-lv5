<!DOCTYPE html>
<html>
<head>
    <title>{{ __('tasks.available_title') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { padding: 8px 16px; margin: 2px; text-decoration: none; color: white; border: none; cursor: pointer; display: inline-block; }
        .btn-success { background-color: #28a745; }
        .btn-success:hover { background-color: #218838; }
        .btn-secondary { background-color: #6c757d; }
        .btn-primary { background-color: #007bff; }
        .btn-danger { background-color: #dc3545; }
        .lang-switcher { margin-bottom: 20px; }
        .lang-switcher a { margin-right: 10px; }
        .task-details { font-size: 12px; color: #666; margin-top: 5px; }
        .success { color: green; background: #d4edda; padding: 10px; margin-bottom: 10px; }
        .error { color: red; background: #f8d7da; padding: 10px; margin-bottom: 10px; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; background-color: #17a2b8; color: white; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ddd; }
        .header-right { display: flex; align-items: center; gap: 15px; }
        .user-info { color: #666; }
        .info-box { background: #e7f3ff; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .nav-links { margin-bottom: 20px; }
        .nav-links a { margin-right: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="lang-switcher">
            <a href="{{ route('language.switch', 'hr') }}">🇭🇷 Hrvatski</a>
            <a href="{{ route('language.switch', 'en') }}">🇬🇧 English</a>
        </div>
        <div class="header-right">
            <span class="user-info">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>

    <div class="nav-links">
        <a href="{{ route('student.tasks.available') }}" class="btn btn-primary">{{ __('tasks.available_title') }}</a>
        <a href="{{ route('student.my-applications') }}" class="btn btn-secondary">{{ __('tasks.my_applications') }}</a>
    </div>

    <h1>{{ __('tasks.available_title') }}</h1>

    <div class="info-box">
        <strong>{{ __('tasks.applications_remaining') }}:</strong> {{ 5 - $appliedCount }} / 5
    </div>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <table>
        <tr>
            <th>{{ __('tasks.naziv_rada') }}</th>
            <th>{{ __('tasks.naziv_rada_engleski') }}</th>
            <th>{{ __('tasks.tip_studija') }}</th>
            <th>{{ __('tasks.mentor') }}</th>
            <th>{{ __('tasks.zadatak_rada') }}</th>
            <th>{{ __('tasks.actions') }}</th>
        </tr>
        @forelse($tasks as $task)
        <tr>
            <td>{{ $task->naziv_rada }}</td>
            <td>{{ $task->naziv_rada_engleski }}</td>
            <td>{{ __('tasks.' . $task->tip_studija) }}</td>
            <td>{{ $task->user->name }}</td>
            <td>
                <div class="task-details">{{ Str::limit($task->zadatak_rada, 100) }}</div>
            </td>
            <td>
                @if($myApplications->has($task->id))
                    <span class="badge">{{ __('tasks.applied') }} ({{ __('tasks.priority') }}: {{ $myApplications[$task->id]->priority }})</span>
                @elseif($canApply)
                    <form action="{{ route('student.tasks.apply', $task) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success">{{ __('tasks.apply') }}</button>
                    </form>
                @else
                    <span class="badge btn-secondary">{{ __('tasks.max_applications_reached') }}</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">{{ __('tasks.no_available_tasks') }}</td>
        </tr>
        @endforelse
    </table>
</body>
</html>