<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>VideoClub</title>
</head>
<body>

<h1>Lista de películas</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<ul>
    @foreach ($peliculas as $pelicula)
        <li>
            {{ $pelicula->titulo }} -
            Director: {{ $pelicula->director }} -
            Año: {{ $pelicula->anio }} -
            Duración: {{ $pelicula->duracion }} minutos
        </li>
    @endforeach
</ul>

<h2>Agregar película</h2>

<form action="/peliculas" method="POST">
    @csrf

    <div>
        <label for="titulo">Título:</label>
        <input
            type="text"
            id="titulo"
            name="titulo"
            value="{{ old('titulo') }}"
            required
        >
    </div>

    <div>
        <label for="director">Director:</label>
        <input
            type="text"
            id="director"
            name="director"
            value="{{ old('director') }}"
            required
        >
    </div>

    <div>
        <label for="anio">Año:</label>
        <input
            type="number"
            id="anio"
            name="anio"
            value="{{ old('anio') }}"
        >
    </div>

    <div>
        <label for="duracion">Duración:</label>
        <input
            type="number"
            id="duracion"
            name="duracion"
            value="{{ old('duracion') }}"
        >
        minutos
    </div>

    <button type="submit">Guardar película</button>
</form>

</body>
</html>
