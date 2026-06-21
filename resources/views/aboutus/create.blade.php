@extends('layouts.app')

@section('content')
    {{-- Page HTML --}}
    @push('styles')
        <link rel="stylesheet" href="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.css">
    @endpush

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">About Us</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="#">About Us</a></li>
                        <li class="breadcrumb-item active">Admin</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">About Us Form</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form action="{{ route('admin.about-us.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="Enter title">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Enter description">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <!-- Image Preview -->
                            <div class="mt-3">
                                <img id="imagePreview" src="#" alt="Preview" style="display:none; max-width: 100%; height: auto; border-radius: 8px;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="mission" class="form-label">Mission</label>
                            <textarea class="form-control @error('mission') is-invalid @enderror" id="mission" name="mission" rows="3" placeholder="Enter mission">{{ old('mission') }}</textarea>
                            @error('mission')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="vision" class="form-label">Vision</label>
                            <textarea class="form-control @error('vision') is-invalid @enderror" id="vision" name="vision" rows="3" placeholder="Enter vision">{{ old('vision') }}</textarea>
                            @error('vision')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->

    @push('scripts')
        <script src="{{ asset('assets/libs/dropzone/dropzone-min.js') }}"></script>
        <script src="{{ asset('assets/libs/filepond/filepond.min.js') }}"></script>
        <script src="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>
        <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>

        <script>
            document.getElementById('image').addEventListener('change', function (event) {
                const preview = document.getElementById('imagePreview');
                const file = event.target.files[0];

                if (!file) {
                    preview.style.display = 'none';
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    preview.style.display = 'none';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };

                reader.readAsDataURL(file);
            });

            CKEDITOR.replace('description');
            CKEDITOR.replace('mission');
            CKEDITOR.replace('vision');
        </script>
    @endpush
@endsection