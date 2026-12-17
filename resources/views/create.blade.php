@extends('layouts.master')

@section('title', 'Add Item')

@section('content')
    <div class="container py-4">
        <h1 class="mb-3">Add Item</h1>

        <form method="POST" action="/create">
        @csrf

        <div class="mb-3">
            <label for="input-name" class="form-label">Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror"
                id="input-name" name="name" value="{{ old('name') }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="input-description" class="form-label">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror"
                    id="input-description" name="description">{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="input-stock" class="form-label">Stock</label>
            <input type="number" class="form-control @error('stock') is-invalid @enderror"
                id="input-stock" name="stock" value="{{ old('stock') }}">
            @error('stock')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
        <a href="/" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection