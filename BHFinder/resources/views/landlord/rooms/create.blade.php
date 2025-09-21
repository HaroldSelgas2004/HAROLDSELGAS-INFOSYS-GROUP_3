@extends('layouts.landlord')

@section('title', 'Create Boardinghouse')

@section('content')
<style>
  .content-wrapper {
      margin-left: 120px !important; /* not too far, not too close */
  }
  .sidebar-mini.sidebar-collapse .content-wrapper {
      margin-left: 80px !important; /* collapsed sidebar */
  }
</style>

<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>
            Create Boardinghouse
            @php
              $type = request('type') ?? ($type ?? null);
            @endphp
            @if(in_array($type, ['solo','dou','squad']))
              ({{ ucfirst($type) }})
            @endif
          </h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">
              Create Boardinghouse
              @if(in_array($type, ['solo','dou','squad']))
                ({{ ucfirst($type) }})
              @endif
            </li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">

      {{-- ✅ Show validation errors --}}
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      {{-- ✅ Success message --}}
      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <form action="{{ route('landlord.room.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
          <!-- Left column (General Info) -->
          <div class="col-lg-6 col-md-15">
            <div class="card card-primary">
              <div class="card-header d-flex align-items-center">
                <h3 class="card-title">General Information</h3>
                <div class="card-tools ml-auto">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="form-group">
                  <label for="name">Boardinghouse Name</label>
                  <input type="text" id="name" name="name" class="form-control"
                         value="{{ old('name') }}" placeholder="Enter name" required>
                </div>
                <div class="form-group">
                  <label for="description">Description</label>
                  <textarea id="description" name="description" class="form-control" rows="4"
                            placeholder="Enter description" required>{{ old('description') }}</textarea>
                </div>
                <div class="form-group">
                  <label for="location">Location</label>
                  <input type="text" id="location" name="location" class="form-control"
                         value="{{ old('location') }}" placeholder="Enter location" required>
                </div>
              </div>
            </div>
          </div>

          <!-- Right column (Pricing & Photos) -->
          <div class="col-lg-6 col-md-12">
            <!-- Pricing -->
            <div class="card card-secondary">
              <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Pricing</h3>
                <div class="card-tools ml-auto">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="form-group">
                  <label for="price">Price (₱)</label>
                  <input type="number" id="price" name="price" class="form-control"
                         value="{{ old('price') }}" placeholder="Enter price" step="0.01" required>
                </div>
              </div>
            </div>

            <!-- Photos -->
            <div class="card card-info">
              <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Photos</h3>
                <div class="card-tools ml-auto">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="form-group">
                  <label for="photos">Upload Photos (min 3)</label>
                  <input type="file" id="photos" name="photos[]" class="form-control"
                         multiple accept="image/*" required>
                  <small class="form-text text-muted">Upload at least 3 photos</small>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Submit -->
        <div class="row mt-4">
          <div class="col-2 d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Post</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
          </div>
        </div>

      </form>
    </div>
  </section>
</div>
@endsection
