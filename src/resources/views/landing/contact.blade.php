@extends('landing.layouts.landing')
@section('title', 'Contacto')
@section('header')
    <h1>Contacto</h1>
@endsection
@section('content')
    <p>Contacta con nuestra agencia de viajes.</p>
    <p>Teléfono: <a href="tel:+34960000000">960 000 000</a></p>
    <p>Email: <a href="mailto:info@example.com">info@example.com</a></p>
    <p>Dirección: Valencia, España.</p>
    <img src="{{ asset('assets/images/mapa.png') }}" alt="Mapa de Valencia" width="309">
@endsection
