@extends('layouts.landlord')

@section('title', 'Edit Boardinghouse')

@push('styles')
<style>
  .content-wrapper { margin-left: 120px !important; }
  .sidebar-mini.sidebar-collapse .content-wrapper { margin-left: 80px !important; }

  .preview-img {
      width: 120px;
      height: 100px;
      margin: 6px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid #ddd;
  }
  .photo-wrapper {
      position: relative;
      display: inline-block;
      margin: 5px;
  }
  .delete-btn {
      position: absolute;
      top: 2px;
      right: 2px;
      background: rgba(220, 53, 69, 0.9);
      color: #fff;
      border: none;
      border-radius: 50%;
      width: 24px;
      height: 24px;
      text-align: center;
      line-height: 22px;
      cursor: pointer;
      font-size: 14px;
  }
</style>
@endpush

@section('content')
<div class="content-wrapper">
  <!-- Header -->
  <section class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1>Edit Boardinghouse <small class="text-muted">({{ ucfirst($room->type) }})</small></h1>
      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="{{ route('landlord.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active">Edit Boardinghouse</li>
      </ol>
    </div>
  </section>

  <!-- Content -->
  <section class="content">
    <div class="container-fluid">

      {{-- Validation errors --}}
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error) 
              <li>{{ $error }}</li> 
            @endforeach
          </ul>
        </div>
      @endif

      {{-- Success message --}}
      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <!-- ✅ FIXED FORM ACTION -->
      <form action="{{ route('landlord.room.update', $room->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="hidden" name="type" value="{{ $room->type }}">

        <div class="row">
          <!-- Left column -->
          <div class="col-lg-6 col-md-12">
            <div class="card card-primary">
              <div class="card-header"><h3 class="card-title">General Information</h3></div>
              <div class="card-body">
                <div class="form-group">
                  <label for="name">Boardinghouse Name</label>
                  <input type="text" id="name" name="name"
                         class="form-control @error('name') is-invalid @enderror"
                         value="{{ old('name', $room->name) }}" required>
                  @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                  <label for="description">Description</label>
                  <textarea id="description" name="description"
                            class="form-control @error('description') is-invalid @enderror" rows="4" required>{{ old('description', $room->description) }}</textarea>
                  @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                  <label for="location">Location</label>
                  <input type="text" id="location" name="location"
                         class="form-control @error('location') is-invalid @enderror"
                         value="{{ old('location', $room->location) }}" required>
                  @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>
            </div>
          </div>

          <!-- Right column -->
          <div class="col-lg-6 col-md-12">
            <!-- Pricing -->
            <div class="card card-secondary">
              <div class="card-header"><h3 class="card-title">Pricing</h3></div>
              <div class="card-body">
                <div class="form-group">
                  <label for="price">Price (₱)</label>
                  <input type="number" id="price" name="price"
                         class="form-control @error('price') is-invalid @enderror"
                         value="{{ old('price', $room->price) }}" step="0.01" required>
                  @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>
            </div>

            <!-- Photos -->
            <div class="card card-info">
              <div class="card-header"><h3 class="card-title">Photos</h3></div>
              <div class="card-body">
                <label>Existing Photos</label>
                <div class="d-flex flex-wrap mb-3">
                  @forelse ($room->photos as $photo)
                    <div class="photo-wrapper">
                      <img src="{{ $photo->url }}" class="preview-img" alt="Boardinghouse Photo">
                      <form action="{{ route('landlord.room.photo.destroy', $photo->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this photo?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn" title="Delete photo">&times;</button>
                      </form>
                    </div>
                  @empty
                    <p class="text-muted">No photos uploaded yet.</p>
                  @endforelse
                </div>

                <div class="form-group">
                  <label for="photos">Upload More Photos</label>
                  <input type="file" id="photos" name="photos[]" class="form-control" multiple accept="image/*">
                </div>
                <div id="photoPreviews" class="d-flex flex-wrap"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="row mt-4">
          <div class="col-12 text-right">
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update</button>
          </div>
        </div>

      </form>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('photos');
  const holder = document.getElementById('photoPreviews');

  if (input) {
    input.addEventListener('change', function(e) {
      holder.innerHTML = '';
      [...e.target.files].forEach(file => {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = ev => {
          const img = document.createElement('img');
          img.src = ev.target.result;
          img.classList.add('preview-img');
          img.alt = "New photo preview";
          holder.appendChild(img);
        };
        reader.readAsDataURL(file);
      });
    });
  }
});
</script>
@endpush
