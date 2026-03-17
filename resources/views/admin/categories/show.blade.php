@extends('admin.layouts.app')

@section('page_title', 'Category Details')

@section('page_content')
<div class="card">
    <div class="card-body">
        <h4>{{ $category->name }}</h4>
        <p><strong>Slug:</strong> {{ $category->slug }}</p>
        <p><strong>Status:</strong> {{ $category->status ? 'Active' : 'Inactive' }}</p>
        <p><strong>Description:</strong> {{ $category->description }}</p>
    </div>
</div>
@stop
