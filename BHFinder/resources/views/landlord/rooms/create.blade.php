@extends('layouts.landlord')

@section('title', 'Create Boardinghouse')

@section('content')
<style>
  .content-wrapper { margin-left: 120px !important; }
  .sidebar-mini.sidebar-collapse .content-wrapper { margin-left: 80px !important; }

  /* Carousel preview styles */
  .preview-img { width: 100%; height: 300px; object-fit: cover; border-radius: 8px; display: block; }
  .photo-carousel { position: relative; z-index: 10; }
  .carousel-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 50;
    width: 40px;
    height: 40px;
    padding: 0;
    pointer-events: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0.95;
    border-radius: 6px;
  }
  .carousel-prev { left: 8px; }
  .carousel-next { right: 8px; }
  .carousel-indicators { gap: 6px; display:flex; flex-wrap:wrap; }
  .carousel-indicators button {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: none;
    background: #222;
    opacity: 0.4;
    margin: 0 3px;
    cursor: pointer;
  }
  .carousel-indicators button.active { opacity: 1; transform: scale(1.1); }
  .carousel-empty {
    height: 300px;
    border-radius: 8px;
    background: #f8f9fa;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#777;
  }
</style>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>
            Create Boardinghouse
            @php $type = request('type') ?? ($type ?? 'duo'); @endphp
            ({{ ucfirst($type) }})
          </h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('landlord.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Create Boardinghouse ({{ ucfirst($type) }})</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
      @endif

      @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

      <form id="roomForm" action="{{ route('landlord.room.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">

        <div class="row">
          <div class="col-lg-6 col-md-12">
            <div class="card card-primary">
              <div class="card-header d-flex align-items-center">
                <h3 class="card-title">General Information</h3>
                <div class="card-tools ml-auto">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                </div>
              </div>
              <div class="card-body">
                <!-- name/desc/location -->
                <div class="form-group"><label for="name">Boardinghouse Name</label>
                  <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Enter name" required>
                </div>
                <div class="form-group"><label for="description">Description</label>
                  <textarea id="description" name="description" class="form-control" rows="4" placeholder="Enter description" required>{{ old('description') }}</textarea>
                </div>
                <div class="form-group"><label for="location">Location</label>
                  <input type="text" id="location" name="location" class="form-control" value="{{ old('location') }}" placeholder="Enter location" required>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6 col-md-12">
            <div class="card card-secondary">
              <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Pricing</h3>
                <div class="card-tools ml-auto">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                </div>
              </div>
              <div class="card-body">
                <div class="form-group"><label for="price">Price (₱)</label>
                  <input type="number" id="price" name="price" class="form-control" value="{{ old('price') }}" placeholder="Enter price" step="0.01" required>
                </div>
              </div>
            </div>

            <div class="card card-info">
              <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Photos</h3>
                <div class="card-tools ml-auto">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                </div>
              </div>

              <div class="card-body">
                <div class="form-group">
                  <label for="photos">Upload Photos (min 3)</label>
                  <input type="file" id="photos" name="photos[]" class="form-control" multiple accept="image/*" required>
                  <small class="form-text text-muted">Upload at least 3 photos</small>
                </div>

                <!-- Custom Carousel Preview (vanilla JS) -->
                <div id="photoCarouselRoot" class="photo-carousel">
                  <div id="carouselView">
                    <div id="carouselEmpty" class="carousel-empty">No photos selected</div>
                    <img id="carouselImage" class="preview-img" src="" alt="photo preview" style="display:none;">
                  </div>

                  <button type="button" id="carouselPrev" class="btn btn-light carousel-nav-btn carousel-prev" aria-label="Previous" style="display:none;">‹</button>
                  <button type="button" id="carouselNext" class="btn btn-light carousel-nav-btn carousel-next" aria-label="Next" style="display:none;">›</button>

                  <div class="mt-2 d-flex justify-content-center carousel-indicators" id="carouselIndicators"></div>
                </div>

              </div>
            </div>

          </div>
        </div>

        <div class="row mt-4">
          <div class="col-12 d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Post</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
          </div>
        </div>
      </form>

    </div>
  </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  console.log('[Carousel] script loaded');

  const input = document.getElementById('photos');
  const form = document.getElementById('roomForm');

  const carouselImage = document.getElementById('carouselImage');
  const carouselEmpty = document.getElementById('carouselEmpty');
  const prevBtn = document.getElementById('carouselPrev');
  const nextBtn = document.getElementById('carouselNext');
  const indicators = document.getElementById('carouselIndicators');

  if (!carouselImage || !carouselEmpty || !prevBtn || !nextBtn || !indicators) {
    console.error('[Carousel] missing required elements', {carouselImage, carouselEmpty, prevBtn, nextBtn, indicators});
    return;
  }

  let imagesData = [];
  let currentIndex = 0;

  function renderCarousel() {
    // Debug
    console.log('[Carousel] render called', {imagesCount: imagesData.length, currentIndex});

    if (!imagesData.length) {
      carouselImage.style.display = 'none';
      carouselEmpty.style.display = 'flex';
      prevBtn.style.display = 'none';
      nextBtn.style.display = 'none';
      indicators.innerHTML = '';
      return;
    }

    carouselEmpty.style.display = 'none';
    carouselImage.style.display = 'block';
    carouselImage.src = imagesData[currentIndex];

    // show/hide nav
    const showNav = imagesData.length > 1;
    prevBtn.style.display = showNav ? 'block' : 'none';
    nextBtn.style.display = showNav ? 'block' : 'none';

    // indicators: ensure type="button" (prevents form submit)
    indicators.innerHTML = '';
    imagesData.forEach((_, i) => {
      const btn = document.createElement('button');
      btn.type = 'button'; // important: do not submit the form
      btn.className = i === currentIndex ? 'active' : '';
      btn.title = `Photo ${i+1}`;
      btn.addEventListener('click', (ev) => {
        ev.preventDefault();
        ev.stopPropagation();
        currentIndex = i;
        renderCarousel();
      });
      indicators.appendChild(btn);
    });
  }

  function handleFiles(filesList) {
    imagesData = [];
    currentIndex = 0;
    const files = Array.from(filesList || []);
    if (!files.length) { renderCarousel(); return; }

    // Read each file and render as soon as one is ready
    files.forEach((file, idx) => {
      const reader = new FileReader();
      reader.onload = (e) => {
        imagesData[idx] = e.target.result;
        // call render each time an image becomes available
        renderCarousel();
      };
      reader.onerror = (err) => {
        console.error('[Carousel] FileReader error for', file.name, err);
      };
      reader.readAsDataURL(file);
    });
    // initial render placeholder while loading
    renderCarousel();
  }

  if (input) {
    input.addEventListener('change', function (e) {
      console.log('[Carousel] files changed (count)', e.target.files.length);
      handleFiles(e.target.files);
    });
  }

  prevBtn.addEventListener('click', function (e) {
    e.preventDefault();
    if (!imagesData.length) return;
    currentIndex = (currentIndex - 1 + imagesData.length) % imagesData.length;
    renderCarousel();
  });

  nextBtn.addEventListener('click', function (e) {
    e.preventDefault();
    if (!imagesData.length) return;
    currentIndex = (currentIndex + 1) % imagesData.length;
    renderCarousel();
  });

  // keyboard navigation
  document.addEventListener('keydown', function(e) {
    if (!imagesData.length) return;
    if (e.key === 'ArrowLeft') {
      currentIndex = (currentIndex - 1 + imagesData.length) % imagesData.length;
      renderCarousel();
    } else if (e.key === 'ArrowRight') {
      currentIndex = (currentIndex + 1) % imagesData.length;
      renderCarousel();
    }
  });

  // ensure indicators / nav don't accidentally submit form
  form.addEventListener('submit', function (e) {
    if (!input.files || input.files.length < 3) {
      e.preventDefault();
      alert('Please upload at least 3 photos before posting.');
    }
  });

  // initial placeholder
  renderCarousel();
});
</script>
@endsection
