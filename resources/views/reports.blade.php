<!DOCTYPE html>
<html>
<head>

    <title>Medicine Reports</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                Medicine Reports
            </h2>

        </div>

        <div>

            <a href="{{ route('medicines.index') }}"
               class="btn btn-primary">
                Medicines
            </a>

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

    <div class="card shadow border-0">

        <div class="card-body">

            <!-- FILTERS -->
            <form method="GET"
                  action="{{ route('reports.index') }}"
                  class="row mb-4">

                <div class="col-md-4">

                    <label>Filter by Category</label>

                    <input type="text"
                           name="category"
                           value="{{ request('category') }}"
                           class="form-control"
                           placeholder="Example: Antibiotic">

                </div>

                <div class="col-md-4">

                    <label>Filter by Status</label>

                    <select name="status"
                            class="form-control">

                        <option value="">All</option>

                        <option value="Expired"
                            {{ request('status') == 'Expired' ? 'selected' : '' }}>
                            Expired
                        </option>

                        <option value="Not Expired"
                            {{ request('status') == 'Not Expired' ? 'selected' : '' }}>
                            Not Expired
                        </option>

                        <option value="Near Expired"
                            {{ request('status') == 'Near Expired' ? 'selected' : '' }}>
                            Near Expired
                        </option>

                    </select>

                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <a href="{{ route('reports.pdf', request()->query()) }}"
                    class="btn btn-danger w-100">
                        Export PDF
                    </a>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <a href="{{ route('medicines.export') }}"
                    class="btn btn-success w-100">
                        Export Excel (CSV)
                    </a>
                </div>
                
                <div class="col-md-2 d-flex align-items-end mt-3">

                    <button class="btn btn-secondary w-50">
                        Filter
                    </button>

                </div>

            </form>

            <!-- TABLE -->
            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>Medicine Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Expiration Date</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($medicines as $medicine)

                    <tr>

                        <td>{{ $medicine->medicine_name }}</td>

                        <td>{{ $medicine->category }}</td>

                        <td>₱ {{ number_format($medicine->price, 2) }}</td>

                        <td>{{ $medicine->quantity }} pcs</td>

                        <td>{{ $medicine->expiration_date }}</td>

                        <td>{{ $medicine->status }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center text-muted">
                            No reports found.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>