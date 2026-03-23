<!DOCTYPE html>
<html lang="{{str_replace('_', '-', app()->getLocale())}}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body>
    <h1>Create Superhero</h1>
    <form action="{{ route('superheroes.store') }}" method="POST">
        @csrf
        <label for="name">Name *</label>
        <input type="text" name="name" required><br><br>

        <label for="real_name">Real Name:</label>
        <input type="text" id="real_name" name="real_name" required><br><br>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="male">Male</option>
            <option value="female">Female</option></select><br><br>

        <label for="universe_id">Universe ID:</label>
        <select id="universe_id" name="universe_id" required>
            
        @foreach ($universes as $universe)
            <option value="{{ $universe->id }}">{{ $universe->name }}</option>
        @endforeach
        </select><br><br>

        <input type="submit" value="Create Superhero">
    </form>
</body>
</html>