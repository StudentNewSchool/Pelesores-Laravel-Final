@extends('layouts.app')

@section('content')
<h2>Breeds</h2>
<table class="table">
  <thead><tr><th>Name</th><th>Type</th><th>Pets</th></tr></thead>
  <tbody>
    @foreach($breeds as $b)
      <tr>
        <td>{{ $b->name }}</td>
        <td>{{ $b->type }}</td>
        <td>{{ $b->pets_count }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
