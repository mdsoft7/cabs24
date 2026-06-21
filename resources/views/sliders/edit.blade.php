@extends('layouts.app')

@section('content')
    {{-- Page HTML --}}
    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
        <style>
            .image-crop-container {
                max-width: 100%;
                max-height: 500px;
                overflow: hidden;
                background: #f8f9fa;
                border-radius: 8px;
            }
            .crop-controls {
                margin-top: 15px;
            }
            .crop-controls .btn {
                margin-right: 5px;
                margin-bottom: 5px;
            }
            #cropperImage {
                max-width: 100%;
                display: block;
            }
            .cropper-modal {
                display: none;
                position: fixed;
                z-index: 1050;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                overflow: auto;
                background-color: rgba(0,0,0,0.8);
            }
            .cropper-modal-content {
                background-color: #fff;
                margin: 2% auto;
                padding: 20px;
                border-radius: 8px;
                width: 90%;
                max-width: 900px;
            }
            .cropper-modal-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
            }
            .close-cropper {
                font-size: 28px;
                font-weight: bold;
                cursor: pointer;
                color: #aaa;
            }
            .close-cropper:hover {
                color: #000;
            }
        </style>
    @endpush

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Slider</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="#">Sliders</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-8">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Edit Slider Form</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data" id="sliderForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $slider->title) }}" placeholder="Enter title">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="subtitle" class="form-label">Subtitle</label>
                            <textarea class="form-control @error('subtitle') is-invalid @enderror" id="subtitle" name="subtitle" rows="3" placeholder="Enter subtitle">{{ old('subtitle', $slider->subtitle) }}</textarea>
                            @error('subtitle')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="button_text" class="form-label">Button Text</label>
                            <input type="text" class="form-control @error('button_text') is-invalid @enderror" id="button_text" name="button_text" value="{{ old('button_text', $slider->button_text) }}" placeholder="Enter button text">
                            @error('button_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="button_url" class="form-label">Button URL</label>
                            <input type="url" class="form-control @error('button_url') is-invalid @enderror" id="button_url" name="button_url" value="{{ old('button_url', $slider->button_url) }}" placeholder="Enter button URL">
                            @error('button_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Slider Image <span class="text-muted">(Recommended: 1920x1080px)</span></label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                            <small class="text-muted">Click "Edit & Crop Image" after selecting a new image to resize and crop.</small>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <!-- Hidden input for cropped image -->
                            <input type="hidden" id="croppedImage" name="cropped_image">

                            <!-- Image Preview -->
                            <div class="mt-3" id="previewContainer">
                                @if ($slider->image)
                                    <img id="imagePreview" src="{{ asset('storage/' . $slider->image) }}" alt="Preview" style="max-width: 100%; height: auto; border-radius: 8px; border: 2px solid #e9ecef;">
                                    <div class="mt-2" id="previewActions">
                                        <button type="button" class="btn btn-sm btn-primary" id="editImageBtn">
                                            <i class="ri-crop-line me-1"></i> Edit & Crop Image
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" id="removeImageBtn">
                                            <i class="ri-delete-bin-line me-1"></i> Reset
                                        </button>
                                    </div>
                                @else
                                    <img id="imagePreview" src="#" alt="Preview" style="display:none; max-width: 100%; height: auto; border-radius: 8px; border: 2px solid #e9ecef;">
                                    <div class="mt-2" id="previewActions" style="display:none;">
                                        <button type="button" class="btn btn-sm btn-primary" id="editImageBtn">
                                            <i class="ri-crop-line me-1"></i> Edit & Crop Image
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" id="removeImageBtn">
                                            <i class="ri-delete-bin-line me-1"></i> Remove
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="form-check form-switch form-switch-lg" dir="ltr">
                            <input type="checkbox" class="form-check-input" id="status" name="status" value="1" {{ old('status', $slider->status) ? 'checked' : '' }}>
                            <label class="form-check-label" for="status">Status</label>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">
                            <i class="ri-save-line me-1"></i> Update
                        </button>
                        <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary mt-3">
                            <i class="ri-arrow-left-line me-1"></i> Back
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Cropper Modal -->
    <div id="cropperModal" class="cropper-modal">
        <div class="cropper-modal-content">
            <div class="cropper-modal-header">
                <h5><i class="ri-crop-line me-2"></i> Crop & Resize Image</h5>
                <span class="close-cropper">&times;</span>
            </div>
            <div class="image-crop-container">
                <img id="cropperImage" src="" alt="Image to crop">
            </div>
            <div class="crop-controls">
                <div class="btn-group mb-2" role="group">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="zoomIn">
                        <i class="ri-zoom-in-line"></i> Zoom In
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="zoomOut">
                        <i class="ri-zoom-out-line"></i> Zoom Out
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="rotateLeft">
                        <i class="ri-anticlockwise-line"></i> Rotate Left
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="rotateRight">
                        <i class="ri-clockwise-line"></i> Rotate Right
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="flipHorizontal">
                        <i class="ri-expand-left-right-line"></i> Flip H
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="flipVertical">
                        <i class="ri-expand-up-down-line"></i> Flip V
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="reset">
                        <i class="ri-restart-line"></i> Reset
                    </button>
                </div>
                <div class="mb-2">
                    <label class="form-label">Aspect Ratio:</label>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-info btn-sm aspect-ratio-btn" data-ratio="1.7777777777777777">16:9 (Slider)</button>
                        <button type="button" class="btn btn-outline-info btn-sm aspect-ratio-btn" data-ratio="1.3333333333333333">4:3</button>
                        <button type="button" class="btn btn-outline-info btn-sm aspect-ratio-btn" data-ratio="1">1:1 (Square)</button>
                        <button type="button" class="btn btn-outline-info btn-sm aspect-ratio-btn" data-ratio="NaN">Free</button>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-secondary" id="cancelCrop">Cancel</button>
                    <button type="button" class="btn btn-success" id="applyCrop">
                        <i class="ri-check-line me-1"></i> Apply Crop
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

        <script>
            let cropper = null;
            let currentImageFile = null;
            let scaleX = 1;
            let scaleY = 1;

            const existingImageUrl = "{{ $slider->image ? asset('storage/' . $slider->image) : '' }}";

            // Image selection handler
            document.getElementById('image').addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    alert('Please select an image file');
                    return;
                }

                currentImageFile = file;
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('imagePreview').src = e.target.result;
                    document.getElementById('previewContainer').style.display = 'block';
                    document.getElementById('previewActions').style.display = 'block';
                    document.getElementById('removeImageBtn').textContent = 'Remove';
                };
                reader.readAsDataURL(file);
            });

            // Edit image button
            document.getElementById('editImageBtn').addEventListener('click', function() {
                const previewSrc = document.getElementById('imagePreview').src;
                if (!previewSrc || previewSrc === '#' || previewSrc === window.location.href) return;

                document.getElementById('cropperImage').src = previewSrc;
                document.getElementById('cropperModal').style.display = 'block';
                
                // Initialize cropper
                setTimeout(() => {
                    if (cropper) {
                        cropper.destroy();
                    }
                    cropper = new Cropper(document.getElementById('cropperImage'), {
                        aspectRatio: 16 / 9, // Default slider ratio
                        viewMode: 1,
                        autoCropArea: 1,
                        responsive: true,
                        background: false,
                        guides: true,
                        center: true,
                        highlight: true,
                        cropBoxResizable: true,
                        cropBoxMovable: true,
                        dragMode: 'move'
                    });
                }, 100);
            });

            // Remove image button
            document.getElementById('removeImageBtn').addEventListener('click', function() {
                if (this.textContent.trim() === 'Reset' && existingImageUrl) {
                    document.getElementById('imagePreview').src = existingImageUrl;
                    document.getElementById('image').value = '';
                    document.getElementById('croppedImage').value = '';
                    currentImageFile = null;
                } else {
                    document.getElementById('image').value = '';
                    document.getElementById('croppedImage').value = '';
                    if (existingImageUrl) {
                        document.getElementById('imagePreview').src = existingImageUrl;
                        this.textContent = 'Reset';
                    } else {
                        document.getElementById('previewContainer').style.display = 'none';
                    }
                    currentImageFile = null;
                }
            });

            // Close modal
            document.querySelector('.close-cropper').addEventListener('click', function() {
                document.getElementById('cropperModal').style.display = 'none';
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
            });

            document.getElementById('cancelCrop').addEventListener('click', function() {
                document.getElementById('cropperModal').style.display = 'none';
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
            });

            // Cropper controls
            document.getElementById('zoomIn').addEventListener('click', () => cropper && cropper.zoom(0.1));
            document.getElementById('zoomOut').addEventListener('click', () => cropper && cropper.zoom(-0.1));
            document.getElementById('rotateLeft').addEventListener('click', () => cropper && cropper.rotate(-45));
            document.getElementById('rotateRight').addEventListener('click', () => cropper && cropper.rotate(45));
            document.getElementById('flipHorizontal').addEventListener('click', function() {
                if (cropper) {
                    scaleX = -scaleX;
                    cropper.scaleX(scaleX);
                }
            });
            document.getElementById('flipVertical').addEventListener('click', function() {
                if (cropper) {
                    scaleY = -scaleY;
                    cropper.scaleY(scaleY);
                }
            });
            document.getElementById('reset').addEventListener('click', function() {
                if (cropper) {
                    cropper.reset();
                    scaleX = 1;
                    scaleY = 1;
                }
            });

            // Aspect ratio buttons
            document.querySelectorAll('.aspect-ratio-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const ratio = parseFloat(this.dataset.ratio);
                    if (cropper) {
                        cropper.setAspectRatio(ratio);
                    }
                    // Update active state
                    document.querySelectorAll('.aspect-ratio-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // Apply crop
            document.getElementById('applyCrop').addEventListener('click', function() {
                if (!cropper) return;

                // Get cropped canvas
                const canvas = cropper.getCroppedCanvas({
                    maxWidth: 1920,
                    maxHeight: 1080,
                    fillColor: '#fff',
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high'
                });

                // Convert to blob and create file
                canvas.toBlob(function(blob) {
                    // Update preview
                    const url = URL.createObjectURL(blob);
                    document.getElementById('imagePreview').src = url;

                    // Convert blob to base64 for hidden input
                    const reader = new FileReader();
                    reader.onloadend = function() {
                        document.getElementById('croppedImage').value = reader.result;
                    };
                    reader.readAsDataURL(blob);

                    // Close modal
                    document.getElementById('cropperModal').style.display = 'none';
                    if (cropper) {
                        cropper.destroy();
                        cropper = null;
                    }
                }, 'image/jpeg', 0.9);
            });

            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                const modal = document.getElementById('cropperModal');
                if (event.target === modal) {
                    modal.style.display = 'none';
                    if (cropper) {
                        cropper.destroy();
                        cropper = null;
                    }
                }
            });
        </script>
    @endpush
@endsection