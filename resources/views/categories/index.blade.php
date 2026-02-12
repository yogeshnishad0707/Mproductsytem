@extends('layouts.app')

@section('title', 'Category Management')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Product Category</h1>
        </div>

        <!-- Category Form -->
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-2 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            @isset($edit)
                                <i class="fas fa-tags me-2"></i>Edit Prodcut Category
                            @else
                                <i class="fas fa-tags me-2"></i>Add Prodcut Category
                            @endisset
                        </h6>
                    </div>
                    <div class="card-body">
                        {{-- Excel Upload --}}
                        <div class="card mb-4">
                            <div class="card-body row">
                                <form action="{{ route('category.import') }}" method="POST" enctype="multipart/form-data"
                                    class="d-flex align-items-center gap-2">
                                    @csrf
                                    <div class="col-12 col-lg-4 col-md-4"> <input type="file" name="excel_file"
                                            class="form-control form-control-sm" accept=".xlsx,.xls,.csv" required></div>
                                    <div class="col-12 col-lg-4 col-md-4">
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-file-excel me-1"></i> Upload Excel
                                        </button>
                                        <a href="{{ route('category.template') }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download me-1"></i> Download Template
                                        </a>
                                    </div>


                                </form>
                            </div>
                        </div>

                        {{-- @include('components.alert') --}}

                        @if (isset($edit))
                            <form action="{{ route('category.update', $edit->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                            @else
                                <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                        @endif
                        <x-alert></x-alert>
                        <div class="row">
                            <!-- Category Name -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Category Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name"
                                    value="@isset($edit){{ $edit->name }}@endisset"
                                    placeholder="Enter category name" required>
                            </div>

                            <!-- Category Code -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Category Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="code"
                                    value="@isset($edit){{ $edit->code }}@endisset"
                                    placeholder="Enter category code">
                                {{-- @error('code')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror --}}
                            </div>

                            <!-- Parent Category -->
                            {{-- <div class="col-md-3 mb-3">
                                <label class="form-label">Parent Category</label>
                                <select class="form-select" name="parent_id">
                                    <option value="">-- No Parent --</option>
                                    @foreach ($categories as $category)
                                        @if (!isset($edit) || $edit->id != $category->id)
                                            <option value="{{ $category->id }}"
                                                @if (isset($edit) && $edit->parent_id == $category->id) selected @endif>
                                                {{ $category->name }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div> --}}

                            <!-- Sort Order -->
                            {{-- <div class="col-md-3 mb-3">
                                <label class="form-label">Sort Order</label>
                                <input type="number" class="form-control" name="sort_order"
                                    value="@isset($edit){{ $edit->sort_order }}@else{{ 0 }}@endisset"
                                    min="0">
                            </div> --}}
                            <!-- Status -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select form-control" name="is_active" required>
                                    <option value="1" @if (isset($edit) && $edit->is_active) selected @endif>
                                        Active
                                    </option>
                                    <option value="0" @if (isset($edit) && !$edit->is_active) selected @endif>
                                        Inactive
                                    </option>
                                </select>
                            </div>
                            <!-- Category Image -->
                            {{-- <div class="col-md-3 mb-3">
                                <label class="form-label">Category Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                @isset($edit)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/product/category/' . $edit->image) }}" alt="Category Img"
                                            width="20%">
                                    </div>
                                @endisset
                            </div> --}}

                        </div>
                        <div class="row">
                            <!-- Category Image -->
                            <div class="col-md-4 ">
                                <label class="form-label">Category Image</label>

                                <input type="file" class="form-control" name="image" id="imageInput" accept="image/*"
                                    onchange="previewImage(this)">

                                <!-- Image Preview Wrapper -->
                                <div class="mt-2 position-relative preview-wrapper">
                                    <img id="imagePreview"
                                        src="@isset($edit) {{ asset('public/product/category/' . $edit->image) }} @endisset"
                                        data-old="@isset($edit) {{ asset('public/product/category/' . $edit->image) }} @endisset"
                                        alt="Image Preview" class="preview-img rounded border">

                                    <!-- Remove Icon -->
                                    @if (!isset($edit))
                                        <span class="remove-icon" onclick="removeImage()">×</span>
                                    @endif
                                </div>
                            </div>
                            <!-- Description -->
                            <div class="col-md-5 mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control auto-textarea" rows="1" placeholder="Description...">
@isset($edit)
{{ trim($edit->description) }}
@endisset
</textarea>

                            </div>
                            <!-- Buttons -->
                            <div class="col-md-3 mt">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-2"></i>
                                    @isset($edit)
                                        Update
                                    @else
                                        Save
                                    @endisset
                                </button>
                                @isset($edit)
                                    <a href="{{ route('category.index') }}" class="btn btn-danger">
                                        Cancel
                                    </a>
                                @else
                                    <button type="reset" class="btn btn-danger" onclick="setTimeout(resetImagePreview, 10)">
                                        Reset
                                    </button>
                                @endisset
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category List -->
        <div class="card shadow">
            <div class="card-header py-2 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list me-2"></i>Category List</h6>
                <div class="d-flex">
                    {{-- <input type="text" class="form-control form-control-sm me-2" id="categorySearch"
                        placeholder="Search categories..."> --}}
                    <button class="btn btn-sm btn-outline-primary" onclick="loadCategories()">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatables" class="table table-striped table-hover  text-nowrap">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th width="5%">#</th>
                                <th>Category Name</th>
                                <th>Code</th>
                                <th>Image</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th width="15%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $row)
                                <tr>

                                    <td
                                        class="text-center {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        {{ $loop->iteration }}</td>
                                    <td
                                        class="fw-medium text-center {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        {{ ucwords($row->name) }}
                                    </td>
                                    <td
                                        class="fw-medium text-center {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        {{ ucwords($row->code ?? 'N/A') }}
                                    </td>
                                    <td
                                        class="text-center {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        @if (!empty($row->image))
                                            <img src="{{ asset('public/product/category/' . $row->image) }}"
                                                alt="Category Img" width="60%">
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td
                                        class="fw-medium text-center truncate {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        {{ ucwords($row->description ?? 'N/A') }}
                                    </td>

                                    <td
                                        class="text-center {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        @if ($row->is_active == '1')
                                            <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 fs-6">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 fs-6">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td
                                        class="text-center {{ isset($edit) && $edit->id == $row->id ? 'edit-highlight' : '' }}">
                                        <a href="{{ route('category.edit', $row->id) }}"
                                            class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <form action="{{ route('category.destroy', $row->id) }}" method="POST"
                                            class="d-inline deleteForm">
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
                        Are you sure you want to delete this category?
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
    {{-- AJAX LOAD CATEGORIES --}}
    <script>
        function loadCategories() {
            $.ajax({
                url: "{{ route('category.index') }}",
                type: "GET",
                success: function() {
                    location.reload();
                },
                error: function() {
                    alert('Failed to reload categories');
                }
            });
        }
    </script>
    {{-- IMAGE PREVIEW SCRIPT --}}
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = "block";
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        // 🗑️ Remove icon click
        function removeImage() {
            const input = document.getElementById('imageInput');
            const preview = document.getElementById('imagePreview');

            input.value = "";
            preview.src = "";
            preview.style.display = "none";
        }

        // 🔄 Reset → old image back
        function resetImagePreview() {
            const input = document.getElementById('imageInput');
            const preview = document.getElementById('imagePreview');
            const oldImage = preview.getAttribute('data-old');

            input.value = "";

            if (oldImage) {
                preview.src = oldImage;
                preview.style.display = "block";
            } else {
                preview.src = "";
                preview.style.display = "none";
            }
        }
    </script>
    {{-- AUTO TEXTAREA GROW --}}
    <script>
        function autoGrow(textarea) {
            // cursor की current position save करें
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;

            // height reset + auto adjust
            textarea.style.height = "auto";
            textarea.style.height = textarea.scrollHeight + "px";

            // cursor की position वापस set करें
            textarea.setSelectionRange(start, end);
        }

        // page load पर (edit mode के लिए)
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".auto-textarea").forEach(textarea => {
                autoGrow(textarea);

                textarea.addEventListener("input", function() {
                    autoGrow(this);
                });
            });
        });
    </script>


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
    <!-- Custom Styles  auto textarea -->
    <style>
        .auto-textarea {
            overflow: hidden;
            /* scrollbar हटाने के लिए */
            resize: none;
            /* manual resize बंद */
            transition: height 0.15s ease;
            /* smooth grow */
        }
    </style>

    <!-- Custom Styles  category image -->
    <style>
        .category-image {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 5px;
        }

        .category-image-placeholder {
            width: 40px;
            height: 40px;
            background-color: #e9ecef;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }

        /* button */
        .mt {
            margin-top: 28px;
        }

        @media (max-width: 576px) {
            .mt {
                margin-top: 12px;
                /* mobile me kam margin */
                text-align: center;
                /* chahe to left bhi kar sakte ho */
            }
        }
    </style>
    <!-- Custom Styles  image preview -->
    <style>
        .preview-wrapper {
            display: inline-block;
        }

        .preview-img {
            max-width: 120px;
            width: 100%;
            height: auto;
            display: none;
        }

        /* show preview if old image exists */
        .preview-img[src]:not([src=""]) {
            display: block;
        }

        /* Remove Icon */
        .remove-icon {
            position: absolute;
            top: -8px;
            right: -8px;
            background: red;
            color: white;
            font-weight: bold;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            line-height: 22px;
            text-align: center;
            cursor: pointer;
            display: none;
        }

        /* show icon only when image visible */
        .preview-wrapper:hover .remove-icon {
            display: block;
        }

        /* 📱 Mobile Fix */
        @media (max-width: 576px) {
            .preview-img {
                max-width: 100px;
            }
        }
    </style>

@endsection
