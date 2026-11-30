@extends('landing.layouts.landing')
@section('title', 'Inicio')
@section('header')
    <h1>Andreu Salvador SL</h1>
@endsection
@section('content')
    <p>Bienvenido a nuestra agencia de viajes. Descubre nuevos destinos con nosotros.</p>
    <img style="display: block; margin: auto; max-width: 100%;" src="{{ asset('assets/images/inicio.png') }}" alt="Estadio iluminado al atardecer" width="400">
@endsection
