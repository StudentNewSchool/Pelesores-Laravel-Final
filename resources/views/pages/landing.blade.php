@extends('layouts.app')

@section('content')
<div class="row mb-4">
  <div class="col-md-8">
    <h1>Find a Friend</h1>
    <p>Welcome to PetAdopt — connect with loving pets looking for a home.</p>
  </div>
  <div class="col-md-4 text-end">
    <a class="btn btn-primary" href="{{ route('pets.index') }}">View all pets</a>
  </div>
</div>

<div class="row">
  @foreach($pets as $pet)
  <div class="col-md-4 mb-3">
    <div class="card">
      <img src="{{ $pet->image_url }}" class="card-img-top" style="height:220px;object-fit:cover;" alt="{{ $pet->name }}">
      <div class="card-body">
        <h5 class="card-title">{{ $pet->name }} <small class="text-muted">({{ $pet->age }}y)</small></h5>
        <p class="card-text">{{ \Illuminate\Support\Str::limit($pet->description, 80) }}</p>
        <a href="{{ route('pets.show', $pet) }}" class="btn btn-sm btn-outline-primary">See profile</a>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection
