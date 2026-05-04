<h1>Añadir nuevos libros</h1>
<form action="/libros" method="POST">
    @csrf
    <label for="">Ingrese Titulo</label>
    <input type="text" name="titulo">
    <br>
    <label for="">Cantidad Página</label>
    <input type="text" name="cant_pagina">
    <br>
    <label for="">Gestión</label>
    <input type="text" name="gestion">
    <br>
    <input type="submit">
</form>