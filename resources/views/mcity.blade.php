<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>MASTER|CITY</title>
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
                                <a href="#">CITY MASTER</a>
                            </li>
                        </ul>
                    </div>
                    <div class="row mt custom-row">
                        <div class="col-md-12">
                            <!-- ================= CITY FORM ================= -->
                            <div class="card">
                                <div class="card-header card-width d-flex justify-content-between align-items-center">
                                    <h5 class="card-title">City Master</h5>
                                </div>
                                <x-alert></x-alert>
                                <div class="card-body">
                                    @if (isset($edit))
                                        <form action="{{ route('mcity.update', $edit->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                        @else
                                            <form action="{{ route('mcity.store') }}" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf
                                    @endif
                                    <div class="row">
                                        <!-- City Name -->
                                        <div class="col-md-3 mt-mobile">
                                            <label class="form-label small-label">City Name<span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control small-form" name="cityname"
                                                value="@isset($edit){{ $edit->cityname }}@endisset"
                                                placeholder="Enter city name" required>
                                        </div>
                                        <!-- pin Code-->
                                        <div class="col-md-3 ">
                                            <label class="form-label small-label">Pin Code <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" class="form-control small-form" name="pincode"
                                                value="@isset($edit){{ $edit->pincode }}@endisset"
                                                placeholder="Enter pin code">
                                        </div>
                                        <!-- State-->
                                        <div class="col-md-3 ">
                                            <label class="form-label small-label">State</label>
                                            <select class="form-select form-control small-form select2-me py-2"
                                                name="statename" required>
                                                <option value="">-- Select State --</option>
                                                <option value="andhra pradesh"
                                                    @if (isset($edit)) {{ 'andhra pradesh' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Andhra Pradesh</option>
                                                <option value="arunachal pradesh"
                                                    @if (isset($edit)) {{ 'arunachal pradesh' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Arunachal Pradesh</option>
                                                <option value="assam"
                                                    @if (isset($edit)) {{ 'assam' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Assam</option>
                                                <option value="bihar"
                                                    @if (isset($edit)) {{ 'bihar' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Bihar</option>
                                                <option value="chhattisgarh"
                                                    @if (isset($edit)) {{ 'chhattisgarh' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Chhattisgarh</option>
                                                <option value="goa"
                                                    @if (isset($edit)) {{ 'goa' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Goa</option>
                                                <option value="gujarat"
                                                    @if (isset($edit)) {{ 'gujarat' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Gujarat</option>
                                                <option value="haryana"
                                                    @if (isset($edit)) {{ 'haryana' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Haryana</option>
                                                <option value="himachal pradesh"
                                                    @if (isset($edit)) {{ 'himachal pradesh' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Himachal Pradesh</option>
                                                <option value="jharkhand"
                                                    @if (isset($edit)) {{ 'jharkhand' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Jharkhand</option>
                                                <option value="karnataka"
                                                    @if (isset($edit)) {{ 'karnataka' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Karnataka</option>
                                                <option value="kerala"
                                                    @if (isset($edit)) {{ 'kerala' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Kerala</option>
                                                <option value="madhya pradesh"
                                                    @if (isset($edit)) {{ 'madhya pradesh' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Madhya Pradesh</option>
                                                <option value="maharashtra"
                                                    @if (isset($edit)) {{ 'maharashtra' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Maharashtra</option>
                                                <option value="manipur"
                                                    @if (isset($edit)) {{ 'manipur' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Manipur</option>
                                                <option value="meghalaya"
                                                    @if (isset($edit)) {{ 'meghalaya' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Meghalaya</option>
                                                <option value="mizoram"
                                                    @if (isset($edit)) {{ 'mizoram' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Mizoram</option>
                                                <option value="nagaland"
                                                    @if (isset($edit)) {{ 'nagaland' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Nagaland</option>
                                                <option value="odisha"
                                                    @if (isset($edit)) {{ 'odisha' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Odisha</option>
                                                <option value="punjab"
                                                    @if (isset($edit)) {{ 'punjab' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Punjab</option>
                                                <option value="rajasthan"
                                                    @if (isset($edit)) {{ 'rajasthan' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Rajasthan</option>
                                                <option value="sikkim"
                                                    @if (isset($edit)) {{ 'sikkim' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Sikkim</option>
                                                <option value="tamil nadu"
                                                    @if (isset($edit)) {{ 'tamil nadu' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Tamil Nadu</option>
                                                <option value="telangana"
                                                    @if (isset($edit)) {{ 'telangana' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Telangana</option>
                                                <option value="tripura"
                                                    @if (isset($edit)) {{ 'tripura' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Tripura</option>
                                                <option value="uttar pradesh"
                                                    @if (isset($edit)) {{ 'uttar pradesh' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Uttar Pradesh</option>
                                                <option value="uttarakhand"
                                                    @if (isset($edit)) {{ 'uttarakhand' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Uttarakhand</option>
                                                <option value="west bengal"
                                                    @if (isset($edit)) {{ 'west bengal' == $edit->statename ? 'selected' : '' }} @endif>
                                                    West Bengal</option>
                                                <option value="andaman nicobar"
                                                    @if (isset($edit)) {{ 'andaman nicobar' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Andaman and Nicobar Islands</option>
                                                <option value="chandigarh"
                                                    @if (isset($edit)) {{ 'chandigarh' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Chandigarh</option>
                                                <option value="dadra nagar haveli"
                                                    @if (isset($edit)) {{ 'dadra nagar haveli' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Dadra and Nagar Haveli and Daman and Diu</option>
                                                <option value="delhi"
                                                    @if (isset($edit)) {{ 'delhi' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Delhi</option>
                                                <option value="lakshadweep"
                                                    @if (isset($edit)) {{ 'lakshadweep' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Lakshadweep</option>
                                                <option value="puducherry"
                                                    @if (isset($edit)) {{ 'puducherry' == $edit->statename ? 'selected' : '' }} @endif>
                                                    Puducherry</option>
                                            </select>
                                        </div>
                                        <!-- Status -->
                                        <div class="col-md-3 ">
                                            <label class="form-label small-label">Status</label>
                                            <select class="form-select form-control small-form " name="status"
                                                required>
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
                                    <h5 class="card-title mb-0 fw-semibold">City List</h5>
                                    {{-- <a href="{{ route('mcity.create') }}" class="btn btn-sm btn-success">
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
                                                    <th>City Name</th>
                                                    <th>Pin Code</th>
                                                    <th>State</th>
                                                    <th>Status</th>
                                                    <th width="15%">Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($mcities as $row)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="fw-medium text-center">
                                                            {{ ucwords($row->cityname) }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ $row->pincode }}
                                                        </td>
                                                        <td class="text-center">{{ $row->statename }}</td>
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
                                                            <a href="{{ route('mcity.edit', $row->id) }}"
                                                                class="btn btn-sm btn-outline-primary me-1"
                                                                title="Edit">
                                                                <i class="fa fa-edit"></i>
                                                            </a>

                                                            <form action="{{ route('mcity.destroy', $row->id) }}"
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
