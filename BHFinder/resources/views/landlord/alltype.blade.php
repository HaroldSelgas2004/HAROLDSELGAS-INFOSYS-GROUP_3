@extends('layouts.landlord')

@section('title', 'Alltype')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Solo Rooms</h1>
    <a href="{{ route('landlord.room.create', ['type' => 'alltype']) }}" class="btn btn-primary">Add Room +</a>
</div>

@if($rooms->isEmpty())
    <p>No solo rooms posted yet.</p>
@else
    <div class="row">
        @foreach($rooms as $room)
            <div class="col-md-4 mb-3">
                <div class="card h-100">

                    {{-- Carousel for photos --}}
                    @if($room->photos->isNotEmpty())
                        <div id="carouselRoom{{ $room->id }}" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($room->photos as $index => $photo)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                        <img src="{{ asset('storage/' . $photo->path) }}" 
                                             class="d-block w-100" 
                                             alt="Room photo {{ $index+1 }}">
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselRoom{{ $room->id }}" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselRoom{{ $room->id }}" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    @else
                        <img src="{{ asset('images/default.jpg') }}" 
                             class="card-img-top" 
                             alt="Default Room">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $room->name }}</h5>
                        <p class="card-text">{{ Str::limit($room->description, 100) }}</p>
                        <p><strong></strong> {{ $room->location }}</p>
                        <p><strong>₱{{ number_format($room->price, 2) }}</strong></p>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        {{-- Edit button --}}
                        <a href="{{ route('landlord.room.edit', $room->id) }}" class="btn btn-sm btn-info">Edit</a>

                        {{-- Delete button --}}
                        <form action="{{ route('landlord.room.destroy', $room->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Delete this room?')">
                            @csrf 
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
