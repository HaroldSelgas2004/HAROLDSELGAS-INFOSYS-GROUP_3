@extends('layouts.student')

@section('title', 'Alltype Rooms')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Alltype Rooms</h1>
</div>

@if($rooms->isEmpty())
    <p>No alltype rooms available right now.</p>
@else
    <div class="row">
        @foreach($rooms as $room)
            <div class="col-md-4 mb-3">
                {{-- Make the whole card clickable --}}
                <a href="{{ route('student.room.show', $room) }}" class="text-decoration-none text-dark">
                    <div class="card h-100 room-card">

                        {{-- Carousel for photos (with indicators, no arrows) --}}
                        @if($room->photos->isNotEmpty())
                            <div id="carouselRoom{{ $room->id }}" class="carousel slide" data-bs-ride="carousel">
                                
                                {{-- Indicators --}}
                                <div class="carousel-indicators">
                                    @foreach($room->photos as $index => $photo)
                                        <button type="button" 
                                                data-bs-target="#carouselRoom{{ $room->id }}" 
                                                data-bs-slide-to="{{ $index }}" 
                                                class="{{ $index === 0 ? 'active' : '' }}" 
                                                aria-current="{{ $index === 0 ? 'true' : 'false' }}" 
                                                aria-label="Slide {{ $index+1 }}">
                                        </button>
                                    @endforeach
                                </div>

                                {{-- Images --}}
                                <div class="carousel-inner">
                                    @foreach($room->photos as $index => $photo)
                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                            <img src="{{ asset('storage/' . $photo->path) }}" 
                                                 class="d-block w-100 room-image" 
                                                 alt="Room photo {{ $index+1 }}">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <img src="{{ asset('images/default.jpg') }}" 
                                 class="card-img-top room-image" 
                                 alt="Default Room">
                        @endif

                        <div class="card-body">
                            <h5 class="card-title">{{ $room->name }}</h5>
                            <p class="card-text">{{ Str::limit($room->description, 100) }}</p>
                            <p><strong></strong> {{ $room->location }}</p>
                            <p><strong>₱{{ number_format($room->price, 2) }}</strong></p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endif
@endsection

@push('styles')
<style>
    /* Make hover zoom effect */
    .room-image {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .room-card:hover .room-image {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    }

    /* Optional: card hover effect */
    .room-card {
        transition: transform 0.2s ease, box-shadow 0.3s ease;
    }

    .room-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
</style>
@endpush