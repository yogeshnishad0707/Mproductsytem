<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Product|Sub-Category</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="../assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

    {{-- now start top-files --}}
    @include('inc.topfiles')
    {{-- now end top-files --}}
    {{-- top section ka css --}}
    <style>
        .mt {
            margin-top: -20px;
        }

        .card-title {
            font-size: 14px;
        }

        .page-header {
            margin-left: -60px;
            margin-top: -21px;
        }

        .card-width {
            padding: 4px 14px !important;
        }

        .small-label {
            font-size: 13px !important;
            margin-bottom: 3px;
            display: block;
            margin-top: -10px;
        }

        .small-form {
            padding: 4px 18px !important;
        }

        /* Desktop & Tablet */
        @media (min-width: 768px) {
            .custom-row {
                margin-left: -27px;
                margin-right: -27px;
            }
        }

        /* Mobile */
        @media (max-width: 767px) {
            .custom-row {
                margin-left: -25px;
                margin-right: -25px;
            }

            .header-mobile {
                margin-left: -14px;
                margin-top: -30px;
            }

            .small-label {
                font-size: 12px !important;
                margin-top: 10px;
            }

            .mt-mobile {
                margin-top: -16px;
            }
        }
    </style>
    {{-- second section css --}}
    <style>
        .compact-card-top {
            margin-top: -10px;
        }

        /* Card Header */
        .compact-card .card-header {
            padding: 6px 10px;
        }

        /* Card Title */
        .compact-card .card-title {
            font-size: 14px;
        }

        /* Card Body */
        .compact-card .card-body {
            padding: 8px;
        }

        /* Table */
        .compact-card table {
            font-size: 13px;
        }

        /* Table head */
        .compact-card thead th {
            padding: 6px;
            font-size: 12px;
        }

        /* Table body */
        .compact-card tbody td {
            padding: 6px;
            vertical-align: middle;
        }

        /* Badge */
        .compact-card .badge {
            font-size: 11px;
            padding: 4px 10px;
        }

        /* Action buttons */
        .compact-card .btn-sm {
            padding: 2px 6px;
            font-size: 11px;
        }


        @media (max-width: 576px) {
            .compact-card table {
                font-size: 12px;
            }

            .compact-card .card-title {
                font-size: 13px;
            }

            .compact-card .badge {
                font-size: 10px;
            }

            .compact-card .btn-sm {
                padding: 2px 5px;
            }
        }
    </style>
    {{-- second section table --}}
    <style>
        #datatables tbody tr td {
            padding: 6px 8px !important;
            font-size: 14px;
            line-height: 1.2;
        }

        #datatables tbody tr {
            height: 38px;
        }

        #datatables .badge {
            padding: 4px 10px;
            font-size: 12px;
        }

        #datatables .btn-sm {
            padding: 4px 8px;
            font-size: 12px;
        }
    </style>

</head>

<body>
    <div class="wrapper">

        <!-- Sidebar -->
        @include('inc.sidemenu')
        <!-- End Sidebar -->

        <div class="main-panel">
            {{-- start header --}}
            @include('inc.header')
            {{-- end header --}}
            <div class="container">
                <div class="page-inner">
                    <div class="page-header header-mobile">
                        <ul class="breadcrumbs">
                            <li class="nav-home">
                                <a href="{{ route('index') }}">
                                    <i class="icon-home"></i>
                                </a>
                            </li>
                            <li class="separator">
                                <i class="icon-arrow-right"></i>
                            </li>
                            <li class="nav-item">
                                <a href="#">Product Sub-Category</a>
                            </li>
                        </ul>
                    </div>
                    <div class="row mt custom-row">
                        <div class="col-md-12">
                            <!-- =================SUB-CATEGORY FORM ================= -->
                            <div class="card">
                                <div class="card-header card-width d-flex justify-content-between align-items-center">
                                    <h5 class="card-title">Product Sub-Category</h5>
                                </div>
                                <x-alert></x-alert>
                                <div class="card-body">
                                    @if (isset($edit))
                                        <form action="{{ route('psubcategory.update', $edit->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                        @else
                                            <form action="{{ route('psubcategory.store') }}" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf
                                    @endif
                                    <div class="row">
                                        <!-- Sub-Category Name -->
                                        <div class="col-md-3 mt-mobile">
                                            <label class="form-label small-label">Sub-Category Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control small-form" name="category_name"
                                                value="@isset($edit){{ $edit->category_name }}@endisset"
                                                placeholder="Enter sub-category name" required>
                                        </div>
                                        <!-- Category Name -->
                                        <div class="col-md-3 ">
                                            <label class="form-label small-label">Category Name</label>
                                            <select class="form-select form-control small-form" name="cate_id" required>
                                                <option value="">-- Select Category --</option>
                                                @foreach ($pcategories as $row1)
                                                    <option value="{{ $row1->id }}"
                                                        @if (isset($edit)) {{ $row1->id == $edit->cate_id ? 'selected' : '' }} @endif>
                                                        {{ ucwords($row1->category_name) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- Category image-->
                                        <div class="col-md-3 ">
                                            <label class="form-label small-label">Image </label>
                                            <input type="file" class="form-control small-form" name="category_image"
                                                value="@isset($edit){{ $edit->category_image }}@endisset">
                                            @isset($edit)
                                                <img src="{{ asset('public/ProSubCategory_Img/' . $edit->category_image) }}"
                                                    alt="Category img" width="25%">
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
                                    <h5 class="card-title mb-0 fw-semibold">Sub-Category List</h5>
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
                                                    <th>Sub-Category</th>
                                                    <th>Category</th>
                                                    <th>Image</th>
                                                    <th>Status</th>
                                                    <th width="15%">Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($psubcategories as $row)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="fw-medium text-center">
                                                            {{ ucwords($row->category_name) }}
                                                        </td>
                                                        <td class="fw-medium text-center">
                                                            {{ ucwords(getval('pcategories', 'id', $row->cate_id, 'category_name')) }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if (!empty($row->category_image))
                                                                <img src="{{ asset('public/ProSubCategory_Img/' . $row->category_image) }}"
                                                                    alt="Category Img" width="20%">
                                                            @else
                                                                NA
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if ($row->status == 'active')
                                                                <span
                                                                    class="badge rounded-pill bg-success-subtle text-success px-3 py-2 fs-6">
                                                                    Active
                                                                </span>
                                                            @else
                                                                <span
                                                                    class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 fs-6">
                                                                    Inactive
                                                                </span>
                                                            @endif
                                                        </td>

                                                        <td class="text-center">
                                                            <a href="{{ route('psubcategory.edit', $row->id) }}"
                                                                class="btn btn-sm btn-outline-primary me-1"
                                                                title="Edit">
                                                                <i class="fa fa-edit"></i>
                                                            </a>

                                                            <form action="{{ route('psubcategory.destroy', $row->id) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-sm btn-outline-danger"
                                                                    title="Delete"
                                                                    onclick="return confirm('Are you sure?')">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>


                </div>
            </div>

            {{-- start footer --}}
            @include('inc.footer')
            {{-- end footer --}}
        </div>

    </div>
    {{-- start script --}}
    @include('inc.script')
    {{-- end script --}}
</body>

</html>
