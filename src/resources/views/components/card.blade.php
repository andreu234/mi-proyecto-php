@props(['title', 'image', 'price', 'days', 'description', 'link'])

<div class="card">
    <h2>{{ $title }}</h2>
    <img src="{{ asset('assets/images/' . $image) }}" alt="{{ $title }}" width="200" height="120">
    <p>Precio: {{ $price }} €</p>
    <p>Duración: {{ $days }} días</p>
    <p>{{ $description }}</p>
    <a href="{{ $link }}">Más información</a>
</div>
