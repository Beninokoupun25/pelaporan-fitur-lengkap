@extends('layouts.app')

@section('title', 'Buat Laporan Baru - SIPEDULI')
@section('page-title', 'Buat Laporan Baru')

@section('content')
<div class="container-fluid px-0 px-md-2 px-lg-3">
    <div class="row g-0">
        <!-- Sidebar - Hidden on mobile, visible on desktop -->
        @auth
            <div class="d-none d-md-block col-md-3 col-lg-2 px-0">
                @include('masyarakat.partials.sidebar')
            </div>
        @endauth
        
        <!-- Main Content -->
        <div class="col-12 @auth col-md-9 col-lg-10 @endauth">
            <div class="p-3 p-md-4 p-lg-5">
                <!-- Header with Back Button -->
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 mb-md-4 gap-2">
                    <h4 class="mb-0 fs-4 fs-md-3">
                        <i class="fas fa-plus-circle me-2 text-success"></i>
                        Buat Laporan Baru
                    </h4>
                    <a href="{{ Auth::check() ? route('masyarakat.laporan.index') : route('home') }}" class="btn btn-outline-secondary btn-sm btn-md-md">
                        <i class="fas fa-arrow-left me-2"></i>
                        <span class="d-none d-sm-inline">Kembali</span>
                        <span class="d-sm-none">Back</span>
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <!-- Form Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3 p-md-4">
                        <form action="{{ route('masyarakat.laporan.store') }}" method="POST" enctype="multipart/form-data" id="formLaporan">
                            @csrf
                            
                            <div class="row g-3 g-md-4">
                                <!-- Left Column -->
                                <div class="col-12 col-md-6">
                                    <!-- Judul Laporan -->
                                    <div class="mb-3 mb-md-4">
                                        <label for="judul" class="form-label fw-semibold small text-uppercase text-muted">
                                            Judul Laporan <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control form-control-sm form-control-md @error('judul') is-invalid @enderror" 
                                               id="judul" 
                                               name="judul" 
                                               value="{{ old('judul') }}" 
                                               placeholder="Contoh: Tumpukan sampah di Jl. A. Yani"
                                               required>
                                        @error('judul')
                                            <div class="invalid-feedback small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Deskripsi -->
                                    <div class="mb-3 mb-md-4">
                                        <label for="deskripsi" class="form-label fw-semibold small text-uppercase text-muted">
                                            Deskripsi <span class="text-danger">*</span>
                                        </label>
                                        <textarea class="form-control form-control-sm form-control-md @error('deskripsi') is-invalid @enderror" 
                                                  id="deskripsi" 
                                                  name="deskripsi" 
                                                  rows="4" 
                                                  placeholder="Jelaskan kondisi sampah, jenis, perkiraan volume, dll."
                                                  required>{{ old('deskripsi') }}</textarea>
                                        @error('deskripsi')
                                            <div class="invalid-feedback small">{{ $message }}</div>
                                        @enderror
                                        <div class="d-flex justify-content-end mt-1">
                                            <small id="charCounter" class="text-muted">0/500</small>
                                        </div>
                                    </div>
                                    
                                    <!-- Nama Lokasi -->
                                    <div class="mb-3 mb-md-4">
                                        <label for="lokasi" class="form-label fw-semibold small text-uppercase text-muted">
                                            Nama Lokasi <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control form-control-sm form-control-md @error('lokasi') is-invalid @enderror" 
                                               id="lokasi" 
                                               name="lokasi" 
                                               value="{{ old('lokasi') }}" 
                                               placeholder="Contoh: Jl. A. Yani No. 123, Kel. Batu Merah"
                                               required>
                                        @error('lokasi')
                                            <div class="invalid-feedback small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Kamera Foto -->
                                    <div class="mb-3 mb-md-4">
                                        <label for="foto" class="form-label fw-semibold small text-uppercase text-muted">
                                            Foto Bukti <span class="text-danger">*</span>
                                        </label>
                                        <div class="upload-area border rounded-3 p-3 p-md-4 text-center" id="cameraArea">
                                            <input type="file" 
                                                   class="d-none" 
                                                   id="foto" 
                                                   name="foto" 
                                                   accept="image/jpeg,image/png,image/jpg"
                                                   capture="environment"
                                                   required
                                                   onchange="handleCapturedFile(this)">
                                            <video id="cameraStream" class="d-none rounded w-100 mb-2" style="max-height: 240px; object-fit: cover;" autoplay playsinline></video>
                                            <canvas id="cameraCanvas" class="d-none"></canvas>
                                            <div id="cameraPrompt">
                                                <i class="fas fa-camera fa-2x fa-md-3 text-success mb-2"></i>
                                                <h6 class="fw-bold small">Ambil Foto dari Kamera</h6>
                                                <p class="text-muted small mb-2">
                                                    Gunakan kamera perangkat untuk bukti laporan
                                                </p>
                                                <button type="button" class="btn btn-outline-success btn-sm" onclick="startCamera()">
                                                    <i class="fas fa-video me-2"></i>Buka Kamera
                                                </button>
                                                <button type="button" class="btn btn-outline-info btn-sm ms-1" onclick="document.getElementById('foto').click()">
                                                    <i class="fas fa-mobile-alt me-2"></i>Kamera HP
                                                </button>
                                                <p class="text-muted small mt-2 mb-0">
                                                    Foto otomatis dikompres sebelum dikirim
                                                </p>
                                            </div>
                                            <div id="cameraControls" class="d-none">
                                                <button type="button" class="btn btn-success btn-sm" onclick="captureFromCamera()">
                                                    <i class="fas fa-camera me-2"></i>Ambil Foto
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm ms-1" onclick="stopCamera()">
                                                    <i class="fas fa-times me-2"></i>Batal
                                                </button>
                                            </div>
                                            <div id="filePreview" class="d-none">
                                                <div class="position-relative d-inline-block">
                                                    <img id="previewImage" src="#" alt="Preview" class="img-fluid rounded" style="max-height: 150px;">
                                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2" onclick="removeFile()">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                                <div class="mt-2" id="fileInfo"></div>
                                            </div>
                                        </div>
                                        @error('foto')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Right Column -->
                                <div class="col-12 col-md-6">
                                    <!-- Peta -->
                                    <div class="mb-3 mb-md-4">
                                        <label class="form-label fw-semibold small text-uppercase text-muted">
                                            Pilih Lokasi di Peta <span class="text-danger">*</span>
                                        </label>
                                        <div id="map" style="height: 250px; width: 100%; border-radius: 10px; background: #f0f0f0;"></div>
                                        <small class="text-muted d-block mt-2 small">
                                            <i class="fas fa-hand-pointer me-1"></i>
                                            Klik pada peta untuk menandai titik lokasi
                                        </small>
                                    </div>
                                    
                                    <!-- Koordinat -->
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <label for="latitude" class="form-label small text-muted">Latitude</label>
                                            <input type="text" 
                                                   class="form-control form-control-sm bg-light" 
                                                   id="latitude" 
                                                   name="latitude" 
                                                   value="{{ old('latitude') }}" 
                                                   readonly 
                                                   required>
                                        </div>
                                        <div class="col-6">
                                            <label for="longitude" class="form-label small text-muted">Longitude</label>
                                            <input type="text" 
                                                   class="form-control form-control-sm bg-light" 
                                                   id="longitude" 
                                                   name="longitude" 
                                                   value="{{ old('longitude') }}" 
                                                   readonly 
                                                   required>
                                        </div>
                                    </div>
                                    
                                    <!-- Location Actions -->
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <button type="button" class="btn btn-outline-success btn-sm flex-grow-1" onclick="getCurrentLocation()">
                                            <i class="fas fa-crosshairs me-2"></i>
                                            <span class="d-none d-sm-inline">Pakai Lokasi Saat Ini</span>
                                            <span class="d-sm-none">GPS</span>
                                        </button>
                                        <button type="button" class="btn btn-outline-info btn-sm flex-grow-1" onclick="searchLocation()">
                                            <i class="fas fa-search me-2"></i>
                                            <span class="d-none d-sm-inline">Cari Alamat</span>
                                            <span class="d-sm-none">Cari</span>
                                        </button>
                                    </div>
                                    
                                    <!-- Info Alert -->
                                    <div class="alert alert-info py-2 py-md-3 small mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <span class="d-none d-sm-inline">Pastikan titik lokasi sudah tepat sebelum mengirim laporan.</span>
                                        <span class="d-sm-none">Pastikan titik lokasi tepat.</span>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-3 my-md-4">
                            
                            <!-- Form Actions -->
                            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                                <button type="reset" class="btn btn-outline-secondary btn-sm order-2 order-sm-1">
                                    <i class="fas fa-undo me-2"></i>
                                    <span class="d-none d-sm-inline">Reset</span>
                                    <span class="d-sm-none">Reset</span>
                                </button>
                                <button type="submit" class="btn btn-success btn-sm order-1 order-sm-2" id="btnSubmit">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    <span class="d-none d-sm-inline">Kirim Laporan</span>
                                    <span class="d-sm-none">Kirim</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Custom Variables */
    :root {
        --gradient-primary: linear-gradient(135deg, #28a745, #20c997);
    }

    /* Form Styling */
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #dee2e6;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        padding: 0.5rem 0.75rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    .form-control-sm {
        font-size: 0.85rem;
        padding: 0.4rem 0.65rem;
    }

    /* Upload Area */
    .upload-area {
        background: #f8f9fa;
        border: 2px dashed #dee2e6 !important;
        transition: all 0.3s ease;
        cursor: pointer;
        border-radius: 10px;
    }

    .upload-area:hover {
        border-color: #28a745 !important;
        background: #f1f3f5;
    }

    .upload-area i {
        transition: transform 0.3s ease;
    }

    .upload-area:hover i {
        transform: translateY(-3px);
    }

    /* Map Container - PENTING UNTUK MAP */
    #map {
        z-index: 1;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        background: #f0f0f0;
        min-height: 200px;
    }

    /* Button Styling */
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        padding: 0.4rem 0.75rem;
    }

    .btn-sm {
        font-size: 0.85rem;
        padding: 0.35rem 0.65rem;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .btn-success {
        background: var(--gradient-primary);
        border: none;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #218838, #1e7e34);
    }

    .btn-outline-success {
        border-color: #28a745;
        color: #28a745;
    }

    .btn-outline-success:hover {
        background: #28a745;
        color: white;
    }

    /* Card Styling */
    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    /* Responsive Typography */
    .fs-md-3 { font-size: 1.5rem; }
    .fa-md-3 { font-size: 2rem; }

    @media (min-width: 768px) {
        .form-control-md {
            font-size: 1rem;
            padding: 0.6rem 1rem;
        }
        
        .btn-md-md {
            font-size: 0.95rem;
            padding: 0.5rem 1rem;
        }
        
        .fs-md-3 { font-size: 1.75rem; }
        .fa-md-3 { font-size: 2.5rem; }
        
        #map {
            height: 300px !important;
        }
    }

    /* Mobile Specific */
    @media (max-width: 576px) {
        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        
        .card {
            border-radius: 0;
            border-left: none;
            border-right: none;
        }
        
        #map {
            height: 200px !important;
        }
        
        .upload-area {
            padding: 1rem !important;
        }
        
        .btn {
            min-height: 44px;
        }
    }

    /* Animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .card {
        animation: fadeIn 0.4s ease forwards;
    }

    /* Touch-friendly */
    .btn, .form-control, .form-select {
        min-height: 44px;
    }

    @media (min-width: 768px) {
        .btn, .form-control, .form-select {
            min-height: auto;
        }
    }

    /* Alert Styling */
    .alert-info {
        background-color: rgba(23, 162, 184, 0.1);
        border: none;
        color: #0c5460;
        border-radius: 8px;
    }

    /* Leaflet Popup Customization */
    .leaflet-popup-content {
        min-width: 200px;
        max-width: 250px;
    }
    
    .leaflet-popup-content p {
        margin: 5px 0;
    }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script>
    // Global variables
    var map;
    var marker;
    var geocoder;
    var activeCameraStream = null;

    $(document).ready(function() {
        console.log('Document ready, initializing map...');
        // Tunggu sebentar untuk memastikan DOM siap
        setTimeout(function() {
            initMap();
        }, 200);
        
        initCharCounter();
        
        // Handle orientation change
        $(window).on('orientationchange', function() {
            setTimeout(function() {
                if (map) {
                    map.invalidateSize();
                    console.log('Map resized after orientation change');
                }
            }, 200);
        });
    });

    // Initialize map
    function initMap() {
        console.log('Initializing map...');
        
        var defaultLat = -3.6554;
        var defaultLng = 128.1908;
        
        // Pastikan elemen map ada
        var mapElement = document.getElementById('map');
        if (!mapElement) {
            console.error('Map element not found!');
            return;
        }
        
        console.log('Map element found, creating map...');
        
        try {
            map = L.map('map', {
                center: [defaultLat, defaultLng],
                zoom: 13,
                zoomControl: true,
                scrollWheelZoom: true,
                tap: true
            });
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);
            
            console.log('Map created successfully');
            
            // Inisialisasi geocoder
            geocoder = L.Control.Geocoder.nominatim();
            
            // Click event
            map.on('click', function(e) {
                console.log('Map clicked at:', e.latlng);
                updateMarker(e.latlng.lat, e.latlng.lng);
            });
            
            // Add scale control
            L.control.scale({ imperial: false, metric: true }).addTo(map);
            
            // Handle window resize
            $(window).on('resize', function() {
                clearTimeout(window.mapResizeTimer);
                window.mapResizeTimer = setTimeout(function() {
                    if (map) {
                        map.invalidateSize();
                        console.log('Map resized');
                    }
                }, 100);
            });
            
            @if(old('latitude') && old('longitude'))
                var lat = {{ old('latitude') }};
                var lng = {{ old('longitude') }};
                setTimeout(function() {
                    updateMarker(lat, lng);
                    map.setView([lat, lng], 16);
                }, 300);
            @endif
            
        } catch (error) {
            console.error('Error creating map:', error);
        }
    }

    // Update marker
    function updateMarker(lat, lng) {
        console.log('Updating marker at:', lat, lng);
        
        if (marker) {
            map.removeLayer(marker);
        }
        
        // Hapus circle lama
        map.eachLayer(function(layer) {
            if (layer instanceof L.Circle) {
                map.removeLayer(layer);
            }
        });
        
        marker = L.marker([lat, lng], {
            icon: L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            }),
            draggable: true
        }).addTo(map);
        
        marker.on('dragend', function(e) {
            var pos = e.target.getLatLng();
            console.log('Marker dragged to:', pos);
            updateCoordinates(pos.lat, pos.lng);
        });
        
        updateCoordinates(lat, lng);
        
        // Add circle
        L.circle([lat, lng], {
            color: '#28a745',
            fillColor: '#28a745',
            fillOpacity: 0.1,
            radius: 50
        }).addTo(map);
    }

    // Update coordinates
    function updateCoordinates(lat, lng) {
        $('#latitude').val(lat.toFixed(6));
        $('#longitude').val(lng.toFixed(6));
        
        // Reverse geocoding
        if (geocoder) {
            geocoder.reverse({ lat: lat, lng: lng }, map.getZoom(), function(results) {
                if (results && results.length > 0 && !$('#lokasi').val()) {
                    console.log('Reverse geocode result:', results[0].name);
                    $('#lokasi').val(results[0].name);
                }
            });
        }
    }

    // Get current location
    function getCurrentLocation() {
        if (navigator.geolocation) {
            Swal.fire({
                title: 'Mendapatkan Lokasi',
                text: 'Harap tunggu...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    console.log('Current location:', position.coords);
                    updateMarker(position.coords.latitude, position.coords.longitude);
                    map.setView([position.coords.latitude, position.coords.longitude], 16);
                    Swal.close();
                },
                function(error) {
                    console.error('Geolocation error:', error);
                    let errorMessage = 'Tidak dapat mengakses lokasi.';
                    if (error.code === 1) {
                        errorMessage = 'Izin lokasi ditolak.';
                    } else if (error.code === 2) {
                        errorMessage = 'Posisi tidak tersedia.';
                    } else if (error.code === 3) {
                        errorMessage = 'Waktu habis.';
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: errorMessage
                    });
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Tidak Didukung',
                text: 'Browser Anda tidak mendukung geolokasi.'
            });
        }
    }

    // Search location
    function searchLocation() {
        var address = $('#lokasi').val();
        if (!address) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Masukkan nama lokasi terlebih dahulu'
            });
            return;
        }
        
        if (!geocoder) {
            geocoder = L.Control.Geocoder.nominatim();
        }
        
        Swal.fire({
            title: 'Mencari Lokasi',
            text: 'Harap tunggu...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        geocoder.geocode(address, function(results) {
            Swal.close();
            if (results && results.length > 0) {
                console.log('Geocode result:', results[0]);
                var latlng = results[0].center;
                updateMarker(latlng.lat, latlng.lng);
                map.setView(latlng, 16);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Tidak Ditemukan',
                    text: 'Lokasi tidak ditemukan. Coba dengan kata kunci lain.'
                });
            }
        });
    }

    function startCamera() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            document.getElementById('foto').click();
            return;
        }

        navigator.mediaDevices.getUserMedia({
            video: { facingMode: { ideal: 'environment' } },
            audio: false
        }).then(function(stream) {
            activeCameraStream = stream;
            var video = document.getElementById('cameraStream');
            video.srcObject = stream;
            $('#cameraPrompt').addClass('d-none');
            $('#filePreview').addClass('d-none');
            $('#cameraStream').removeClass('d-none');
            $('#cameraControls').removeClass('d-none');
        }).catch(function() {
            document.getElementById('foto').click();
        });
    }

    function stopCamera() {
        if (activeCameraStream) {
            activeCameraStream.getTracks().forEach(function(track) {
                track.stop();
            });
            activeCameraStream = null;
        }

        $('#cameraStream').addClass('d-none');
        $('#cameraControls').addClass('d-none');
        $('#cameraPrompt').removeClass('d-none');
    }

    function captureFromCamera() {
        var video = document.getElementById('cameraStream');
        if (!video.videoWidth || !video.videoHeight) {
            return;
        }

        var canvas = document.getElementById('cameraCanvas');
        var size = fitInside(video.videoWidth, video.videoHeight, 1280, 1280);
        canvas.width = size.width;
        canvas.height = size.height;
        canvas.getContext('2d').drawImage(video, 0, 0, size.width, size.height);

        canvas.toBlob(function(blob) {
            setCompressedFile(blob, 'kamera-laporan.jpg');
            stopCamera();
        }, 'image/jpeg', 0.75);
    }

    function handleCapturedFile(input) {
        var file = input.files[0];
        
        if (file) {
            var validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!validTypes.includes(file.type)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format Tidak Didukung',
                    text: 'Format file harus JPG, JPEG, atau PNG'
                });
                input.value = '';
                return;
            }

            compressImageFile(file).then(function(blob) {
                setCompressedFile(blob, 'kamera-laporan.jpg');
            });
        }
    }

    function compressImageFile(file) {
        return new Promise(function(resolve) {
            var img = new Image();
            img.onload = function() {
                var canvas = document.getElementById('cameraCanvas');
                var size = fitInside(img.width, img.height, 1280, 1280);
                canvas.width = size.width;
                canvas.height = size.height;
                canvas.getContext('2d').drawImage(img, 0, 0, size.width, size.height);
                canvas.toBlob(function(blob) {
                    resolve(blob);
                    URL.revokeObjectURL(img.src);
                }, 'image/jpeg', 0.75);
            };
            img.src = URL.createObjectURL(file);
        });
    }

    function setCompressedFile(blob, fileName) {
        var compressedFile = new File([blob], fileName, { type: 'image/jpeg' });
        var dataTransfer = new DataTransfer();
        dataTransfer.items.add(compressedFile);
        document.getElementById('foto').files = dataTransfer.files;

        $('#previewImage').attr('src', URL.createObjectURL(compressedFile));
        $('#fileInfo').html(`
            <small class="text-success">
                <i class="fas fa-check-circle me-1"></i>
                Foto siap dikirim (${(compressedFile.size / 1024).toFixed(1)} KB)
            </small>
        `);
        $('#cameraPrompt').addClass('d-none');
        $('#filePreview').removeClass('d-none');
    }

    function fitInside(width, height, maxWidth, maxHeight) {
        var ratio = Math.min(maxWidth / width, maxHeight / height, 1);
        return {
            width: Math.round(width * ratio),
            height: Math.round(height * ratio)
        };
    }

    // Remove file
    function removeFile() {
        stopCamera();
        $('#foto').val('');
        $('#cameraPrompt').removeClass('d-none');
        $('#filePreview').addClass('d-none');
        $('#previewImage').attr('src', '#');
    }

    // Character counter
    function initCharCounter() {
        $('#deskripsi').on('input', function() {
            var length = $(this).val().length;
            $('#charCounter').text(length + '/500');
            
            if (length > 500) {
                $('#charCounter').addClass('text-danger').removeClass('text-muted');
            } else {
                $('#charCounter').removeClass('text-danger').addClass('text-muted');
            }
        });
        
        // Trigger initial count
        if ($('#deskripsi').val()) {
            $('#deskripsi').trigger('input');
        }
    }

    // Form validation
    $('#formLaporan').on('submit', function(e) {
        var lat = $('#latitude').val();
        var lng = $('#longitude').val();
        var deskripsi = $('#deskripsi').val();
        var foto = $('#foto')[0].files[0];
        
        if (!lat || !lng) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Lokasi Belum Dipilih',
                text: 'Silakan pilih lokasi di peta terlebih dahulu'
            });
            return false;
        }
        
        if (deskripsi.length < 20) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Deskripsi Terlalu Pendek',
                text: 'Deskripsi minimal 20 karakter'
            });
            return false;
        }
        
        if (deskripsi.length > 500) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Deskripsi Terlalu Panjang',
                text: 'Deskripsi maksimal 500 karakter'
            });
            return false;
        }

        if (!foto) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Foto Belum Diambil',
                text: 'Silakan ambil foto bukti menggunakan kamera terlebih dahulu'
            });
            return false;
        }
        
        // Konfirmasi
        e.preventDefault();
        Swal.fire({
            icon: 'question',
            title: 'Kirim Laporan?',
            text: 'Pastikan data yang Anda masukkan sudah benar',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Kirim!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $('#btnSubmit').prop('disabled', true);
                $('#btnSubmit').html('<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...');
                e.target.submit();
            }
        });
    });
</script>
@endpush
