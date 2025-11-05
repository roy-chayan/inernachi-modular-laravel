@extends('recipe::layouts.app')

@section('title', 'Recipes')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Recipes</h1>
        <a href="{{ route('recipe.create') }}" class="btn btn-primary">Add Recipe</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Ingredients</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recipes as $recipe)
            <tr>
                <td>{{ $recipe->title }}</td>
                <td>{{ $recipe->category->name ?? '-' }}</td>
                <td>
                    @foreach($recipe->ingredients as $ingredient)
                    <span class="badge bg-secondary">{{ $ingredient->name }} ({{ $ingredient->pivot->quantity }})</span>
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('recipe.edit', $recipe->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('recipe.destroy', $recipe->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No recipes found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection