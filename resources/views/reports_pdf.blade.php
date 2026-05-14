<!DOCTYPE html>
<html>
<head>

    <title>Medicine Reports PDF</title>

    <style>

        body {
            font-family: DejaVu Sans, sans-serif;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

    </style>

</head>

<body>

    <h2>Medicine Reports</h2>

    <table>

        <thead>

            <tr>
                <th>Medicine Name</th>
                <th>Generic Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Expiration Date</th>
                <th>Price</th>
                <th>Status</th>
            </tr>

        </thead>

        <tbody>

        @foreach($medicines as $medicine)

            <tr>

                <td>{{ $medicine->medicine_name }}</td>

                <td>{{ $medicine->generic_name }}</td>

                <td>{{ $medicine->category }}</td>

                <td>{{ $medicine->quantity }}</td>

                <td>{{ $medicine->expiration_date }}</td>

                <td>{{ number_format($medicine->price, 2) }}</td>

                <td>{{ $medicine->status }}</td>

            </tr>

        @endforeach

        </tbody>

    </table>

</body>
</html>