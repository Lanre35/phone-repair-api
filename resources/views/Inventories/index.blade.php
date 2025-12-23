@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
       @include('layouts.nav')

        <!-- Main Content -->
        <div class="col-md-9">
            @if(session('error'))
                <div class="alert alert-danger m-3">
                    {{ session('error') }}
                </div>
              @endif
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary"><i class="bi bi-box-seam me-2"></i>Inventory</h2>
                    {{-- <form action="">
                        <input type="text" class="form form-control" name="search" placeholder="Search Inventory">
                    </form> --}}
                <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addPartModal">
                    <i class="bi bi-plus-circle"></i> Add Inventory
                </button>
            </div>

            <!-- Inventory Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                <i class="bi bi-box-seam fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Total Parts</h6>
                                <span class="fs-5 fw-semibold">{{ $inventories->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                <i class="bi bi-stack fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">In Stock</h6>
                                <span class="fs-5 fw-semibold">
                                    {{ $inventories->sum('stock_quantity') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                <i class="bi bi-exclamation-triangle fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Low Stock</h6>
                                <span class="fs-5 fw-semibold">
                                    {{ $inventories->where('stock_quantity', '<', 5)->count() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Inventory Modal -->
            <div class="modal fade" id="addPartModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content rounded-4 border-0">
                        <div class="modal-header bg-primary text-white rounded-top-4">
                            <h4 class="modal-title fw-bold"><i class="bi bi-box me-2"></i>Add Inventory Part</h4>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form id="addPartForm" action="{{ route('inventories.store') }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="partName" class="form-label">Part Name</label>
                                        <input type="text" class="form-control" id="partName" name="part_name" required>
                                        @error('part_name')
                                            <span class="text text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="partSKU" class="form-label">SKU</label>
                                        <select class="form-select" id="partCategory" name="skuId" required>
                                            <option value="">Select Category</option>
                                            @forelse ($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->abbreviation }}</option>
                                            @empty
                                                <p>No data found</p>
                                            @endforelse
                                        </select>
                                        @error('skuId')
                                            <span class="text text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="partCategory" class="form-label">Category</label>
                                        <select class="form-select" id="partCategory" name="categoryId" required>
                                            <option value="">Select Category</option>
                                            @forelse ($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->product }}</option>
                                            @empty
                                                <p>No data found</p>
                                            @endforelse
                                        </select>
                                        @error('categoryId')
                                            <span class="text text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="partStock" class="form-label">Stock Quantity</label>
                                        <input type="number" class="form-control" id="partStock" name="stock_quantity" required>
                                         @error('stock_quantity')
                                            <span class="text text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="partCost" class="form-label">Cost Price</label>
                                        <input type="number" class="form-control" id="partCost" step="0.01" name="cost_price" required>
                                         @error('cost_price')
                                            <span class="text text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="partPrice" class="form-label">Selling Price</label>
                                        <input type="number" class="form-control" id="partPrice" step="0.01" name="selling_price" required>
                                         @error('selling_price')
                                            <span class="text text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="deviceModel" class="form-label">Device Model</label>
                                        <select class="form-select" id="deviceModel" name="device_model_id">
                                            <option value="">Select Device Model</option>

                                            @forelse ($models as $model)
                                                <option value="{{ $model->id }}">{{ $model->model }}</option>
                                            @empty
                                                <p>No data found</p>
                                            @endforelse
                                        </select>
                                        @error('device_model_id')
                                            <span class="text text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light rounded-bottom-4 px-4 py-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" form="addPartForm">Add Part</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inventory Table Card -->
            <div class="card shadow rounded-4 border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="inventoryTable">
                            <thead class="table-light">
                                <tr>
                                    <th><i class="bi bi-box"></i> Part Name</th>
                                    <th><i class="bi bi-phone"></i> Model</th>
                                    <th><i class="bi bi-upc-scan"></i> SKU</th>
                                    <th><i class="bi bi-tags"></i> Category</th>
                                    <th><i class="bi bi-stack"></i> Stock</th>
                                    <th><i class="bi bi-currency-dollar"></i> Cost</th>
                                    <th><i class="bi bi-cash-stack"></i> Selling Price</th>
                                    <th><i class="bi bi-gear"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($inventories as $inventory)
                                <tr>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold"><i class="text-primary me-1"></i>{{ $inventory->part_name }}</span>
                                        </td>
                                        <td>
                                            <span class="fw-semibold"><i class="text-primary me-1"></i>{{ $inventory->model->model }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $inventory->product->abbreviation }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark">{{ $inventory->product->product ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $inventory->stock_quantity > 10 ? 'bg-success' : ($inventory->stock_quantity > 0 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                                {{ $inventory->stock_quantity }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-success">&#8358;{{ number_format($inventory->cost_price, 2) }}</span>
                                        </td>
                                        <td>
                                            <span class="text-primary">&#8358;{{ number_format($inventory->selling_price, 2) }}</span>
                                        </td>
                                        <td>
                                            @can('edit',$inventory)
                                            <a href="{{ route('inventories.edit', $inventory->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <form action="{{ route('inventories.destroy', $inventory->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this item?');"><i class="bi bi-trash"></i></button>
                                            </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No inventory parts found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
