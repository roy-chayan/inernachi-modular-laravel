@extends('recipe::layouts.app')

@section('title', 'Edit Recipe')

@section('content')
<div class="container mt-4">
    <h1>Edit Recipe</h1>

    @isset($errors)
    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
    @endif
    @endisset

    <form action="{{ route('recipe.update', $recipe->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Recipe Title</label>
            <input type="text" name="title" class="form-control" id="title" value="{{ old('title', $recipe->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" id="category_id" class="form-select">
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ (old('category_id', $recipe->category_id)==$category->id)?'selected':'' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="ingredients" class="form-label">Ingredients</label>
            <select name="ingredients[]" id="ingredients" class="form-select" multiple>
                @foreach($ingredients as $ingredient)
                <option value="{{ $ingredient->id }}" {{ in_array($ingredient->id, old('ingredients', $selectedIngredients)) ? 'selected':'' }}>
                    {{ $ingredient->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="instructions" class="form-label">Instructions</label>
            <textarea name="instructions" id="instructions" class="form-control" rows="4">{{ old('instructions', $recipe->instructions) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update Recipe</button>
        <a href="{{ route('recipe.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection