@extends('layouts.app')

@section('content')
<h1>Add Product</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" placeholder="Enter product name">
    </div>
    <div class="mb-3">
        <label>Price</label>
        <input type="text" name="price" class="form-control" placeholder="Enter price">
    </div>
    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="qty" class="form-control" placeholder="Enter quantity">
    </div>
    <button type="submit" class="btn btn-success">Save Product</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
