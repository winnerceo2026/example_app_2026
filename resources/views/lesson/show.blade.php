{{-- resources/views/products/show.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Show</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:0;
            padding:30px;
        }

        .card{
            max-width:700px;
            margin:auto;
            background:#fff;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }

        h1{
            color:#333;
            margin-bottom:20px;
        }

        .info{
            margin-bottom:15px;
        }

        .label{
            font-weight:bold;
            color:#555;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table th{
            background:#007bff;
            color:white;
            padding:10px;
        }

        table td{
            padding:10px;
            border:1px solid #ddd;
        }

        table tr:nth-child(even){
            background:#f9f9f9;
        }

        .status{
            padding:4px 10px;
            border-radius:5px;
            color:white;
            font-size:14px;
        }

        .available{
            background:green;
        }
    </style>
</head>
<body>

<div class="card">

    <h1>Product Details</h1>

    {{-- Dummy Product Data --}}
    <div class="info">
        <span class="label">Product Name:</span>
        iPhone 15 Pro
    </div>

    <div class="info">
        <span class="label">Category:</span>
        Mobile Phone
    </div>

    <div class="info">
        <span class="label">Price:</span>
        $1200
    </div>

    <div class="info">
        <span class="label">Description:</span>
        Latest Apple smartphone with powerful performance.
    </div>

    <div class="info">
        <span class="label">Status:</span>
        <span class="status available">Available</span>
    </div>

    <h2>Stock Information</h2>

    <table>
        <thead>
            <tr>
                <th>Warehouse</th>
                <th>Stock</th>
                <th>Location</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Main Warehouse</td>
                <td>120</td>
                <td>Mandalay</td>
            </tr>

            <tr>
                <td>Backup Warehouse</td>
                <td>80</td>
                <td>Yangon</td>
            </tr>
        </tbody>
    </table>

</div>

</body>
</html>