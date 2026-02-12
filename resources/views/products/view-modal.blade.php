<label class="fw-bold">Product Images</label>

<div class="d-flex flex-wrap gap-2 mt-2" id="productImages">
    @forelse($product->images as $img)
        <div class="position-relative image-box" id="image-{{ $img->id }}">
            <img src="{{ asset('public/uploads/products/' . $img->images) }}"
                class="img-thumbnail" width="120">

            <button type="button"
                class="btn btn-danger btn-sm position-absolute top-0 end-0"
                onclick="deleteImage({{ $img->id }})">
                ×
            </button>
        </div>
    @empty
        <p class="text-muted">No images found</p>
    @endforelse
</div>

<script>
function deleteImage(imageId) {
    if (!confirm('Delete this image?')) return;

    $.ajax({
        url: "{{ route('product.image.delete') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: imageId
        },
        success: function (res) {
            if (res.success) {
                $('#image-' + imageId).fadeOut(300, function () {
                    $(this).remove();
                });
            }
        },
        error: function () {
            alert('Image delete failed');
        }
    });
}
</script>
