@extends('backend.app')
@section('title', 'Plan edit')
@section('page-content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Dashboard <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary"> Home </a>
                    </li>

                    <li class="breadcrumb-item text-muted"> Plan edit </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-body">
                        <h1 class="mb-4">Plan edit</h1>
                        <form action="{{ route('admin.plan.update', $plan->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="mt-4 col-lg-4">
                                    <label for="name" class="form-label">Name</label>
                                    <input name="name" id="name" id="description"
                                        class="form-control @error('name') is-invalid @enderror" placeholder="Enter name"
                                        value="{{ old('name', $plan->name) }}">
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="price" class="form-label">Price</label>
                                    <input name="price" id="price"
                                        class="form-control @error('price') is-invalid @enderror" placeholder="Enter price"
                                        value="{{ old('price', $plan->price) }}">
                                    @error('price')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="description" class="form-label">description</label>
                                    <input name="description" id="description"
                                        class="form-control @error('description') is-invalid @enderror"
                                        placeholder="Enter description"
                                        value="{{ old('description', $plan->description) }}">
                                    @error('description')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>


                                <div class="col-lg-12 mt-5">
                                    <div>
                                        <button type="button" id="add_feature_btn" class="btn btn-primary btn-sm">Add
                                            +</button>
                                    </div>

                                    <div class="row mt-4" id="features_section">
                                        @foreach (json_decode($plan->features ?? '[]') as $feature)
                                            <div class="col-lg-4 mb-3 feature-item">
                                                <label for="features" class="form-label">Feature</label>
                                                <div class="input-group">
                                                    <input type="text" name="features[]"
                                                        class="form-control @error('features') is-invalid @enderror"
                                                        placeholder="Enter description"
                                                        value="{{ old('features.' . $loop->index, $feature) }}">

                                                    <button type="button" class="btn btn-danger remove-feature">×</button>
                                                </div>
                                                @error('features.' . $loop->index)
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        @endforeach
                                    </div>
                                </div>





                            </div>
                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.plan.index') }}" class="btn btn-danger btn-lg">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        document.getElementById('add_feature_btn').addEventListener('click', function() {
            const container = document.getElementById('features_section');

            const newFeature = document.createElement('div');
            newFeature.classList.add('col-lg-4', 'mb-3', 'feature-item');

            newFeature.innerHTML = `
            <label for="features" class="form-label">Description</label>
            <div class="input-group">
                <input type="text" name="features[]" class="form-control" placeholder="Enter description">
                <button type="button" class="btn btn-danger remove-feature">×</button>
            </div>
        `;

            container.appendChild(newFeature);
        });

        // Remove feature field
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-feature')) {
                e.target.closest('.feature-item').remove();
            }
        });
    </script>
@endpush
