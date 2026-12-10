<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Usuarios</title>
</head>

<body>
    <h1>Usuarios con recursos</h1>

    <ul>
        @foreach ($usuarios as $usuario)
            <p>{{ $usuario->name }}--{{ $usuario->email }}--{{ $usuario->age }}.</p>
        @endforeach
    </ul>
</body>

</html>