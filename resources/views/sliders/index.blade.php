@extends('layouts.app')


@section('content')

    {{-- Page HTML --}}




    {{-- Page-specific CSS --}}
    @push('styles')

    @endpush
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Sliders</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="#">Sliders</a></li>
                        <li class="breadcrumb-item active">Admin</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- end page title -->
    <div class="row">
        <div class="col-xxl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Slider Form</h4>
                    <a href="{{ route('admin.sliders.create') }}" class="btn btn-sm btn-success edit-item-btn"> Add</a>
                </div><!-- end card header -->
                <div class="card-body">
                    <!-- Striped Rows -->
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Sl No</th>
                                <th scope="col">Image</th>
                                <th scope="col">Title</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sliders as $slider)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>
                                        @if ($slider->image)
                                            <img src="{{ asset('storage/' . $slider->image) }}" alt="{{ $slider->title }}" width="50" height="50" style="object-fit: cover; border-radius: 4px;">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $slider->title }}</td>
                                    <td>
                                        <span class="badge {{ $slider->status ? 'bg-success' : 'bg-danger' }}">
                                            {{ $slider->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="hstack gap-3">
                                            <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-sm btn-primary edit-item-btn">
                                                <i class="ri-edit-line align-bottom me-1"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger remove-item-btn" onclick="return confirm('Are you sure you want to delete this slider?')">
                                                    <i class="ri-delete-bin-2-line align-bottom me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>







    <!--end row-->


    @push('scripts')
        <script src="{{ asset('assets/libs/dropzone/dropzone-min.js') }}"></script>
        <script src="{{ asset('assets/libs/filepond/filepond.min.js') }}"></script>
        <script src="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>

        <script>
            console.log('Page-specific JS loaded');
        </script>
    @endpush
@endsection