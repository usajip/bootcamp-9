{{-- @extends('template.layout')

@section('title', 'Home Page')

@section('content')
    <div class="container">
        <h1>Home Page</h1>
        <p>Welcome to the home page of the website.</p>
        @isset($records)
            <p>Records are set.</p>
            @if (count($records) === 1)
                <p>I have one record!</p>
            @elseif (count($records) > 1)
                <p>I have multiple records!</p>
            @else
                <p>I don't have any records!</p>
            @endif
        @else
            <p>No variable named $records found.</p>
        @endisset

        @production
            <p>Production environment</p>
        @else
            <p>Not in production environment</p>
        @endproduction
    </div>
@endsection --}}

<x-template title="Home Page">
    <div class="container">
        <h1>Home Page</h1>
        <p>Welcome to the home page of the website.</p>
        <x-alert type="danger">
            <p>This is an alert message.</p>
            <button type="button" class="btn btn-danger">Click Me</button>
        </x-alert>
        <x-alert-dua type="warning">
            <p>This is an alert message.</p>
            <button type="button" class="btn btn-warning">Click Me</button>
        </x-alert-dua>
        <form action="{{ route('final-skor') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="score" class="form-label">Skor</label>
                <input type="text" class="form-control" id="score" name="score" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        <div class="row">
            @foreach ($products as $product)
                <div class="col-md-4">
                    <x-product-card 
                        {{-- title="{{ $product['title'] }}"  --}}
                        :title="$product['title']"
                        :description="$product['description']"
                        :image="$product['image']" 
                        link="dasjkhdaksjh"
                    />
                </div>
            @endforeach
        </div>
    </div>
</x-template>