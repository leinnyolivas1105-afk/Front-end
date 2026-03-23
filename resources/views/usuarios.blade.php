@extends('layouts.landing')

@section('title','home')

@section('content')

<div class="v1">
    <div class="barra_lateral">
        <h3>EMPRESA</h3>
        <div class=>Clientes</div>
        <div>Añadir</div>
        <div class ="usuarios">Usuarios</div>
        <div>Cerrar</div>
    </div>
    <div class="clientes">
        <input type="text" class="buscar" placeholder="Buscar">
        <div class="usuario">Admin</div>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Cumpleaños</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>PAOLA</td>
                    <td>LOPEZ</td>
                    <td>23/07/03</td>
                </tr>
                <tr>
                    <td>KARLA</td>
                    <td>HERNÁNDEZ</td>
                    <td>10/06/05</td>
                </tr>
                <tr>
                    <td>VIRIDIANA</td>
                    <td>ENRÍQUEZ</td>
                    <td>03/03/02</td>
                </tr>
                <tr>
                    <td>LUPITA</td>
                    <td>OLIVAS</td>
                    <td>12/08/04</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>


@endsection