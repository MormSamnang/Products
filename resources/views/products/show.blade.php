@extends('layouts.app')

@section('content')
<h1>Product Details</h1>
<p><strong>PID:</strong> {{ $product->pid }}</p>
<p><strong>Title:</strong> {{ $product->title }}</p>
<p><strong>Price:</strong> {{ $product->price }}</p>
<p><strong>Quantity:</strong> {{ $product->qty }}</p>
<a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
@endsection
