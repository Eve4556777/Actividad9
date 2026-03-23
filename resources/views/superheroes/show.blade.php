<!DOCTYPE html>
<html lang="{{str_replace('_', '-', app()->getLocale())}}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body>
    <h1> {{$superhero->superhero}} </h1>
    <table>

        <tbody>
            <tr>
                <td><strong>Company:</strong></td>
                <td>{{ $superhero->company }}</td>
            </tr>
            <tr>
                <td><strong>Age:</strong></td>
                <td>{{ $superhero->age }}</td>
            </tr>
        </tbody>
    </table>
    <br>
    <a href="{{ route('superheroes.edit', $superhero->id) }}">Edit Superhero</a>

    <br><br>

    <form action="{{ route('superheroes.destroy', $superhero->id) }}" method="POST"> 
        @csrf
        @method('delete')
        <button type="submit">Delete Superhero</button>
    </form>

</body>
</html>