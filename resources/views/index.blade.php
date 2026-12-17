@extends('layouts.master')

@section('title', 'Inventory List')

@section('content')
    <div class="container py-4">
        <h1>Inventory List</h1>

        @if (session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        <a href="/create" class="btn btn-primary">Add Item</a>

        <div class="mt-3">
            @forelse ($itemList as $item)
                <div class="card mt-3" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->name }}</h5>
                        <p class="card-text">{{ $item->description ?? 'No Description' }}</p>
                        <p class="card-text">Stock: {{ $item->stock }}</p>
                        <a href="/update/{{ $item->id }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="/delete/{{ $item->id }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted">Belum ada item. Klik "Add Item" untuk menambahkan.</p>
            @endforelse
        </div>
    </div>
@endsection