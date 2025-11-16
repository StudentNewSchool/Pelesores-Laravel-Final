@extends('layouts.app')

@section('content')
<h2>Edit Pet</h2>

<form action="{{ route('pets.update', $pet) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="name" value="{{ $pet->name }}" class="form-control" required>
    </div>
    <div class="row">
      <div class="col-md-3 mb-3">
        <label>Age</label>
        <input type="number" name="age" value="{{ $pet->age }}" class="form-control" min="0" required>
      </div>
      <div class="col-md-3 mb-3">
        <label>Gender</label>
        <select name="gender" class="form-control">
          <option {{ $pet->gender=='Male'?'selected':'' }}>Male</option>
          <option {{ $pet->gender=='Female'?'selected':'' }}>Female</option>
        </select>
      </div>
      <div class="mb-3">
    <label for="breed_id" class="form-label">Breed</label>
    <select name="breed_id" id="breed_id" class="form-control" required>
        @foreach ($breeds as $breed)
            <option value="{{ $breed->id }}" 
                {{ $pet->breed_id == $breed->id ? 'selected' : '' }}>
                {{ $breed->name }}
            </option>
        @endforeach
    </select>
</div>


    <div class="mb-3">
      <label>Image URL (external)</label>
      <input name="image_url" value="{{ $pet->image_url }}" class="form-control" placeholder="https://...">
    </div>

    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control" rows="3">{{ $pet->description }}</textarea>
    </div>

    <div class="form-check mb-3">
      <input type="checkbox" name="is_available" class="form-check-input" {{ $pet->is_available? 'checked':'' }}>
      <label class="form-check-label">Available for adoption</label>
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
