@extends('landing.layouts.landing')
@section('title', 'Servicios')
@section('header')
    <h1>Servicios</h1>
@endsection
@section('content')
    <div style="display: flex; flex-wrap: wrap;">
        <x-card title="Valencia" image="valencia.svg" price="150" days="3"
            description="Visita la Ciudad de las Artes y las Ciencias."
            link="https://www.visitvalencia.com/" />
        <x-card title="París" image="paris.svg" price="350" days="5"
            description="Descubre la Torre Eiffel y sus museos."
            link="https://parisjetaime.com/" />
        <x-card title="Roma" image="roma.svg" price="300" days="4"
            description="Conoce el Coliseo y la historia de Roma."
            link="https://www.turismoroma.it/" />
    </div>
@endsection
