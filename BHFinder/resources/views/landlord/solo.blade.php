@extends('layouts.landlord')

@section('title', 'Solo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Solo</h1>
    <a href="{{ route('landlord.room.create', ['type' => 'solo']) }}" class="btn btn-primary">
        Add Room +
    </a>
</div>
@endsection
