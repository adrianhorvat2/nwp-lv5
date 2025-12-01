<!DOCTYPE html>
<html>
<head>
    <title>{{ __('tasks.title') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { padding: 8px 16px; margin: 2px; text-decoration: none; color: white; border: none; cursor: pointer; display: inline-block; }
        .btn-primary { background-color: #007bff; }
        .btn-warning { background-color: #ffc107; color: black; }
        .btn-danger { background-color: #dc3545; }
        .btn-info { background-color: #17a2b8; }
        .success { color: green; background: #d4edda; padding: 10px; margin-bottom: 10px; }
        .lang-switcher { margin-bottom: 20px; }
        .lang-switcher a { margin-right: 10px; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-success { background-color: #28a745; color: white; }
        .badge-warning { background-color: #ffc107; color: black; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ddd; }
        .header-right { display: flex; align-items: center; gap: 15px; }
        .user-info { color: #666; }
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

    <h1>{{ __('tasks.title') }}</h1>
    
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">{{ __('tasks.add_new') }}</a>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <th>{{ __('tasks.naziv_rada') }}</th>
            <th>{{ __('tasks.naziv_rada_engleski') }}</th>
            <th>{{ __('tasks.tip_studija') }}</th>
            <th>{{ __('tasks.applications_count') }}</th>
            <th>{{ __('tasks.accepted_student') }}</th>
            <th>{{ __('tasks.actions') }}</th>
        </tr>
        @forelse($tasks as $task)
        <tr>
            <td>{{ $task->naziv_rada }}</td>
            <td>{{ $task->naziv_rada_engleski }}</td>
            <td>{{ __('tasks.' . $task->tip_studija) }}</td>
            <td>
                <span class="badge {{ $task->applications->count() > 0 ? 'badge-warning' : '' }}">
                    {{ $task->applications->count() }}
                </span>
            </td>
            <td>
                @if($task->acceptedStudent)
                    <span class="badge badge-success">{{ $task->acceptedStudent->name }}</span>
                @else
                    -
                @endif
            </td>
            <td>
                <a href="{{ route('tasks.applications', $task) }}" class="btn btn-info">{{ __('tasks.view_applications') }} ({{ $task->applications->count() }})</a>
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">{{ __('tasks.edit') }}</a>
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('{{ __('tasks.confirm_delete') }}')">{{ __('tasks.delete') }}</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">{{ __('tasks.no_tasks') }}</td>
        </tr>
        @endforelse
    </table>
</body>
</html>