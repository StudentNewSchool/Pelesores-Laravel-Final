@extends('layouts.app')

@section('content')
<h2>Adopters</h2>
<div class="list-group">
  @foreach($adopters as $a)
    <div class="list-group-item">
      <h5>{{ $a->name }} <small class="text-muted">{{ $a->email }}</small></h5>
      <p class="mb-1">{{ $a->phone }} — {{ $a->address }}</p>
      <small>Requests: {{ $a->adoptions->count() }}</small>
    </div>
  @endforeach
</div>

<div class="mt-3">{{ $adopters->links() }}</div>
@endsection
