@extends('layouts.landlord')

@section('title', 'Squad')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Squad</h1>
    <a href="{{ route('landlord.room.create', ['type' => 'squad']) }}" class="btn btn-primary">
        Add Room +
    </a>
</div>
@endsection
