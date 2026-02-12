@extends('layouts.app')

@section('title', 'Product Management')

@section('content')
    <div class="container-fluid">
        <!-- Page Header with Stats -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Product Management</h1>
                <p class="mb-0 text-muted">Manage all products in your inventory</p>
            </div>
            <div>
              <div class="my-4">
    <form action="{{ route('product.import') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="row align-items-end">
            <!-- Excel File -->
            <div class="col-12 col-md-4 col-lg-4">
               
                <input type="file"
                       name="excel_file"
                       class="form-control form-control-sm"
                       accept=".xlsx,.xls,.csv"
                       required>
            </div>

            <!-- Upload Button -->
            <div class="col-12 col-md-2 col-lg-5 d-flex">
                <button type="submit" class="btn btn-sm btn-success w-50">
                    <i class="fas fa-file-excel me-1"></i> Upload
                </button>
                <a href="{{ route('product.template') }}"
                   class="btn btn-sm btn-outline-primary w-50">
                    <i class="fas fa-download me-1"></i> Template
                </a>
            </div>

        

            <!-- Add Product -->
            <div class="col-12 col-md-3 col-lg-3">
                <a href="{{ route('products.create') }}"
                   class="btn btn-sm btn-primary w-100">
                    <i class="fas fa-plus me-1"></i> Add Product
                </a>
            </div>
        </div>
    </form>
</div>


              

            </div>
        </div>

        <!-- Search & Filter Card -->
        {{-- <form method="GET" action="{{ route('products.index') }}">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light py-3">
                    <h6 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-filter me-2"></i>Filter Products
                    </h6>
                </div>
                <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-undo"></i> Reset
                        </a>

                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                <div class="card-body">
                    <div class="row g-3 align-items-end">

                        <!-- FROM DATE -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">From Date</label>
                            <input type="date" name="from_date" class="form-control"
                                value="{{ request('from_date', now()->toDateString()) }}">
                        </div>

                        <!-- TO DATE -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">To Date</label>
                            <input type="date" name="to_date" class="form-control"
                                value="{{ request('to_date', now()->toDateString()) }}">
                        </div>

                        <!-- PRODUCT -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Product</label>
                            <select class="form-select" name="product_id">
                                <option value="">All</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- BRAND -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Brand</label>
                            <select class="form-select" name="company_id">
                                <option value="">All</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- SALT -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Salt Composition</label>
                            <select class="form-select" name="salt_composition_id">
                                <option value="">All</option>
                                @foreach ($soltcompositions as $salt)
                                    <option value="{{ $salt->id }}"
                                        {{ request('salt_composition_id') == $salt->id ? 'selected' : '' }}>
                                        {{ $salt->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- CATEGORY -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Category</label>
                            <select class="form-select" name="category_id">
                                <option value="">All</option>
                                @foreach ($product_categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- BUTTONS -->
                    
                </div>
            </div>
        </form> --}}
        <form method="GET" action="{{ route('products.index') }}">
            <div class="card shadow-sm border-0 mb-4">

                <!-- HEADER WITH BUTTONS -->
                <div class="card-header bg-light py-1 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-filter me-2"></i>Filter Products
                    </h6>

                    <div class="d-flex gap-2">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-undo"></i> Reset
                        </a>

                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>

                <!-- BODY -->
                <div class="card-body">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">From Date</label>
                            <input type="date" name="from_date" class="form-control"
                                value="{{ request('from_date', now()->toDateString()) }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">To Date</label>
                            <input type="date" name="to_date" class="form-control"
                                value="{{ request('to_date', now()->toDateString()) }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Product</label>
                            <select class="form-select form-control" name="product_id">
                                <option value="">All</option>
                                @foreach ($allProducts as $product)
                                    <option value="{{ $product->id }}"
                                        {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Brand</label>
                            <select class="form-select form-control" name="company_id">
                                <option value="">All</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Salt Composition</label>
                            <select class="form-select form-control" name="salt_composition_id">
                                <option value="">All</option>
                                @foreach ($soltcompositions as $salt)
                                    <option value="{{ $salt->id }}"
                                        {{ request('salt_composition_id') == $salt->id ? 'selected' : '' }}>
                                        {{ $salt->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Category</label>
                            <select class="form-select form-control" name="category_id">
                                <option value="">All</option>
                                @foreach ($product_categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>
            </div>
        </form>


        <x-alert></x-alert>
        <!-- Products Table Card -->

        <div class="card shadow">
            <div class="card-header py-1 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list me-2"></i>Products List</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatables" class="table table-striped table-hover table-sm align-middle text-nowrap">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th width="5%">#</th>
                                <th>Product Name</th>
                                <th>Generic Name</th>
                                <th>Image</th>
                                <th>Brand</th>
                                <th>Sold Composition</th>
                                <th>Category</th>
                                <th>Sub-Category</th>
                                <th>Power</th>
                                <th>Unit</th>
                                <th>HSN-Code</th>
                                <th>Gst</th>
                                <th>Side-Effect</th>
                                <th>Description</th>
                                {{-- <th>Status</th> --}}
                                <th width="15%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $row)
                                <tr>
                                    <td class="text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">{{ $loop->iteration }}</td>
                                    <td class="fw-medium text-center">
                                        {{ ucwords($row->name) }}
                                    </td>
                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        {{ ucwords($row->generic_name) }}
                                    </td>
                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        <a href="javascript:void(0)"
                                            class="btn btn-sm btn-outline-primary me-1 view-product"
                                            data-id="{{ $row->id }}" title="View">
                                            <i class="fa fa-eye"></i>
                                        </a>


                                    </td>
                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        @foreach ($companies as $company)
                                            @if ($company->id == $row->company_id)
                                                {{ ucwords($company->name) }}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        @foreach ($soltcompositions as $solt)
                                            @if ($solt->id == $row->salt_composition_id)
                                                {{ ucwords($solt->name) }}
                                            @endif
                                        @endforeach
                                    </td>

                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        @foreach ($product_categories as $category)
                                            @if ($category->id == $row->category_id)
                                                {{ ucwords($category->name) }}
                                            @endif
                                        @endforeach
                                    </td>

                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        @foreach ($sub_categories as $subcategory)
                                            @if ($subcategory->id == $row->sub_category_id)
                                                {{ ucwords($subcategory->name) }}
                                            @endif
                                        @endforeach
                                    </td>

                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        @foreach ($powers as $power)
                                            @if ($power->id == $row->power_id)
                                                {{ ucwords($power->name) }}
                                            @endif
                                        @endforeach
                                    </td>

                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        @foreach ($units as $unit)
                                            @if ($unit->id == $row->unit_id)
                                                {{ ucwords($unit->name) }}
                                            @endif
                                        @endforeach
                                    </td>

                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        {{ ucwords($row->hsn_code) }}
                                    </td>
                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        {{ ucwords($row->gst_percentage) }}
                                    </td>
                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        {{ ucwords($row->side_effects) }}
                                    </td>

                                    <td class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        {{ $row->description ?? 'N/A' }}
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('products.edit', $row->id) }}"
                                            class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $row->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-outline-danger deleteBtn">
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

    <div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-eye me-2"></i>Product Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="productModalBody">
                    <!-- AJAX CONTENT LOAD HERE -->
                </div>
            </div>
        </div>
    </div>

     <!-- DELETE MODAL -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Delete Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <p class="fs-5">
                        Are you sure you want to delete this product?
                    </p>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="button" class="btn btn-danger" id="confirmDelete">
                        Yes, Delete
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- DELETE MODEL SCRIPT --}}
    <script>
        let currentForm = null;

        // Delete button click
        document.querySelectorAll('.deleteBtn').forEach(btn => {
            btn.addEventListener('click', function() {
                currentForm = this.closest('form');
                let modal = new bootstrap.Modal(
                    document.getElementById('deleteModal')
                );
                modal.show();
            });
        });

        // Confirm delete
        document.getElementById('confirmDelete').addEventListener('click', function() {
            if (currentForm) {
                currentForm.submit();
            }
        });
    </script>

    <script>
        $(document).on('click', '.view-product', function() {
            let productId = $(this).data('id');

            $('#productModalBody').html('<div class="text-center p-4">Loading...</div>');
            $('#editProductModal').modal('show');

            $.ajax({
                url: "{{ route('products.view', ':id') }}".replace(':id', productId),
                type: "GET",
                success: function(response) {
                    $('#productModalBody').html(response);
                },
                error: function() {
                    $('#productModalBody').html(
                        '<p class="text-danger text-center">Failed to load data</p>'
                    );
                }
            });
        });
    </script>
    <!-- Add Product Modal -->
    {{-- <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Product</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                @if (isset($edit))
                    <form action="{{ route('products.update', $edit->id) }}" method="POST" id="addProductForm"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                    @else
                        <form action="{{ route('products.store') }}" method="POST" id="addProductForm"
                            enctype="multipart/form-data">
                            @csrf
                @endif
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Product Name</label>
                            <input type="text" class="form-control" name="name" required
                                value="@isset($edit){{ $edit->name }}@endisset"
                                placeholder="Enter product name">
                            <div class="form-text">Enter the product's full name</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Generic Name</label>
                            <input type="text" class="form-control" name="generic_name" required
                                value="@isset($edit){{ $edit->generic_name }}@endisset"
                                placeholder="Enter generic name">
                            <div class="form-text">Chemical or generic name</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Brand Name</label>
                            <select class="form-select form-control" name="company_id" id="category_id">
                                <option value="">Select Brand</option>
                                @foreach ($companies as $company)
                                    <option
                                        value="{{ $company->id }}"@isset($edit) {{ $company->id == $edit->company_id ? 'selected' : '' }}@endisset>
                                        {{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Salt Composition</label>
                            <select class="form-select form-control" name="salt_composition_id" id="salt_composition_id">
                                <option value="">Select Salt Composition</option>
                                @foreach ($soltcompositions as $solt)
                                    <option value="{{ $solt->id }}"
                                        @isset($edit) {{ $solt->id == $edit->salt_composition_id ? 'selected' : '' }} @endisset>
                                        {{ $solt->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select form-control " name="category_id" id="category_id">
                                <option value="">Select Category</option>
                                @foreach ($product_categories as $category)
                                    <option value="{{ $category->id }}"
                                        @isset($edit) {{ $category->id == $edit->category_id ? 'selected' : '' }} @endisset>
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Sub Category</label>
                            <select class="form-select form-control" name="sub_category_id" id="sub_category_id">
                                <option value="">Select Sub Category</option>
                                @foreach ($sub_categories as $subcategory)
                                    <option
                                        value="{{ $subcategory->id }}"@isset($edit) {{ $subcategory->id == $edit->sub_category_id ? 'selected' : '' }}@endisset>
                                        {{ $subcategory->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Power</label>
                            <select class="form-select form-control " name="power_id" id="power_id">
                                <option value="">Select Power</option>
                                @foreach ($powers as $power)
                                    <option value="{{ $power->id }}"
                                        @isset($edit) {{ $power->id == $edit->power_id ? 'selected' : '' }} @endisset>
                                        {{ $power->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Unit</label>
                            <select class="form-select form-control" name="unit_id" id="unit_id">
                                <option value="">Select Unit</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}"
                                        @isset($edit) {{ $unit->id == $edit->unit_id ? 'selected' : '' }} @endisset>
                                        {{ $unit->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">HSN Code</label>
                            <input type="text" class="form-control" name="hsn_code"
                                value="@isset($edit){{ $edit->hsn_code }}@endisset"
                                placeholder="Enter HSN Code" maxlength="10">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label required">GST %</label>
                            <input type="number" class="form-control" name="gst_percentage"
                                value="@isset($edit){{ $edit->gst_percentage }}@else 0 @endisset"
                                step="0.01" min="0" max="100" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Prescription Required</label>
                            <select class="form-select" name="is_prescription_required">
                                <option value="0"
                                    @isset($edit) {{ $edit->is_prescription_required == 0 ? 'selected' : '' }} @endisset>
                                    No
                                </option>
                                <option value="1"
                                    @isset($edit) {{ $edit->is_prescription_required == 1 ? 'selected' : '' }} @endisset>
                                    Yes
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="2" placeholder="Enter description">
                            @isset($edit)
                    {{ $edit->description }}
                    @endisset
                                                </textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Side Effects</label>
                        <textarea class="form-control" name="side_effects" rows="2" placeholder="Enter side effects">
                        @isset($edit)
            {{ $edit->side_effects }}
            @endisset
                                    </textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Storage Instructions</label>
                        <textarea class="form-control" name="storage_instructions" rows="2" placeholder="Enter storage instructions">
                            @isset($edit)
            {{ $edit->storage_instructions }}
            @endisset
                    </textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Product Images</label>
                        <input type="file" class="form-control" name="images[]" multiple accept="image/*">

                        @isset($edit)
                            @if ($edit->images)
                                <small class="text-muted d-block mt-1">
                                    Uploading new images will replace existing ones
                                </small>
                            @endif
                        @endisset
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save Product
                    </button>
                    <div class="col-md-3 ">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-2"></i>
                            @isset($edit)
                                Update
                            @else
                                Save
                            @endisset
                        </button>
                        @isset($edit)
                            <a href="{{ route('products.index') }}" class="btn btn-danger">
                                Cancel
                            </a>
                        @else
                            <button type="reset" class="btn btn-danger">
                                Reset
                            </button>
                        @endisset
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div> --}}

    <style>
        .product-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .product-image:hover {
            transform: scale(1.1);
        }

        .product-image-placeholder {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
        }

        .required:after {
            content: " *";
            color: #dc3545;
        }

        .form-switch .form-check-input {
            width: 3em;
            height: 1.5em;
            cursor: pointer;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
            transform: translateX(2px);
            transition: all 0.2s;
        }

        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
        }

        .card {
            border: none;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
            border-radius: 10px;
        }

        .card-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 10px 10px 0 0 !important;
        }

        .btn-group-sm>.btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            border-radius: 0.25rem;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            border: none;
            color: #495057;
            margin: 0 2px;
            border-radius: 5px;
        }

        .pagination .page-item.active .page-link {
            background-color: #4e73df;
            border-color: #4e73df;
        }

        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
    </style>

    <style>
        <style>.modal-body .form-control,
        .modal-body .form-select {
            padding: 6px 10px;
            font-size: 14px;
        }

        .form-label {
            font-size: 13px;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .form-label.required::after {
            content: " *";
            color: red;
            font-weight: bold;
        }

        .modal-header {
            position: sticky;
            top: 0;
            z-index: 10;
        }

        #imagePreview img {
            height: 80px;
            object-fit: cover;
        }
    </style>
    </style>
     <!-- Custom Styles  EDIT highlight-->
    <style>
        .edit-highlight {
            background-color: #c2e4124d !important;
            /* border-left: 5px solid #1125d8;
                    transition: all 0.3s ease; */
        }
    </style>
    <!-- Custom Styles  description truncate-->
    <style>
        .truncate {
            max-width: 220px;
            /* जितनी चौड़ाई चाहिए */
            white-space: nowrap;
            /* नई लाइन में न जाए */
            overflow: hidden;
            text-overflow: ellipsis;
            /* ... दिखाए */
        }
    </style>

    <!-- Toast Container -->
    <div id="toastContainer" class="toast-container"></div>
@endsection
