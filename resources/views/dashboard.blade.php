<!DOCTYPE html>
<html>
<head>

    <title>Medicine Inventory System Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold">
            Medicine Inventory System
        </h1>

        <p class="text-muted">
            Dashboard Menu
        </p>

    </div>

    <div class="row justify-content-center">

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0">

                <div class="card-body text-center p-5">

                    <h3 class="mb-3">
                        Medicine Management
                    </h3>

                    <p class="text-muted">
                        Manage all medicine products.
                    </p>

                    <a href="{{ route('medicines.index') }}"
                       class="btn btn-primary w-100">
                        Open Medicines
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0">

                <div class="card-body text-center p-5">

                    <h3 class="mb-3">
                        Medicine Reports
                    </h3>

                    <p class="text-muted">
                        View and export reports.
                    </p>

                    <a href="{{ route('reports.index') }}"
                       class="btn btn-success w-100">
                        Open Reports
                    </a>

                </div>

            </div>

        </div>

    </div>

    <div class="text-center mt-4">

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

</body>
</html>