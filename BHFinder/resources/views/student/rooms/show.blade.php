@extends('layouts.student')

@section('title', $room->name)

@section('content')
<div class="container-fluid py-4 position-relative" style="background-color:#fff;">

    {{-- Close (X) Button --}}
    <a href="{{ 
        $room->type === 'solo' ? route('student.solo') : 
        ($room->type === 'duo' ? route('student.duo') : 
        ($room->type === 'squad' ? route('student.squad') : route('student.alltype')))
    }}" 
       class="btn btn-light position-absolute" 
       style="top:15px; right:20px; z-index:1050; border-radius:50%; box-shadow:0 2px 5px rgba(0,0,0,0.2);">
        <i class="fas fa-times"></i>
    </a>

    <div class="row">
        {{-- Left Info Section --}}
        <div class="col-md-3 pr-4">
            <h2 class="font-weight-bold text-uppercase" style="letter-spacing:1px;">
                {{ $room->name }}
            </h2>
            <p class="text-muted" style="font-size:14px; line-height:1.6;">
                {{ $room->description }}
            </p>
            <p><strong>Location:</strong> {{ $room->location }}</p>
            <p><strong>Price:</strong> ₱{{ number_format($room->price, 2) }}</p>

            {{-- Landlord Info --}}
            <div class="mt-4">
                <h5 class="font-weight-bold">Landlord</h5>
                @if($room->landlord)
                    <p><i class="fas fa-user"></i> {{ $room->landlord->name }}</p>
                    <p><i class="fas fa-envelope"></i> {{ $room->landlord->email }}</p>
                    @if(!empty($room->landlord->phone))
                        <p><i class="fas fa-phone"></i> {{ $room->landlord->phone }}</p>
                    @endif
                @else
                    <p class="text-muted">No landlord info available.</p>
                @endif
            </div>
        </div>

        {{-- Right Image Section with Carousel --}}
        <div class="col-md-9">
            @if($room->photos->isNotEmpty())
                <div id="roomCarousel" class="carousel slide shadow-sm rounded" data-ride="carousel">
                    
                    {{-- Indicators --}}
                    <ol class="carousel-indicators">
                        @foreach($room->photos as $index => $photo)
                            <li data-target="#roomCarousel" 
                                data-slide-to="{{ $index }}" 
                                class="{{ $index === 0 ? 'active' : '' }}">
                            </li>
                        @endforeach
                    </ol>

                    {{-- Images --}}
                    <div class="carousel-inner">
                        @foreach($room->photos as $index => $photo)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <img src="{{ asset('storage/' . $photo->path) }}" 
                                     class="d-block w-100 rounded" 
                                     style="max-height:500px; object-fit:cover;" 
                                     alt="Room photo {{ $index+1 }}">
                            </div>
                        @endforeach
                    </div>

                    {{-- Controls (arrows) --}}
                    <a class="carousel-control-prev" href="#roomCarousel" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#roomCarousel" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            @else
                <img src="{{ asset('images/default.jpg') }}" 
                     class="img-fluid w-100 rounded shadow-sm" 
                     style="max-height:500px; object-fit:cover;" 
                     alt="Default Room">
            @endif
        </div>
    </div>
</div>
@endsection