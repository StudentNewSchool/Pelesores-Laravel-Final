@extends('layouts.app')

@section('content')
<h2>Add Pet</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('pets.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="row">
        <div class="col-md-3 mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control" min="0" value="{{ old('age') }}" required>
        </div>

        <div class="col-md-3 mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="Male" {{ old('gender')=='Male' ? 'selected':'' }}>Male</option>
                <option value="Female" {{ old('gender')=='Female' ? 'selected':'' }}>Female</option>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label>Breed</label>
            <select name="breed_id" class="form-control" required>
                <option value="">-- Select Breed --</option>
                @foreach ($breeds as $b)
                <option value="{{ $b->id }}" {{ old('breed_id')==$b->id?'selected':'' }}>
                    {{ $b->name }} ({{ $b->type ?? 'Unknown' }})
                </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mb-3">
        <label>Image URL (optional)</label>
        <input type="text" name="image_url" class="form-control" value="{{ old('image_url') }}" placeholder="https://...">
    </div>

    <div class="mb-3">
        <label>Or Upload Image</label>
        <input type="file" name="image_file" class="form-control">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="is_available" class="form-check-input" value="1" {{ old('is_available',1)?'checked':'' }}>
        <label class="form-check-label">Available for adoption</label>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
</form>
@endsection
