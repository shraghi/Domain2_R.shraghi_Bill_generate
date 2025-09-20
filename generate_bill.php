<?php
// Sample data for demonstration
$buyer = [
    'name' => 'John Doe',
    'address' => '123 Main Street, City',
    'contact' => '9876543210',
    'email' => 'johndoe@example.com'
];

$products = [
    ['name' => 'Laptop', 'quantity' => 1, 'unit_price' => 45000],
    ['name' => 'Mouse', 'quantity' => 2, 'unit_price' => 500],
    ['name' => 'Keyboard', 'quantity' => 1, 'unit_price' => 1200],
];

// Transaction details
$transaction = [
    'id' => 'TXN12345',
    'date' => date('d-m-Y'),
    'payment_method' => 'Card'
];

// Calculate total per item and subtotal
$subtotal = 0;
foreach ($products as $index => $item) {
    $total_price = $item['quantity'] * $item['unit_price'];
    $products[$index]['total_price'] = $total_price;
    $subtotal += $total_price;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generate Bill</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f9f9f9;
        }
        .bill-container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
        }
        h2, h3 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .buttons {
            margin-top: 20px;
            text-align: center;
        }
        .buttons button {
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
        }
        .header, .footer {
            text-align: center;
        }
        .footer {
            margin-top: 20px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
<div class="bill-container">
    <!-- Header -->
    <div class="header">
        <h2>My Store</h2>
        <p>123 Business Street, City | Phone: 9876543210 | Email: info@mystore.com</p>
    </div>

    <!-- Buyer Details -->
    <h3>Buyer Details</h3>
    <p><strong>Name:</strong> <?= $buyer['name'] ?><br>
       <strong>Address:</strong> <?= $buyer['address'] ?><br>
       <strong>Contact:</strong> <?= $buyer['contact'] ?><br>
       <strong>Email:</strong> <?= $buyer['email'] ?></p>

    <!-- Product Table -->
    <h3>Purchased Items</h3>
    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Unit Price (₹)</th>
                <th>Total Price (₹)</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $item): ?>
            <tr>
                <td><?= $item['name'] ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['unit_price'], 2) ?></td>
                <td><?= number_format($item['total_price'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Totals -->
    <h3 class="text-right">Subtotal: ₹<?= number_format($subtotal, 2) ?></h3>
    <h3 class="text-right">Total Amount Due: ₹<?= number_format($subtotal, 2) ?></h3>

    <!-- Transaction Details -->
    <div class="footer">
        <p><strong>Transaction ID:</strong> <?= $transaction['id'] ?> | 
           <strong>Date:</strong> <?= $transaction['date'] ?> | 
           <strong>Payment Method:</strong> <?= $transaction['payment_method'] ?></p>
    </div>

    <!-- Buttons -->
    <div class="buttons">
        <button onclick="window.print()">Print Bill</button>
        <button onclick="downloadPDF()">Download PDF</button>
    </div>
</div>

<script>
function downloadPDF() {
    alert("For PDF export, you can use browser's print to PDF option or integrate jsPDF library.");
}
</script>
</body>
</html>
