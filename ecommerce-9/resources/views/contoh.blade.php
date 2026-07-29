@extends('template.layout')

@section('title', 'Contoh Page')

@section('content')
    <div class="container">
        <h1>Contoh Page</h1>
        <p>Nama saya adalah {{ $name }}</p>
        {!! $html !!}
        <ul>
            @foreach ($fruits as $fruit)
                <li>{{ $fruit }}</li>
            @endforeach
        </ul>
    </div>
@endsection