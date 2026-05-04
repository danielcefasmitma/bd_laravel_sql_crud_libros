<h1>Añadir nuevos libros</h1>
<form action="/libros/{{ $libro[0]->id }}" method="POST">
    @csrf
    @method("PUT")
    <label for="">Ingrese Titulo</label>
    <input type="text" name="titulo" value="{{ $libro[0]->titulo }}">
    <br>
    <label for="">Cantidad Página</label>
    <input type="text" name="cant_pagina" value="{{ $libro[0]->cant_pagina }}">
    <br>
    <label for="">Gestión</label>
    <input type="text" name="gestion" value="{{ $libro[0]->gestion }}">
    <br>
    <input type="submit">
</form>