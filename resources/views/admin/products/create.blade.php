@extends('admin.layouts.app')

@section('page_title', 'Create Product')

@section('page_content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.products.form')
    <button class="btn btn-primary">Save Product</button>
</form>
@stop
