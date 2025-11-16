@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Pets</h2>
    <form class="d-flex" method="GET" action="{{ route('pets.index') }}">
        <input class="form-control me-2" name="q" placeholder="Search name or breed" value="{{ request('q') }}">
        <button class="btn btn-outline-secondary">Search</button>
    </form>
</div>

@if(request('q'))
    <p class="text-muted mb-3">Showing results for: <strong>{{ request('q') }}</strong></p>
@endif

<div class="row">
  @forelse($pets as $pet)
  <div class="col-md-4 mb-3">
    <div class="card h-100">
      <img src="{{ $pet->image_url ?? 'https://via.placeholder.com/400x220' }}" 
           class="card-img-top" style="height:220px;object-fit:cover;" alt="{{ $pet->name }}">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $pet->name }} <small class="text-muted">({{ $pet->gender }})</small></h5>
        <p class="card-text">{{ \Illuminate\Support\Str::limit($pet->description, 80) }}</p>
        <p class="mt-auto small">Breed: {{ $pet->breed?->name ?? 'Unknown' }}</p>
        <div class="mt-2">
          <a href="{{ route('pets.show', $pet) }}" class="btn btn-sm btn-primary">Open</a>
          <a href="{{ route('pets.edit', $pet) }}" class="btn btn-sm btn-outline-secondary">Edit</a>

          <form action="{{ route('pets.destroy', $pet) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this pet?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  @empty
      <p class="text-center">No pets found.</p>
  @endforelse
</div>

<div class="mt-4">{{ $pets->links() }}</div>
@endsection
