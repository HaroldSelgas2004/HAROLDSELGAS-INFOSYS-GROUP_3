@extends('layouts.landlord')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
    <!-- Solo -->
    <div class="col-lg-3 col-6">
        <a href="{{ route('landlord.solo') }}" class="small-box bg-info text-center d-flex flex-column justify-content-center" style="height:140px;">
            <div class="inner"><p class="text-white">Solo</p></div>
            <div class="icon"><i class="fas fa-user text-white" style="font-size:40px;"></i></div>
        </a>
    </div>

    <!-- Dou -->
    <div class="col-lg-3 col-6">
        <a href="{{ route('landlord.dou') }}" class="small-box bg-success text-center d-flex flex-column justify-content-center" style="height:140px;">
            <div class="inner"><p class="text-white">Dou</p></div>
            <div class="icon"><i class="fas fa-users text-white" style="font-size:40px;"></i></div>
        </a>
    </div>

    <!-- Squad -->
    <div class="col-lg-3 col-6">
        <a href="{{ route('landlord.squad') }}" class="small-box bg-warning text-center d-flex flex-column justify-content-center" style="height:140px;">
            <div class="inner"><p class="text-white">Squad</p></div>
            <div class="icon"><i class="fas fa-users text-white" style="font-size:40px;"></i></div>
        </a>
    </div>

    <!-- All Type -->
    <div class="col-lg-3 col-6">
        <a href="{{ route('landlord.alltype') }}" class="small-box bg-danger text-center d-flex flex-column justify-content-center" style="height:140px;">
            <div class="inner"><p class="text-white">All Type</p></div>
            <div class="icon"><i class="fas fa-th text-white" style="font-size:40px;"></i></div>
        </a>
    </div>
</div>

    
@endsection  