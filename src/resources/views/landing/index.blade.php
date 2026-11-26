@extends('landing.layouts.landing')
@section('title', 'Inicio')
@section('header')
    <h1>Andreu Salvador SL</h1>
@endsection
@section('content')
    <p>Esta es la página de inicio.</p>
    <img src="{{ asset('assets/images/inicio.png') }}" alt="Servicio" width="400px">
@endsection