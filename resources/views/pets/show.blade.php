@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-5">
        @if ($pet->image_url)
        <img src="{{ $pet->image_url }}" class="img-fluid rounded mb-3" alt="{{ $pet->name }}">
        @else
        <img src="https://via.placeholder.com/300" class="img-fluid rounded" alt="No image">
        @endif
    </div>
    <div class="col-md-7">
        <h2>{{ $pet->name }} <small class="text-muted">({{ $pet->age }}y)</small></h2>
        <p><strong>Gender:</strong> {{ $pet->gender }}</p>
        <p><strong>Breed:</strong> {{ $pet->breed?->name ?? 'Unknown' }}</p>
        <p>{{ $pet->description }}</p>
        <p><strong>Status:</strong> {{ $pet->is_available ? 'Available' : 'Not Available' }}</p>

        <a class="btn btn-outline-secondary" href="{{ route('pets.edit', $pet) }}">Edit</a>
        <a class="btn btn-primary" href="{{ route('pets.index') }}">Back to list</a>
    </div>
</div>
@endsection
