<!DOCTYPE html>
<html lang="{{str_replace('_', '-', app()->getLocale())}}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body>
    <h1>Edit Superhero</h1>
    <form action="{{ route('superheroes.update', $superhero->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name">Name:</label>
        <input type="text" name="name" value="{{ $superhero->superhero }}"><br><br>

        <label>Company:</label>
        <select name="company">
            <option value="Marvel" @selected($superhero->company == 'Marvel')>Marvel</option>
            <option value="DC" @selected($superhero->company == 'DC')>DC</option>
        </select><br><br>

        <label for="age *">Age *</label>
        <input type="text" name="age" value="{{ $superhero->age }}"> <br><br>

        <input type="submit" value="Edit Superhero">
    </form>
</body>
</html>