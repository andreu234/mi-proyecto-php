@extends('landing.layouts.landing')
@section('title', 'Contacto')
@section('header')
    <h1>Contacto</h1>
@endsection
@section('content')
    <p>Formulario de contacto.</p>
    <x-alert type="success" title="¡Listo!" class="mb-4">
        Los cambios se guardaron correctamente.
        <x-slot:actions>
            <a href="{{ route('index') }}" class="underline">Volver</a>
        </x-slot:actions>
    </x-alert>
@endsection