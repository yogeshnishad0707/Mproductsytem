@extends('layouts.app')

@section('title', 'Product Management')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Product Management</h1>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-2"><i class="fas fa-arrow-left me-2"></i>Back</a>
        </div>

        <!-- company Form -->
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-2 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            @isset($edit)
                                <i class="fas fa-plus-square me-2"></i>Edit Product
                            @else
                                <i class="fas fa-plus-square me-2"></i>Add New Product
                            @endisset
                        </h6>

                    </div>
                    <div class="card-body">
                        {{-- @include('components.alert') --}}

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
                        <x-alert></x-alert>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label required">Product Name</label>
                                <input type="text" class="form-control" name="name" required
                                    value="@isset($edit){{ $edit->name }}@endisset"
                                    placeholder="Enter product name">
                                {{-- <div class="form-text">Enter the product's full name</div> --}}
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Generic Name</label>
                                <input type="text" class="form-control" name="generic_name" required
                                    value="@isset($edit){{ $edit->generic_name }}@endisset"
                                    placeholder="Enter generic name">
                                {{-- <div class="form-text">Chemical or generic name</div> --}}
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Brand Name</label>
                                <select class="form-select form-control" name="company_id" id="company_id">
                                    <option value="">Select Brand</option>
                                    @foreach ($companies as $company)
                                        <option
                                            value="{{ $company->id }}"@isset($edit) {{ $company->id == $edit->company_id ? 'selected' : '' }}@endisset>
                                            {{ $company->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Salt Composition</label>
                                <select class="form-select form-control" name="salt_composition_id"
                                    id="salt_composition_id">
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
                            <div class="col-md-3 mb-3">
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

                            <div class="col-md-3 mb-3">
                                <label class="form-label required">Sub Category</label>
                                <select class="form-select form-control" name="sub_category_id" id="sub_category_id">
                                    <option value="">Select Sub Category</option>
                                    
                                    {{-- @foreach ($sub_categories as $subcategory)
                                        <option
                                            value="{{ $subcategory->id }}"@isset($edit) {{ $subcategory->id == $edit->sub_category_id ? 'selected' : '' }}@endisset>
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach --}}
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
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

                            <div class="col-md-3 mb-3">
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
                            <div class="col-md-3 mb-3">
                                <label class="form-label">HSN Code</label>
                                <input type="text" class="form-control" name="hsn_code"
                                    value="@isset($edit){{ $edit->hsn_code }}@endisset"
                                    placeholder="Enter HSN Code" maxlength="10">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label required">GST %</label>
                                <input type="number" class="form-control" name="gst_percentage"
                                    value="@isset($edit){{ $edit->gst_percentage }}@else 0 @endisset"
                                    step="0.01" min="0" max="100" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Prescription Required</label>
                                <select class="form-select form-control" name="is_prescription_required">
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
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Side Effects</label>
                                <textarea class="form-control auto-textarea" name="side_effects" rows="1" placeholder="Enter side effects">
@isset($edit)
{{ trim($edit->side_effects) }}
@endisset
</textarea>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control auto-textarea" name="description" rows="2" placeholder="Enter description">
@isset($edit)
{{ trim($edit->description) }}
@endisset
</textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Storage Instructions</label>
                                <textarea class="form-control auto-textarea" name="storage_instructions" rows="2"
                                    placeholder="Enter storage instructions">
@isset($edit)
{{ trim($edit->storage_instructions) }}
@endisset
</textarea>
                            </div>

                        </div>
                        <div class="row">
                            {{-- multiple image upload --}}
                            {{-- <div class="col-md-6 mb-3">
                                <label class="form-label">Product Images</label>
                                <input type="file" class="form-control" name="images[]" multiple accept="image/*">

                                @isset($edit)
                                    @if ($edit->images->count())
                                        <div class="mt-2 d-flex flex-wrap gap-2">
                                            @foreach ($edit->images as $img)
                                                <div class="position-relative">
                                                    <img src="{{ asset('public/uploads/products/' . $img->images) }}"
                                                        width="120" class="img-thumbnail">


                                                    <button type="button"
                                                        class="btn btn-danger btn-sm position-absolute top-0 end-0"
                                                        onclick="deleteImage({{ $img->id }})">
                                                        ×
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @endisset
                            </div> --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Product Images</label>
                                <input type="file" class="form-control" name="images[]" id="imageInput" multiple
                                    accept="image/*" onchange="previewImages(this)">

                                <div id="previewContainer" class="mt-3 d-flex flex-wrap gap-2"></div>

                                {{-- Existing Images (Edit Mode) --}}
                                @isset($edit)
                                    @if ($edit->images->count())
                                        <hr>
                                        <label class="form-label">Existing Images</label>

                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach ($edit->images as $img)
                                                <div class="img-box position-relative" style="cursor:pointer">
                                                    <img src="{{ asset('public/uploads/products/' . $img->images) }}"
                                                        class="img-thumbnail"
                                                        style="height:120px;width:120px;object-fit:cover;"
                                                        onclick="openImageModal(this.src)">
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @endisset
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-6 text-center mt">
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
                                    <button type="reset" class="btn btn-danger"
                                        onclick="setTimeout(resetImagePreview, 10)">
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
    </div>

    {{-- <script>
        $('#category_id').on('change', function () {
            let categoryId = $(this).val();

            $('#sub_category_id').html('<option value="">Loading...</option>');

            if (categoryId) {
                $.ajax({
                    url: "{{ route('getSubcategory') }}",
                    type: "GET",
                    dataType: "json",
                    data: {
                        category_id: categoryId
                    },
                    success: function (data) {
                        $('#sub_category_id').html('<option value="">Select Sub Category</option>');

                        $.each(data, function (key, value) {
                            $('#sub_category_id').append(
                                '<option value="' + value.id + '">' + value.name + '</option>'
                            );
                        });
                    },
                    error: function () {
                        alert('Something went wrong');
                    }
                });
            } else {
                $('#sub_category_id').html('<option value="">Select Sub Category</option>');
            }
        });

    </script> --}}
    <script>
        function loadSubCategories(categoryId, selectedSubCategory = null) {
            if (!categoryId) {
                $('#sub_category_id').html('<option value="">Select Sub Category</option>');
                return;
            }

            $('#sub_category_id').html('<option value="">Loading...</option>');

            $.ajax({
                url: "{{ route('getSubcategory') }}",
                type: "GET",
                dataType: "json",
                data: { category_id: categoryId },
                success: function (data) {
                    let options = '<option value="">Select Sub Category</option>';

                    $.each(data, function (key, value) {
                        let selected = (selectedSubCategory == value.id) ? 'selected' : '';
                        options += `<option value="${value.id}" ${selected}>${value.name}</option>`;
                    });

                    $('#sub_category_id').html(options);
                },
                error: function () {
                    alert('Something went wrong');
                }
            });
        }

        // change event
        $('#category_id').on('change', function () {
            loadSubCategories($(this).val(), null);
        });

        // 🔥 EDIT TIME AUTO LOAD
        @if(isset($edit))
            $(document).ready(function () {
                loadSubCategories(
                    "{{ $edit->category_id }}",
                    "{{ $edit->sub_category_id }}"
                );
            });
        @endif
    </script>

    <!-- Image Carousel Modal -->
    <div class="modal fade" id="imageCarouselModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered  ">
            <div class="modal-content border-0 shadow-lg rounded-4">

                <!-- Header -->
                <div class="modal-header border-0 px-4 bg-primary">
                    <h5 class="modal-title fw-semibold text-dark">Image Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <!-- Body -->
                <div class="modal-body p-0">

                    <div id="imageCarousel" class="carousel slide" data-bs-ride="false">
                        <div class="carousel-inner" id="carouselInner"></div>

                        <!-- Controls -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#imageCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>

                        <button class="carousel-control-next" type="button" data-bs-target="#imageCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>

                </div>

            </div>
        </div>
    </div>
    {{-- modal open script --}}
    <script>
        function openImageModal(src) {
            document.getElementById('modalImage').src = src;
            const modal = new bootstrap.Modal(document.getElementById('imageViewModal'));
            modal.show();
        }
    </script>
    {{-- carousel modal script --}}
    <script>
        function openCarouselModal(activeIndex) {
            const carouselInner = document.getElementById('carouselInner');
            carouselInner.innerHTML = '';

            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'carousel-item ' + (index === activeIndex ? 'active' : '');

                    div.innerHTML = `
                    <img src="${e.target.result}" class="d-block w-100 rounded"
                        style="max-height:370px;object-fit:contain">
                `;

                    carouselInner.appendChild(div);
                };

                reader.readAsDataURL(file);
            });

            const modal = new bootstrap.Modal(document.getElementById('imageCarouselModal'));
            modal.show();
        }
    </script>

    {{-- preview image script --}}
    <script>
        let selectedFiles = [];

        function previewImages(input) {
            const preview = document.getElementById('previewContainer');
            preview.innerHTML = '';
            selectedFiles = Array.from(input.files);

            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'position-relative';

                    div.innerHTML = `
                    <img src="${e.target.result}"
                        class="img-thumbnail"
                        style="height:120px;width:120px;object-fit:cover;cursor:pointer"
                        onclick="openCarouselModal(${index})">

                    <button type="button"
                        class="btn btn-danger btn-sm"
                        style="position:absolute;top:5px;right:5px"
                        onclick="removePreviewImage(${index})">
                        ✕
                    </button>
                `;
                    preview.appendChild(div);
                };

                reader.readAsDataURL(file);
            });
        }

        function removePreviewImage(index) {
            selectedFiles.splice(index, 1);

            const dt = new DataTransfer();
            selectedFiles.forEach(file => dt.items.add(file));

            document.getElementById('imageInput').files = dt.files;
            previewImages(document.getElementById('imageInput'));
        }
    </script>
    {{-- reset preview script --}}
    <script>
        function resetImagePreview() {
            // Preview div clear
            document.getElementById('previewContainer').innerHTML = '';

            // File input clear
            const input = document.getElementById('imageInput');
            input.value = '';

            // JS selected files clear
            selectedFiles = [];

            // Carousel bhi clear (safe)
            const carousel = document.getElementById('carouselInner');
            if (carousel) {
                carousel.innerHTML = '';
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
    {{-- relode ajax script --}}
    <script>
        function loadCategories() {
            $.ajax({
                url: "{{ route('company.index') }}",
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
    {{-- preview image style --}}
    <style>
        .img-box {
            width: 120px;
            height: 120px;
            cursor: pointer;
            overflow: hidden;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .3s ease;
        }

        .img-box:hover img {
            transform: scale(1.08);
        }
    </style>
    <style>
        /* Modal */
        #imageCarouselModal .modal-content {
            background: #f1e6e6;
            color: #fff;
        }

        /* Carousel Image */
        #imageCarouselModal .carousel-item img {
            width: 40%;
            max-height: 400px;
            object-fit: contain;
            background: #f1e6e6;
            padding: 10px;
        }

        /* Controls */
        #imageCarouselModal .carousel-control-prev-icon,
        #imageCarouselModal .carousel-control-next-icon {
            filter: invert(1);
            width: 40px;
            height: 40px;
        }

        /* Mobile */
        @media (max-width: 576px) {
            #imageCarouselModal .carousel-item img {
                max-height: 60vh;
            }

            #imageCarouselModal .modal-title {
                font-size: 16px;
            }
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
    {{-- custom styles for category image --}}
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
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> --}}

@endsection
