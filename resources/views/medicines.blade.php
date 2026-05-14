<!DOCTYPE html>
<html>
<head>

    <title>Medicine Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">
                Medicine Management
            </h2>

        </div>

        <div>

            <a href="{{ route('reports.index') }}"
            class="btn btn-success">
                Reports
            </a>

            <button class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#addModal">
                Add Medicine
            </button>

            <form action="{{ route('logout') }}"
                method="POST"
                class="d-inline"
                onsubmit="return confirm('Are you sure you want to logout?');">

                @csrf

                <button type="submit"
                        class="btn btn-danger">
                    Logout
                </button>

            </form>

        </div>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <div class="card shadow border-0">

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>Medicine Name</th>
                        <th>Generic Name</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Expiration Date</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th width="180">Actions</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($medicines as $medicine)

                    <tr>

                        <td>{{ $medicine->med_name }}</td>

                        <td>{{ $medicine->generic_name }}</td>

                        <td>{{ $medicine->category }}</td>

                        <td>{{ $medicine->quantity }} </td>

                        <td>{{ $medicine->expiration_date }}</td>

                        <td> {{ number_format($medicine->price, 2) }} </td>

                        <td>{{ $medicine->status }} </td>

                        <td>

                            <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $medicine->id }}">
                                Edit
                            </button>

                            <form action="{{ route('medicines.destroy', $medicine->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this medicine?')">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                    <!-- EDIT -->
                    <div class="modal fade"
                         id="editModal{{ $medicine->id }}"
                         tabindex="-1">

                        <div class="modal-dialog">

                            <div class="modal-content">

                                <div class="modal-header">

                                    <h5>Edit Medicine</h5>

                                    <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <form action="{{ route('medicines.update', $medicine->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PUT')

                                    <div class="modal-body">

                                        <div class="mb-3">

                                            <label>Medicine Name</label>

                                            <input type="text"
                                                   name="med_name"
                                                   class="form-control"
                                                   value="{{ $medicine->med_name }}"
                                                   required>

                                        </div>

                                        <div class="mb-3">

                                            <label>Generic Name</label>

                                            <input type="text"
                                                   name="generic_name"
                                                   class="form-control"
                                                   value="{{ $medicine->generic_name }}"
                                                   required>

                                        </div>

                                        <div class="mb-3">

                                            <label>Category</label>
                                                   class="form-control"
                                                   value="{{ $medicine->category }}"
                                                   required>

                                        </div>

                                        <div class="mb-3">

                                            <label>Quantity</label>

                                            <input type="number"
                                                   name="quantity"
                                                   class="form-control"
                                                   value="{{ $medicine->quantity }}"
                                                   required>

                                        </div>

                                        <div class="mb-3">

                                            <label>Expiration Date</label>

                                            <div class="date">

                                                <input type="date"
                                                       name="expiration_date"
                                                       class="form-control"
                                                       value="{{ $medicine->expiration_date }}"
                                                       required>
                                            </div>

                                        </div>

                                        <div class="mb-3">

                                            <label>Price</label>

                                            <div class="input-group">

                                                <input type="number"
                                                       name="price"
                                                       step="0.01"
                                                       class="form-control"
                                                       value="{{ $medicine->price }}"
                                                       required>

                                                <span class="input-group-text">₱</span>

                                            </div>

                                        </div>

                                        <div class="mb-3">

                                            <label>Status</label>

                                            <textarea name="status"
                                                      class="form-control">{{ $medicine->status }}</textarea>

                                        </div>

                                        <div class="mb-3">

                                            <label>Availability</label>

                                            <select name="status" class="form-control">

                                                <option value="Expired"
                                                    {{ $medicine->availability == 'Expired' ? 'selected' : '' }}>
                                                    Expired
                                                </option>

                                                <option value="Not Expired"
                                                    {{ $medicine->availability == 'Not Expired' ? 'selected' : '' }}>
                                                    Not Expired
                                                </option>

                                                <option value="Near Expiration"
                                                    {{ $medicine->availability == 'Near Expiration' ? 'selected' : '' }}>
                                                    Near Expiration
                                                </option>

                                            </select>

                                        </div>

                                    </div>

                                    <div class="modal-footer">

                                        <button class="btn btn-success">
                                            Update Medicine
                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <tr>

                        <td colspan="7"
                            class="text-center text-muted">
                            No fruits found.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- ADD -->
<div class="modal fade"
     id="addModal"
     tabindex="-1">

    <div class="modal-dialog">
        
        <div class="modal-content">

            <div class="modal-header">

                <h5>Add Medicine</h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <form action="{{ route('medicines.store') }}"
                  method="POST">

                @csrf

                <div class="modal-body">

                    <div class="mb-3">

                        <label>Medicine Name</label>

                        <input type="text"
                               name="medicine_name"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>Generic Name</label>

                        <input type="text"
                               name="generic_name"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>Category</label>

                        <input type="text"
                               name="category"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>Quantity</label>

                        <div class="input-group">

                            <input type="number"
                                   step="0.01"
                                   name="quantity"
                                   class="form-control"
                                   required>
                        </div>

                    </div>

                    <div class="mb-3">

                        <label>Stock Quantity</label>

                        <div class="input-group">

                            <input type="number"
                                   name="stock_quantity"
                                   class="form-control"
                                   required>

                            <span class="input-group-text">KG</span>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label>Description</label>

                        <textarea name="description"
                                  class="form-control"></textarea>

                    </div>

                    <div class="mb-3">

                        <label>Availability</label>

                        <select name="availability"
                                class="form-control">

                            <option value="" disabled selected>
                                Select Availability
                            </option>

                            <option value="Available">
                                Available
                            </option>

                            <option value="Out of Stock">
                                Out of Stock
                            </option>

                        </select>

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-primary">
                        Add Fruit
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>