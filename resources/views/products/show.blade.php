@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Product Details</h2>

    <div class="card mb-3" style="width: 400px;">
        @if($product->photo)
            <img src="{{ asset('storage/'.$product->photo) }}" class="card-img-top" alt="{{ $product->name }}">
        @endif
        <div class="card-body">
            <h4 class="card-title">{{ $product->name }}</h4>
            <p class="card-text"><strong>Price:</strong> ${{ $product->price }}</p>
            <p class="card-text"><strong>Details:</strong> {{ $product->details ?? 'N/A' }}</p>

            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>

            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>

            <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
