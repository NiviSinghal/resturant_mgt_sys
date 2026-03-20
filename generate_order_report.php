<?php
session_start();
if (!isset($_SESSION['adminloggedin'])) {
    header("Location: ../login.php");
    exit();
}

include 'db_connection.php';

// Get filter parameters
$statusFilter = isset($_GET['statusFilter']) ? $_GET['statusFilter'] : '';
$dateFilter = isset($_GET['dateFilter']) ? $_GET['dateFilter'] : '';
$searchOrderId = isset($_GET['searchOrderId']) ? $_GET['searchOrderId'] : '';

// Build query with same logic as admin_orders.php
$query = "SELECT order_id, order_date, firstName, lastName, phone, grand_total, order_status, pmode, cancel_reason FROM orders";
$conditions = [];

if (!empty($statusFilter)) {
    $conditions[] = "order_status = '" . $conn->real_escape_string($statusFilter) . "'";
}

if (!empty($searchOrderId)) {
    $conditions[] = "order_id LIKE '%" . $conn->real_escape_string($searchOrderId) . "%'";
}

if (!empty($dateFilter)) {
    $conditions[] = "DATE(order_date) = '" . $conn->real_escape_string($dateFilter) . "'";
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(' AND ', $conditions);
}

$query .= " ORDER BY order_id DESC";
$result = $conn->query($query);

// Calculate summary statistics
$totalOrders = 0;
$totalRevenue = 0;
$statusCounts = ['Pending' => 0, 'Processing' => 0, 'On the way' => 0, 'Completed' => 0, 'Cancelled' => 0];

if ($result && $result->num_rows > 0) {
    $orders = $result->fetch_all(MYSQLI_ASSOC);
    $totalOrders = count($orders);
    
    foreach ($orders as $order) {
        $totalRevenue += $order['grand_total'];
        if (isset($statusCounts[$order['order_status']])) {
            $statusCounts[$order['order_status']]++;
        }
    }
    
    // Reset result pointer
    $result->data_seek(0);
}

$reportDate = date('d-m-Y H:i:s');
$filterText = '';
if (!empty($statusFilter)) $filterText .= "Status: $statusFilter ";
if (!empty($dateFilter)) $filterText .= "Date: $dateFilter ";
if (!empty($searchOrderId)) $filterText .= "Order ID: $searchOrderId ";
if (empty($filterText)) $filterText = "All Orders";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Report - EAT 'N' REPEAT</title>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: white;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #fb4a36;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #fb4a36;
            margin: 0;
            font-size: 2.5em;
        }
        
        .header h2 {
            color: #666;
            margin: 5px 0;
            font-weight: normal;
        }
        
        .report-info {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .report-info h3 {
            margin-top: 0;
            color: #fb4a36;
        }
        
        .summary-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: #fef0e8;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            border: 1px solid #fdd9c9;
        }
        
        .stat-card h4 {
            margin: 0 0 10px 0;
            color: #fb4a36;
        }
        
        .stat-card .number {
            font-size: 1.5em;
            font-weight: bold;
            color: #333;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 12px;
        }
        
        table th {
            background-color: #fb4a36;
            color: white;
            font-weight: bold;
        }
        
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .status-pending { color: #fb4a36; font-weight: bold; }
        .status-processing { color: #FFBF00; font-weight: bold; }
        .status-completed { color: green; font-weight: bold; }
        .status-cancelled { color: red; font-weight: bold; }
        .status-ontheway { color: blue; font-weight: bold; }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
        }
        
        .print-btn, .back-btn {
            background-color: #fb4a36;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 20px;
            margin-right: 10px;
            text-decoration: none;
            display: inline-block;
        }
        
        .print-btn:hover, .back-btn:hover {
            background-color: #e63946;
            color: white;
            text-decoration: none;
        }
        
        .back-btn {
            background-color: #6c757d;
        }
        
        .back-btn:hover {
            background-color: #5a6268;
        }
        
        .button-group {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="button-group no-print">
        <a href="admin_orders.php" class="back-btn">← Back to Orders</a>
        <button class="print-btn" onclick="window.print()">📄 Print/Download PDF</button>
    </div>
    
    <div class="header">
        <h1>EAT 'N' REPEAT</h1>
        <h2>Order Report</h2>
    </div>
    
    <div class="report-info">
        <h3>Report Details</h3>
        <p><strong>Generated:</strong> <?php echo $reportDate; ?></p>
        <p><strong>Filters Applied:</strong> <?php echo $filterText; ?></p>
        <p><strong>Total Records:</strong> <?php echo $totalOrders; ?></p>
    </div>
    
    <div class="summary-stats">
        <div class="stat-card">
            <h4>Total Orders</h4>
            <div class="number"><?php echo $totalOrders; ?></div>
        </div>
        <div class="stat-card">
            <h4>Total Revenue</h4>
            <div class="number">Rs <?php echo number_format($totalRevenue, 2); ?></div>
        </div>
        <div class="stat-card">
            <h4>Pending Orders</h4>
            <div class="number"><?php echo $statusCounts['Pending']; ?></div>
        </div>
        <div class="stat-card">
            <h4>Completed Orders</h4>
            <div class="number"><?php echo $statusCounts['Completed']; ?></div>
        </div>
        <div class="stat-card">
            <h4>Cancelled Orders</h4>
            <div class="number"><?php echo $statusCounts['Cancelled']; ?></div>
        </div>
    </div>
    
    <h3>Order Details</h3>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Contact</th>
                <th>Total</th>
                <th>Order Date</th>
                <th>Status</th>
                <th>Payment Mode</th>
                <th>Cancel Reason</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $statusClass = '';
                    switch ($row['order_status']) {
                        case 'Pending':
                            $statusClass = 'status-pending';
                            break;
                        case 'Processing':
                            $statusClass = 'status-processing';
                            break;
                        case 'Completed':
                            $statusClass = 'status-completed';
                            break;
                        case 'Cancelled':
                            $statusClass = 'status-cancelled';
                            break;
                        case 'On the way':
                            $statusClass = 'status-ontheway';
                            break;
                    }
                    
                    echo "<tr>
                        <td>" . $row['order_id'] . "</td>
                        <td>" . $row['firstName'] . " " . $row['lastName'] . "</td>
                        <td>" . $row['phone'] . "</td>
                        <td>Rs " . number_format($row['grand_total'], 2) . "</td>
                        <td>" . date('d-m-Y H:i:s', strtotime($row['order_date'])) . "</td>
                        <td><span class='$statusClass'>" . $row['order_status'] . "</span></td>
                        <td>" . $row['pmode'] . "</td>
                        <td>" . ($row['order_status'] == 'Cancelled' ? $row['cancel_reason'] : '-') . "</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='8' style='text-align: center;'>No Orders Found</td></tr>";
            }
            ?>
        </tbody>
    </table>
    
    <div class="footer">
        <p>© 2024 EAT 'N' REPEAT - All Rights Reserved</p>
        <p>Report generated on <?php echo $reportDate; ?></p>
    </div>
    
    <script>
        // Auto-focus print dialog when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>

<?php
$conn->close();
?>