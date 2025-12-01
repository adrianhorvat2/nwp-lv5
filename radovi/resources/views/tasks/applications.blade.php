<!DOCTYPE html>
<html>
<head>
    <title>{{ __('tasks.applications_title') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { padding: 8px 16px; margin: 2px; text-decoration: none; color: white; border: none; cursor: pointer; display: inline-block; }
        .btn-success { background-color: #28a745; }
        .btn-success:hover { background-color: #218838; }
        .btn-danger { background-color: #dc3545; }
        .btn-secondary { background-color: #6c757d; }
        .success { color: green; background: #d4edda; padding: 10px; margin-bottom: 10px; }
        .error { color: red; background: #f8d7da; padding: 10px; margin-bottom: 10px; }
        .lang-switcher { margin-bottom: 20px; }
        .lang-switcher a { margin-right: 10px; }
        .task-info { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .task-info h2 { margin-top: 0; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-success { background-color: #28a745; color: white; }
        .badge-warning { background-color: #ffc107; color: black; }
        .badge-danger { background-color: #dc3545; color: white; }
        .badge-secondary { background-color: #6c757d; color: white; }
        .badge-primary { background-color: #007bff; color: white; }
        a.back-link { display: inline-block; margin-bottom: 15px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ddd; }
        .header-right { display: flex; align-items: center; gap: 15px; }
        .user-info { color: #666; }
        .priority-info { background: #fff3cd; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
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

    <a href="{{ route('tasks.index') }}" class="back-link">{{ __('tasks.back_to_list') }}</a>

    <h1>{{ __('tasks.applications_title') }}</h1>

    <div class="task-info">
        <h2>{{ $task->naziv_rada }}</h2>
        <p><strong>{{ __('tasks.naziv_rada_engleski') }}:</strong> {{ $task->naziv_rada_engleski }}</p>
        <p><strong>{{ __('tasks.tip_studija') }}:</strong> {{ __('tasks.' . $task->tip_studija) }}</p>
        @if($task->acceptedStudent)
            <p><strong>{{ __('tasks.accepted_student') }}:</strong> 
                <span class="badge badge-success">{{ $task->acceptedStudent->name }} ({{ $task->acceptedStudent->email }})</span>
            </p>
        @endif
    </div>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <table>
        <tr>
            <th>{{ __('tasks.priority') }}</th>
            <th>{{ __('tasks.student_name') }}</th>
            <th>{{ __('tasks.student_email') }}</th>
            <th>{{ __('tasks.application_date') }}</th>
            <th>{{ __('tasks.status') }}</th>
            <th>{{ __('tasks.actions') }}</th>
        </tr>
        @forelse($task->applications as $application)
        <tr>
            <td>
                <span class="badge {{ $application->priority == 1 ? 'badge-primary' : 'badge-secondary' }}">
                    {{ $application->priority }}
                </span>
            </td>
            <td>{{ $application->student->name }}</td>
            <td>{{ $application->student->email }}</td>
            <td>{{ $application->created_at->format('d.m.Y H:i') }}</td>
            <td>
                @if($application->status === 'pending')
                    <span class="badge badge-warning">{{ __('tasks.pending') }}</span>
                @elseif($application->status === 'accepted')
                    <span class="badge badge-success">{{ __('tasks.accepted') }}</span>
                @else
                    <span class="badge badge-danger">{{ __('tasks.rejected') }}</span>
                @endif
            </td>
            <td>
                @if($application->status === 'pending' && !$task->acceptedStudent)
                    @if($application->priority == 1)
                        <form action="{{ route('tasks.accept', [$task, $application]) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('{{ __('tasks.confirm_delete') }}')">{{ __('tasks.accept') }}</button>
                        </form>
                    @else
                        <span class="badge badge-secondary" title="{{ __('tasks.only_priority_one') }}">{{ __('tasks.only_priority_one') }}</span>
                    @endif
                @elseif($application->status === 'accepted')
                    <span class="badge badge-success">✓</span>
                @else
                    -
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">{{ __('tasks.no_applications') }}</td>
        </tr>
        @endforelse
    </table>
</body>
</html>
