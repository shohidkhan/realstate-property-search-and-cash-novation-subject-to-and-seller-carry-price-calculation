@extends('backend.app')
@section('title', 'Home how works')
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

                    <li class="breadcrumb-item text-muted"> Plan </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>

    <section>
        <div class="container-fluid">
            <div class="row">

                <div class="col-lg-12">
                    <div class="bg-white p-5">
                        <div class="d-flex justify-content-start mb-5">
                            <a href="{{ route('admin.plan.create') }}" class="btn btn-primary">Add
                                Add Plan</a>
                        </div>
                        <div class="row" id="plan_cards">
                            @foreach ($plans as $plan)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card h-100 shadow-sm border-0 position-relative rounded rounded-3">

                                        <!-- Card Header -->
                                        <div
                                            class="card-header bg-primary text-white border-0 text-center pt-4 pb-3  rounded-top">
                                            <h4 class="card-title fw-bold text-white mb-2">{{ $plan->name }}</h4>
                                            <div class="price-section">
                                                <span
                                                    class="h2 fw-bold text-white  ">${{ number_format($plan->price, 2) }}</span>

                                                <span>/monthly</span>
                                            </div>
                                        </div>

                                        <!-- Card Body -->
                                        <div class="card-body px-4">
                                            <!-- Features List -->
                                            <div class="features-list mb-4">
                                                {{ $plan->description }}
                                            </div>

                                            <!-- Plan Details -->
                                            <div class="plan-details mb-4">
                                                <div
                                                    class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                                    <span class="text-muted">Duration:</span>
                                                    <span class="fw-semibold">
                                                        One Month
                                                    </span>
                                                </div>

                                                <div class="mt-3">
                                                    {{-- {{ json_decode($plan->features) }} --}}
                                                    <ul>
                                                        @foreach (json_decode($plan->features) as $feature)
                                                            <li class="my-2">{{ $feature }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>

                                            </div>
                                        </div>

                                        <!-- Card Footer -->
                                        <div class="card-footer bg-light border-0 px-4 pb-4">
                                            <div class="d-grid gap-2">

                                                <a href="{{ route('admin.plan.edit', $plan->id) }}"
                                                    class="btn btn-warning btn-sm rounded-pill">Edit</a>

                                                <a href="#" onclick="showDeleteConfirm({{ $plan->id }})"
                                                    class="btn btn-danger btn-sm rounded-pill" data-id="{{ $plan->id }}"
                                                    data-type="plan">
                                                    Delete
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection


@push('script')
    <script>
        // delete Confirm
        function showDeleteConfirm(id) {
            event.preventDefault();
            Swal.fire({
                title: 'Are you sure you want to delete this record?',
                text: 'If you delete this, it will be gone forever.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteItem(id);
                }
            });
        }

        // Delete Button
        function deleteItem(id) {
            let url = '{{ route('admin.plan.destroy', ':id') }}';
            let csrfToken = '{{ csrf_token() }}';
            $.ajax({
                type: "DELETE",
                url: url.replace(':id', id),
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                success: function(resp) {
                    console.log(resp);
                    // Reloade DataTable
                    $('#data-table').DataTable().ajax.reload();
                    if (resp.success === true) {
                        // show toast message
                        toastr.success(resp.message);
                        $('#plan_cards').load(location.href + " #plan_cards>*", "");

                    } else if (resp.errors) {
                        toastr.error(resp.errors[0]);
                    } else {
                        toastr.error(resp.message);
                    }
                },
                error: function(error) {
                    // location.reload();
                }
            })
        }
    </script>
@endpush
