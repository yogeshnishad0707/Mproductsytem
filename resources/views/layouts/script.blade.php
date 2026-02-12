
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>

    <!-- jQuery Scrollbar -->
    <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

    <!-- Chart JS -->
    <script src="{{ asset('assets/js/plugin/chart.js/chart.min.js') }}"></script>

    <!-- jQuery Sparkline -->
    <script src="{{ asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>

    <!-- Chart Circle -->
    <script src="{{ asset('assets/js/plugin/chart-circle/circles.min.js') }}"></script>

  



    <!-- jQuery Vector Maps -->
    <script src="{{ asset('assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jsvectormap/world.js') }}"></script>


    <!-- Kaiadmin JS -->
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="{{ asset('assets/js/setting-demo.js') }}"></script>


    
    <script>
        $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#177dff",
            fillColor: "rgba(23, 125, 255, 0.14)",
        });

        $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#f3545d",
            fillColor: "rgba(243, 84, 93, .14)",
        });

        $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#ffa534",
            fillColor: "rgba(255, 165, 52, .14)",
        });
    </script>

    {{-- ========datatable======= --}}
    <script>
        $(document).ready(function() {
            $("#datatables").DataTable({});
        });
    </script>
    {{-- ========search======= --}}
{{-- <script src="{{ asset('assets/js/plugin/select2/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select2-me').select2();

        });
    </script> --}}
  

    
    
    <script>
        $(document).ready(function () {
                $('.select2').select2({
                    placeholder: "Select Category",
                    allowClear: true,
                    width: '100%'
                });
            });
    </script>


    <script>
        // View product images in modal
        function viewProductImages(productId) {
            $.ajax({
                url: `/products/${productId}/images`,
                method: 'GET',
                success: function(response) {
                    let html = '<div class="row">';
                    response.images.forEach(image => {
                        html += `
                    <div class="col-md-3 mb-3">
                        <img src="${image.url}" class="img-fluid rounded" alt="Product Image">
                    </div>
                `;
                    });
                    html += '</div>';

                    $('#quickViewContent').html(html);
                    $('#quickViewModal .modal-title').text('Product Images');
                    new bootstrap.Modal(document.getElementById('quickViewModal')).show();
                }
            });
        }

        // Duplicate product
        function duplicateProduct(productId) {
            if (confirm('Create a copy of this product?')) {
                $.ajax({
                    url: `/products/${productId}/duplicate`,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    beforeSend: function() {
                        showToast('Creating duplicate...', 'info');
                    },
                    success: function(response) {
                        showToast('Product duplicated successfully', 'success');
                        loadProducts();
                    },
                    error: function(xhr) {
                        showToast('Error duplicating product', 'error');
                    }
                });
            }
        }

        // View activity log
        function viewActivityLog(productId) {
            $.ajax({
                url: `/products/${productId}/activity-log`,
                method: 'GET',
                success: function(response) {
                    let html = '<div class="timeline">';
                    response.logs.forEach(log => {
                        html += `
                    <div class="timeline-item">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h6 class="mb-0">${log.action}</h6>
                            <small class="text-muted">${log.created_at}</small>
                            <p class="mt-1 mb-0">${log.description || ''}</p>
                        </div>
                    </div>
                `;
                    });
                    html += '</div>';

                    $('#quickViewContent').html(html);
                    $('#quickViewModal .modal-title').text('Activity Log');
                    new bootstrap.Modal(document.getElementById('quickViewModal')).show();
                }
            });
        }

        // Quick actions
        $('#editFromViewBtn').click(function() {
            const productId = $(this).data('product-id');
            $('#quickViewModal').modal('hide');
            setTimeout(() => editProduct(productId), 300);
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#category_id').on('change', function() {
                let categoryId = $(this).val();
                let subCategorySelect = $('#sub_category_id');

                subCategorySelect.html('<option value="">Loading...</option>');

                if (categoryId) {
                    $.ajax({
                        url: '/get-sub-categories/' + categoryId,
                        type: 'GET',
                        success: function(data) {
                            subCategorySelect.html(
                                '<option value="">Select Sub Category</option>');

                            if (data.length > 0) {
                                $.each(data, function(key, subCategory) {
                                    subCategorySelect.append(
                                        `<option value="${subCategory.id}">${subCategory.name}</option>`
                                    );
                                });
                            } else {
                                subCategorySelect.html(
                                    '<option value="">No Sub Category Found</option>');
                            }
                        }
                    });
                } else {
                    subCategorySelect.html('<option value="">Select Sub Category</option>');
                }
            });
        });
    </script>


<script>
document.addEventListener("DOMContentLoaded", function () {

    const toggleBtn = document.querySelector(".toggle-sidebar");
    const sidenavBtn = document.querySelector(".sidenav-toggler");
    const body = document.body;

    if (toggleBtn) {
        toggleBtn.addEventListener("click", function () {
            body.classList.toggle("sidebar-collapsed");
        });
    }

    if (sidenavBtn) {
        sidenavBtn.addEventListener("click", function () {
            body.classList.toggle("sidebar-collapsed");
        });
    }

});
</script>

