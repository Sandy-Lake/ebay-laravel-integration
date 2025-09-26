{{-- resources/views/ebay/dashboard.blade.php --}}

@extends('layouts.app')

@section('title', 'eBay Integration Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1 class="h3 mb-4">eBay Integration Dashboard</h1>
        </div>
    </div>

    {{-- Authentication Status Card --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h5 class="mb-0">Authentication Status</h5>
                    <span class="badge badge-{{ $tokenStatus ? 'success' : 'danger' }} ms-auto">
                        {{ $tokenStatus ? 'Connected' : 'Disconnected' }}
                    </span>
                </div>
                <div class="card-body">
                    @if($tokenStatus)
                        <p class="mb-2">
                            <strong>Access Token Expires:</strong><br>
                            {{ $tokenStatus['access_token_expires_at'] }}
                        </p>
                        <p class="mb-2">
                            <strong>Refresh Token Expires:</strong><br>
                            {{ $tokenStatus['refresh_token_expires_at'] }}
                        </p>
                        <button class="btn btn-outline-primary btn-sm" onclick="refreshToken()">
                            Refresh Token
                        </button>
                    @else
                        <p>Not authenticated with eBay</p>
                        <a href="{{ route('ebay.auth.redirect') }}" class="btn btn-primary">
                            Connect to eBay
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        {{-- Quick Stats --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Stats</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <h4 class="text-primary" id="inventory-count">-</h4>
                            <small class="text-muted">Inventory Items</small>
                        </div>
                        <div class="col-4">
                            <h4 class="text-success" id="active-offers">-</h4>
                            <small class="text-muted">Active Offers</small>
                        </div>
                        <div class="col-4">
                            <h4 class="text-info" id="total-quantity">-</h4>
                            <small class="text-muted">Total Quantity</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createInventoryModal">
                    <i class="fas fa-plus"></i> Create Inventory
                </button>
                <button type="button" class="btn btn-primary" onclick="loadInventory()">
                    <i class="fas fa-sync"></i> Refresh Inventory
                </button>
                <button type="button" class="btn btn-info" onclick="exportInventory()">
                    <i class="fas fa-download"></i> Export CSV
                </button>
                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#bulkUpdateModal">
                    <i class="fas fa-edit"></i> Bulk Update Prices
                </button>
            </div>
        </div>
    </div>

    {{-- Inventory Table --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Inventory Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="inventoryTable">
                            <thead>
                                <tr>
                                    <th>SKU</th>
                                    <th>Title</th>
                                    <th>Condition</th>
                                    <th>Quantity</th>
                                    <th>Offers</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="inventoryTableBody">
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="spinner-border" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Create Inventory Modal --}}
<div class="modal fade" id="createInventoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="createInventoryForm">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Inventory Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">SKU *</label>
                                <input type="text" class="form-control" name="sku" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Title *</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Condition *</label>
                                <select class="form-control" name="condition" required>
                                    <option value="NEW">New</option>
                                    <option value="USED_EXCELLENT">Used - Excellent</option>
                                    <option value="USED_GOOD">Used - Good</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Brand *</label>
                                <input type="text" class="form-control" name="brand" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Model *</label>
                                <input type="text" class="form-control" name="model" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Quantity *</label>
                                <input type="number" class="form-control" name="quantity" min="1" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea class="form-control" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image URLs (one per line)</label>
                        <textarea class="form-control" name="images" rows="3" placeholder="https://example.com/image1.jpg"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Create Inventory</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Bulk Update Modal --}}
<div class="modal fade" id="bulkUpdateModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bulk Update Prices</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Upload CSV or paste data</label>
                    <textarea class="form-control" id="bulkUpdateData" rows="10" 
                        placeholder="SKU,Price,Quantity,OfferID&#10;ITEM-001,29.99,10,offer123&#10;ITEM-002,39.99,5,offer456"></textarea>
                </div>
                <small class="text-muted">Format: SKU,Price,Quantity,OfferID (one per line)</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" onclick="processBulkUpdate()">Update Prices</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Page load
$(document).ready(function() {
    loadInventory();
    loadStats();
});

// Load inventory data
function loadInventory() {
    $.get('/api/ebay/inventory', function(data) {
        if (data.status === 'Success') {
            updateInventoryTable(data.data.inventoryItems || []);
        } else {
            showAlert('Error loading inventory: ' + data.message, 'danger');
        }
    }).fail(function() {
        showAlert('Failed to load inventory data', 'danger');
    });
}

// Update inventory table
function updateInventoryTable(items) {
    const tbody = $('#inventoryTableBody');
    tbody.empty();
    
    if (items.length === 0) {
        tbody.append('<tr><td colspan="6" class="text-center">No inventory items found</td></tr>');
        return;
    }
    
    items.forEach(item => {
        const row = `
            <tr>
                <td><strong>${item.sku}</strong></td>
                <td>${item.product?.title || 'N/A'}</td>
                <td><span class="badge badge-info">${item.condition || 'N/A'}</span></td>
                <td>${item.availability?.shipToLocationAvailability?.quantity || 0}</td>
                <td><button class="btn btn-sm btn-outline-primary" onclick="viewOffers('${item.sku}')">View</button></td>
                <td>
                    <button class="btn btn-sm btn-success" onclick="createOffer('${item.sku}')">Create Offer</button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteInventory('${item.sku}')">Delete</button>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}

// Load statistics
function loadStats() {
    $.get('/api/ebay/inventory', function(data) {
        if (data.status === 'Success') {
            const items = data.data.inventoryItems || [];
            $('#inventory-count').text(items.length);
            
            let totalQuantity = items.reduce((sum, item) => 
                sum + (item.availability?.shipToLocationAvailability?.quantity || 0), 0);
            $('#total-quantity').text(totalQuantity);
        }
    });
}

// Create inventory form submission
$('#createInventoryForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    // Process images
    if (data.images) {
        data.images = data.images.split('\n').filter(url => url.trim().length > 0);
    }
    
    $.post('/api/ebay/inventory', data, function(response) {
        if (response.status === 'Success') {
            showAlert('Inventory item created successfully!', 'success');
            $('#createInventoryModal').modal('hide');
            $('#createInventoryForm')[0].reset();
            loadInventory();
            loadStats();
        } else {
            showAlert('Error creating inventory: ' + response.message, 'danger');
        }
    }).fail(function() {
        showAlert('Failed to create inventory item', 'danger');
    });
});

// Utility functions
function showAlert(message, type) {
    const alert = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('.container-fluid').prepend(alert);
}

function refreshToken() {
    $.post('/api/ebay/auth/refresh', function(data) {
        if (data.success) {
            showAlert('Token refreshed successfully!', 'success');
            location.reload();
        } else {
            showAlert('Failed to refresh token: ' + data.error, 'danger');
        }
    });
}

function exportInventory() {
    window.location.href = '/api/ebay/inventory/export';
}

function createOffer(sku) {
    // Implement create offer functionality
    showAlert('Create offer functionality - implement based on your needs', 'info');
}

function viewOffers(sku) {
    // Implement view offers functionality
    showAlert('View offers functionality - implement based on your needs', 'info');
}

function deleteInventory(sku) {
    if (confirm(`Are you sure you want to delete inventory item ${sku}?`)) {
        // Implement delete functionality
        showAlert('Delete functionality - implement based on your needs', 'warning');
    }
}

function processBulkUpdate() {
    const data = $('#bulkUpdateData').val();
    // Process bulk update data
    showAlert('Bulk update functionality - implement based on your needs', 'info');
}
</script>
@endpush
