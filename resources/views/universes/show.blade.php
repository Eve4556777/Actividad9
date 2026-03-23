<!DOCTYPE html>
<html lang="{{str_replace('_', '-', app()->getLocale())}}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body>
    <h1>{{ $universes->universe }}</h1>
    <table>

        <tbody>
            <tr>
                <td><strong>Company:</strong></td>
                <td>{{ $universes->company }}</td>
            </tr>
            <tr>
                <td><strong>Age:</strong></td>
                <td>{{ $universes->age }}</td>
            </tr>
        </tbody>
    </table>
    <br>
    <a href="{{ route('universes.edit', $universes->id) }}">Edit Universe</a>

    <br><br>

    <form action="{{ route('universes.destroy', $universes->id) }}" method="POST"> 
        @csrf
        @method('delete')
        <button type="submit">Delete Universe</button>
    </form>

</body>
</html>