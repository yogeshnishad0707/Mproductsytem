@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Shopping Cart</h1>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Continue Shopping
            </a>
        </div>

        <div class="row">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Cart Items ({{ $cartCount }})
                        </h6>
                    </div>
                    <div class="card-body">
                        @if ($cartItems->isEmpty())
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                                <h5>Your cart is empty</h5>
                                <p class="text-muted">Add some products to your cart</p>
                                <a href="{{ route('products.index') }}" class="btn btn-primary">
                                    <i class="fas fa-store me-2"></i>Browse Products
                                </a>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="cartItemsTable">
                                        <!-- Cart items will be loaded here -->
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button class="btn btn-outline-danger" onclick="clearCart()">
                                    <i class="fas fa-trash me-2"></i>Clear Cart
                                </button>
                                <div>
                                    <button class="btn btn-outline-primary me-2" onclick="validateCart()">
                                        <i class="fas fa-check me-2"></i>Validate Cart
                                    </button>
                                    <a href="{{ route('orders.create') }}" class="btn btn-primary">
                                        <i class="fas fa-shopping-bag me-2"></i>Proceed to Checkout
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Order Summary</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span id="subtotal">₹0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>GST:</span>
                                <span id="gst">₹0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span id="shipping">₹0.00</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong id="total">₹0.00</strong>
                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <div class="mb-4">
                            <h6 class="mb-3">Shipping Address</h6>
                            <div id="addressList">
                                <!-- Addresses will be loaded here -->
                            </div>
                            <button class="btn btn-sm btn-outline-primary mt-2" data-bs-toggle="modal"
                                data-bs-target="#addressModal">
                                <i class="fas fa-plus me-2"></i>Add New Address
                            </button>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-4">
                            <h6 class="mb-3">Payment Method</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="credit"
                                    value="credit" checked>
                                <label class="form-check-label" for="credit">
                                    Credit ({{ auth()->user()->buyer->credit_days ?? 30 }} days)
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod"
                                    value="cash_on_delivery">
                                <label class="form-check-label" for="cod">
                                    Cash on Delivery
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="online"
                                    value="online">
                                <label class="form-check-label" for="online">
                                    Online Payment
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="bank"
                                    value="bank_transfer">
                                <label class="form-check-label" for="bank">
                                    Bank Transfer
                                </label>
                            </div>
                        </div>

                        <!-- Delivery Instructions -->
                        <div class="mb-4">
                            <label class="form-label">Delivery Instructions</label>
                            <textarea class="form-control" id="deliveryInstructions" rows="3"
                                placeholder="Any special delivery instructions..."></textarea>
                        </div>

                        <button class="btn btn-primary btn-lg w-100" onclick="placeOrder()">
                            <i class="fas fa-lock me-2"></i>Place Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Address Modal -->
    <div class="modal fade" id="addressModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addressForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Address Label</label>
                            <input type="text" class="form-control" name="address_label"
                                placeholder="e.g., Home, Office, Hospital">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address Line 1 *</label>
                            <input type="text" class="form-control" name="address_line1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address Line 2</label>
                            <input type="text" class="form-control" name="address_line2">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City *</label>
                                <input type="text" class="form-control" name="city" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">State *</label>
                                <select class="form-select" name="state" required>
                                    <option value="">Select State</option>
                                    <!-- States will be loaded via JavaScript -->
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pincode *</label>
                                <input type="text" class="form-control" name="pincode" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contact Person</label>
                                <input type="text" class="form-control" name="contact_person">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="tel" class="form-control" name="contact_phone">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="is_default_shipping" value="1">
                            <label class="form-check-label">Set as default shipping address</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            loadCartItems();
            loadAddresses();
            loadStates();

            // Address form submission
            $('#addressForm').submit(function(e) {
                e.preventDefault();
                saveAddress();
            });
        });

        function loadCartItems() {
            $.ajax({
                url: '{{ route('cart.get') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const items = response.data.items;
                        const summary = response.data.summary;

                        let html = '';

                        items.forEach(item => {
                            html += `
                            <tr>
                                <td>
                                    <div class="d-flex">
                                        ${item.product_image ? 
                                            `<img src="${item.product_image}" class="cart-product-image me-3" alt="${item.product_name}">` : 
                                            `<div class="cart-product-image-placeholder me-3">
                                                    <i class="fas fa-pills"></i>
                                                </div>`
                                        }
                                        <div>
                                            <h6 class="mb-0">${item.product_name}</h6>
                                            <small class="text-muted">${item.brand_name || ''}</small>
                                            <div class="mt-1">
                                                <small class="text-muted">Batch: ${item.batch_number}</small>
                                                <br>
                                                <small class="text-muted">Expiry: ${item.expiry_date}</small>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>₹${item.unit_price}</div>
                                    <small class="text-muted">GST: ${item.gst_percentage}%</small>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm" style="width: 120px;">
                                        <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                                        <input type="number" class="form-control text-center" value="${item.quantity}" min="1" max="${item.max_quantity || 100}" id="qty-${item.id}" onchange="updateQuantity(${item.id}, this.value)">
                                        <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                                    </div>
                                    <small class="text-muted">Available: ${item.available_stock}</small>
                                </td>
                                <td>
                                    <strong>₹${item.total_price}</strong>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${item.id})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        });

                        $('#cartItemsTable').html(html);

                        // Update summary
                        $('#subtotal').text('₹' + (summary.subtotal || '0.00'));
                        $('#gst').text('₹' + (summary.gst || '0.00'));
                        $('#shipping').text('₹' + (summary.shipping || '0.00'));
                        $('#total').text('₹' + (summary.total || '0.00'));
                    }
                }
            });
        }

        function loadAddresses() {
            $.ajax({
                url: '{{ route('buyer.addresses') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const addresses = response.data;
                        let html = '';

                        addresses.forEach(address => {
                            html += `
                            <div class="card mb-2 ${address.is_default_shipping ? 'border-primary' : ''}">
                                <div class="card-body p-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="selected_address" 
                                               value="${address.id}" id="address-${address.id}" 
                                               ${address.is_default_shipping ? 'checked' : ''}>
                                        <label class="form-check-label" for="address-${address.id}">
                                            <strong>${address.address_label || 'Address'}</strong>
                                            <br>
                                            <small class="text-muted">
                                                ${address.address_line1}, 
                                                ${address.address_line2 ? address.address_line2 + ', ' : ''}
                                                ${address.city}, ${address.state} - ${address.pincode}
                                                <br>
                                                ${address.contact_person ? 'Contact: ' + address.contact_person + ', ' : ''}
                                                ${address.contact_phone || ''}
                                            </small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        `;
                        });

                        if (html === '') {
                            html = '<p class="text-muted">No addresses found. Please add an address.</p>';
                        }

                        $('#addressList').html(html);
                    }
                }
            });
        }

        function loadStates() {
            $.ajax({
                url: '{{ route('states.list') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const states = response.data;
                        let options = '<option value="">Select State</option>';

                        states.forEach(state => {
                            options += `<option value="${state.name}">${state.name}</option>`;
                        });

                        $('#addressModal select[name="state"]').html(options);
                    }
                }
            });
        }

        function updateQuantity(itemId, newQuantity) {
            if (newQuantity < 1) {
                newQuantity = 1;
            }

            $.ajax({
                url: `/cart/${itemId}`,
                method: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    quantity: newQuantity
                },
                success: function(response) {
                    if (response.success) {
                        loadCartItems();
                        updateCartCount();
                    } else {
                        toastr.error(response.message || 'Error updating quantity');
                    }
                }
            });
        }

        function removeFromCart(itemId) {
            if (confirm('Are you sure you want to remove this item from cart?')) {
                $.ajax({
                    url: `/cart/${itemId}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Item removed from cart');
                            loadCartItems();
                            updateCartCount();
                        }
                    }
                });
            }
        }

        function clearCart() {
            if (confirm('Are you sure you want to clear your entire cart?')) {
                $.ajax({
                    url: '{{ route('cart.clear') }}',
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Cart cleared successfully');
                            loadCartItems();
                            updateCartCount();
                        }
                    }
                });
            }
        }

        function validateCart() {
            $.ajax({
                url: '{{ route('cart.validate') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success('Cart validated successfully');

                        if (response.data.warnings && response.data.warnings.length > 0) {
                            response.data.warnings.forEach(warning => {
                                toastr.warning(warning);
                            });
                        }

                        if (response.data.out_of_stock && response.data.out_of_stock.length > 0) {
                            toastr.error('Some items are out of stock. Please update your cart.');
                        }
                    }
                }
            });
        }

        function saveAddress() {
            $.ajax({
                url: '{{ route('buyer.addresses.store') }}',
                method: 'POST',
                data: $('#addressForm').serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#addressModal').modal('hide');
                        toastr.success('Address added successfully');
                        loadAddresses();
                        $('#addressForm')[0].reset();
                    } else {
                        toastr.error(response.message || 'Error saving address');
                    }
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        toastr.error(errors[field][0]);
                    }
                }
            });
        }

        function placeOrder() {
            const selectedAddress = $('input[name="selected_address"]:checked').val();
            const paymentMethod = $('input[name="payment_method"]:checked').val();
            const instructions = $('#deliveryInstructions').val();

            if (!selectedAddress) {
                toastr.error('Please select a shipping address');
                return;
            }

            $.ajax({
                url: '{{ route('orders.create-from-cart') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    shipping_address_id: selectedAddress,
                    payment_method: paymentMethod,
                    delivery_instructions: instructions
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success('Order placed successfully!');
                        window.location.href = `/orders/${response.data.order_id}`;
                    } else {
                        toastr.error(response.message || 'Error placing order');
                    }
                }
            });
        }

        function updateCartCount() {
            // This function updates the cart count in the navbar
            $.ajax({
                url: '{{ route('cart.count') }}',
                method: 'GET',
                success: function(response) {
                    $('#cart-count').text(response.count || 0);
                }
            });
        }
    </script>

    <style>
        .cart-product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }

        .cart-product-image-placeholder {
            width: 60px;
            height: 60px;
            background-color: #e9ecef;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }

        .input-group-sm .form-control {
            height: 30px;
        }
    </style>
@endsection
