<!DOCTYPE html>
<html lang="{{str_replace('_', '-', app()->getLocale())}}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body>
    <h1>Edit Universe</h1>
    <form action="{{ route('universes.update', $universes->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name">Name:</label>
        <input type="text" name="universe" value="{{ $universes->universe }}"><br><br>

        <label>Company:</label>
        <select name="company">
            <option value="Marvel" @selected($universes->company == 'Marvel')>Marvel</option>
            <option value="DC" @selected($universes->company == 'DC')>DC</option>
        </select><br><br>

        <label for="age *">Age *</label>
        <input type="text" name="age" value="{{ $universes->age }}"> <br><br>

        <input type="submit" value="Edit Universe">
    </form>
</body>
</html>