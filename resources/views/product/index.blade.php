@extends('layouts.app')

@section('main-section')
<h1>Product Page</h1>
    <table class="table table-striped table-hover">
        <thead class="table-primary">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Description</th>
                <th scope="col">Slug</th>
                <th scope="col">Status</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->product_description }}</td>
                    <td>{{ $product->slug }}</td>
                    <td>{{ ($product->is_active)? 'Active':'Inactive' }}</td>
                    <td>
                        <a href="{{ route('product.show', $product->id) }}" class="text-primary m-2">View</a>
                        <form action="{{ route('product.edit', $product->id)}}" method="post" class="d-inline">
                            @csrf
                            @method('PUT')
                            <a type="submit" class="text-success  m-2">Edit</a>
                        </form>
                        <form action="{{ route('product.destroy', $product->id)}}" method="post" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <a type="submit" class="text-danger  m-2">Delete</a>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
