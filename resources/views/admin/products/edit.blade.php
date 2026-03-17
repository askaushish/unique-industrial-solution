@extends('admin.layouts.app')

@section('page_title', 'Edit Product')

@section('page_content')
<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.products.form')
    <button class="btn btn-primary">Update Product</button>
</form>
@stop
