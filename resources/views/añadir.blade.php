@extends('layouts.landing')

@section('title','home')

@section('content')

<div class="v1">
    <div class="barra_lateral">
        <h3>EMPRESA</h3>
        <div>Clientes</div>
        <div class="añadir">Añadir</div>
        <div>Cerrar</div>
    </div>
    <div class="agregar">
        <input type="text" class="buscar" placeholder="Buscar">
        <h2 class="titulo">Añadir Cliente</h2>
        <form>
            <input type="text" class="nombre" placeholder="Nombre">
            <input type="text" class="apellido" placeholder="Apellido">
            <input type="date" class="cumpleaños" placeholder="Cumpleaños">

            <button type="submit">Aceptar</button>
        </form>
    </div>
</div>
@endsection
    