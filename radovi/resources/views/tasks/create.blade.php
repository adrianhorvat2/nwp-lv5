<!DOCTYPE html>
<html>
<head>
    <title>{{ __('tasks.create_title') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 600px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px; }
        textarea { height: 150px; }
        .btn { padding: 10px 20px; margin-top: 20px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        .btn:hover { background-color: #45a049; }
        .error { color: red; font-size: 12px; }
        a { display: inline-block; margin-top: 10px; }
        .lang-switcher { margin-bottom: 20px; }
        .lang-switcher a { margin-right: 10px; }
    </style>
</head>
<body>
    <div class="lang-switcher">
        <a href="{{ route('language.switch', 'hr') }}">🇭🇷 Hrvatski</a>
        <a href="{{ route('language.switch', 'en') }}">🇬🇧 English</a>
    </div>

    <h1>{{ __('tasks.create_title') }}</h1>
    
    <a href="{{ route('tasks.index') }}">{{ __('tasks.back_to_list') }}</a>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        
        <label for="naziv_rada">{{ __('tasks.naziv_rada') }}:</label>
        <input type="text" name="naziv_rada" id="naziv_rada" value="{{ old('naziv_rada') }}" required>
        @error('naziv_rada')<span class="error">{{ $message }}</span>@enderror

        <label for="naziv_rada_engleski">{{ __('tasks.naziv_rada_engleski') }}:</label>
        <input type="text" name="naziv_rada_engleski" id="naziv_rada_engleski" value="{{ old('naziv_rada_engleski') }}" required>
        @error('naziv_rada_engleski')<span class="error">{{ $message }}</span>@enderror

        <label for="zadatak_rada">{{ __('tasks.zadatak_rada') }}:</label>
        <textarea name="zadatak_rada" id="zadatak_rada" required>{{ old('zadatak_rada') }}</textarea>
        @error('zadatak_rada')<span class="error">{{ $message }}</span>@enderror

        <label for="tip_studija">{{ __('tasks.tip_studija') }}:</label>
        <select name="tip_studija" id="tip_studija" required>
            <option value="">{{ __('tasks.select') }}</option>
            <option value="strucni" {{ old('tip_studija') == 'strucni' ? 'selected' : '' }}>{{ __('tasks.strucni') }}</option>
            <option value="preddiplomski" {{ old('tip_studija') == 'preddiplomski' ? 'selected' : '' }}>{{ __('tasks.preddiplomski') }}</option>
            <option value="diplomski" {{ old('tip_studija') == 'diplomski' ? 'selected' : '' }}>{{ __('tasks.diplomski') }}</option>
        </select>
        @error('tip_studija')<span class="error">{{ $message }}</span>@enderror

        <button type="submit" class="btn">{{ __('tasks.save') }}</button>
    </form>
</body>
</html>