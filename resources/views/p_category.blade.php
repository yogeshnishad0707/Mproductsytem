@extends('layouts.app')
@section('title', 'Category Management')
@section('content')

    <div class="page-inner">
        <div class="page-header header-mobile">
            <ul class="breadcrumbs">
                {{-- <li class="nav-home">
                    <a href="{{ route('index') }}">
                        <i class="icon-home"></i>
                    </a>
                </li> --}}
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Product Category</a>
                </li>
            </ul>
        </div>
        <div class="row mt custom-row">
            <div class="col-md-12">
                <!-- ================= CATEGORY FORM ================= -->
                <div class="card">
                    <div class="card-header card-width d-flex justify-content-between align-items-center">
                        <h5 class="card-title">Product Category</h5>
                    </div>
                    <x-alert></x-alert>
                    <div class="card-body">
                        @if (isset($edit))
                            <form action="" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                            @else
                                <form action="" method="POST" enctype="multipart/form-data">
                                    @csrf
                        @endif
                        <div class="row">
                            <!-- Category Name -->
                            <div class="col-md-3 mt-mobile">
                                <label class="form-label small-label">Category Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control small-form" name="category_name"
                                    value="@isset($edit){{ $edit->category_name }}@endisset"
                                    placeholder="Enter category name" required>
                            </div>
                            <!-- Category Code-->
                            <div class="col-md-3 ">
                                <label class="form-label small-label">Category Code <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control small-form" name="category_code"
                                    value="@isset($edit){{ $edit->category_code }}@endisset"
                                    placeholder="Enter category code">
                            </div>
                            <!-- Category image-->
                            <div class="col-md-3 ">
                                <label class="form-label small-label">Image </label>
                                <input type="file" class="form-control small-form" name="category_image"
                                    value="@isset($edit){{ $edit->category_image }}@endisset">
                                @isset($edit)
                                    <img src="{{ asset('public/ProCategory_Img/' . $edit->category_image) }}" alt="Category img"
                                        width="25%">
                                @endisset
                            </div>
                            <!-- Status -->
                            <div class="col-md-3 ">
                                <label class="form-label small-label">Status</label>
                                <select class="form-select form-control small-form" name="status" required>
                                    <option value="">-- Select Status --</option>
                                    <option
                                        value="active"@if (isset($edit)) {{ $edit->status == 'active' ? 'selected' : '' }} @endif>
                                        Active</option>
                                    <option
                                        value="in-active"@if (isset($edit)) {{ $edit->status == 'in-active' ? 'selected' : '' }} @endif>
                                        In-Active</option>
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-12 text-center mt-3">
                                <button type="submit" class="btn btn-success px-3 py-2">
                                    <i class="fa fa-save"></i> Save
                                </button>
                                <button type="reset" class="btn btn-danger px-3 py-2">
                                    Cancel
                                </button>
                            </div>

                        </div>
                        </form>
                    </div>
                </div>

                <!-- ================= CATEGORY LIST ================= -->
                {{-- <div class="card shadow-sm border-0"> --}}
                <div class="card shadow-sm border-0 compact-card compact-card-top">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-semibold">Category List</h5>
                        {{-- <a href="{{ route('pcategory.create') }}" class="btn btn-sm btn-success">
                                        <i class="fa fa-plus"></i> Add Category
                                    </a> --}}
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatables"
                                class="table table-striped table-hover table-sm align-middle text-nowrap">
                                <thead class="table-light">
                                    <tr class="text-center">
                                        <th width="5%">S.No.</th>
                                        <th>Category Name</th>
                                        <th>Category Code</th>
                                        <th>Image</th>
                                        <th>Status</th>
                                        <th width="15%">Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>


    </div>
@endsection
