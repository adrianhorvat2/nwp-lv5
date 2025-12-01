<!DOCTYPE html>
<html>
<head>
    <title>{{ __('tasks.my_applications') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { padding: 8px 16px; margin: 2px; text-decoration: none; color: white; border: none; cursor: pointer; display: inline-block; }
        .btn-success { background-color: #28a745; }
        .btn-danger { background-color: #dc3545; }
        .btn-primary { background-color: #007bff; }
        .btn-secondary { background-color: #6c757d; }
        .lang-switcher { margin-bottom: 20px; }
        .lang-switcher a { margin-right: 10px; }
        .success { color: green; background: #d4edda; padding: 10px; margin-bottom: 10px; }
        .error { color: red; background: #f8d7da; padding: 10px; margin-bottom: 10px; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-warning { background-color: #ffc107; color: black; }
        .badge-success { background-color: #28a745; color: white; }
        .badge-danger { background-color: #dc3545; color: white; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ddd; }
        .header-right { display: flex; align-items: center; gap: 15px; }
        .user-info { color: #666; }
        .info-box { background: #e7f3ff; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .nav-links { margin-bottom: 20px; }
        .nav-links a { margin-right: 15px; }
        select { padding: 5px; }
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

    <div class="nav-links">
        <a href="{{ route('student.tasks.available') }}" class="btn btn-secondary">{{ __('tasks.available_title') }}</a>
        <a href="{{ route('student.my-applications') }}" class="btn btn-primary">{{ __('tasks.my_applications') }}</a>
    </div>

    <h1>{{ __('tasks.my_applications') }}</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if($applications->count() > 0)
    <form action="{{ route('student.applications.priorities') }}" method="POST">
        @csrf
        <table>
            <tr>
                <th>{{ __('tasks.priority') }}</th>
                <th>{{ __('tasks.naziv_rada') }}</th>
                <th>{{ __('tasks.mentor') }}</th>
                <th>{{ __('tasks.tip_studija') }}</th>
                <th>{{ __('tasks.status') }}</th>
                <th>{{ __('tasks.actions') }}</th>
            </tr>
            @foreach($applications as $application)
            <tr>
                <td>
                    @if($application->status === 'pending')
                        <select name="priorities[{{ $application->id }}]">
                            @for($i = 1; $i <= $applications->count(); $i++)
                                <option value="{{ $i }}" {{ $application->priority == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    @else
                        {{ $application->priority }}
                    @endif
                </td>
                <td>{{ $application->task->naziv_rada }}</td>
                <td>{{ $application->task->user->name }}</td>
                <td>{{ __('tasks.' . $application->task->tip_studija) }}</td>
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
                    @if($application->status === 'pending')
                        <button type="button" class="btn btn-danger" onclick="if(confirm('{{ __('tasks.confirm_delete') }}')) document.getElementById('withdraw-{{ $application->id }}').submit();">
                            {{ __('tasks.withdraw') }}
                        </button>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </table>
        
        @if($applications->where('status', 'pending')->count() > 0)
            <button type="submit" class="btn btn-success" style="margin-top: 15px;">{{ __('tasks.save_priorities') }}</button>
        @endif
    </form>

    @foreach($applications->where('status', 'pending') as $application)
        <form id="withdraw-{{ $application->id }}" action="{{ route('student.applications.withdraw', $application) }}" method="POST" style="display:none;">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    @else
        <p>{{ __('tasks.no_my_applications') }}</p>
    @endif
</body>
</html>
