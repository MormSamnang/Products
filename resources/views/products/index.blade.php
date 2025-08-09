@extends('layouts.app')

@section('content')
<h1>Product List</h1>
<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add Product</a>
<table class="table table-bordered">
    <tr>
        <th>PID</th>
        <th>Title</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Action</th>
    </tr>
    @foreach ($products as $product)
    <tr>
        <td>{{ $product->pid }}</td>
        <td>{{ $product->title }}</td>
        <td>{{ $product->price }}</td>
        <td>{{ $product->qty }}</td>
        <td>
            <a href="{{ route('products.show',$product->pid) }}" class="btn btn-info">Show</a>
            <a href="{{ route('products.edit',$product->pid) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('products.destroy',$product->pid) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
