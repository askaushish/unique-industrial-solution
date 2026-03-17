@extends('admin.layouts.app')

@section('page_title', 'Edit Category')

@section('page_content')
<form action="{{ route('admin.categories.update', $category) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="card">
        <div class="card-body">
            @include('admin.categories.form')
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Update Category</button>
        </div>
    </div>
</form>
@stop
