<?php
// Database connection settings
include_once 'server/database.php';

$data = $db->read('orders');
// Decode the JSON data
$jsonData=json_encode($data);
$orders = json_decode($jsonData, true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
</head>
<body>
    <h1>Orders</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Size</th>
            <th>Quality</th>
            <th>Cost</th>
            <th>Quantity</th>
            <th>Order Date</th>
            <th>Dispatch Time</th>
            <th>Delivery Date</th>
            <th>Oil ID</th>
            <th>Party ID</th>
            <th>Manager ID</th>
            <th>Driver ID</th>
            <th>Added By</th>
            <th>Status</th>
        </tr>
        <?php
        // Loop through the decoded JSON data and generate table rows
        foreach ($orders as $order) {
            echo "<tr>";
            echo "<td>" . $order['id'] . "</td>";
            echo "<td>" . $order['size'] . "</td>";
            echo "<td>" . $order['quality'] . "</td>";
            echo "<td>" . $order['cost'] . "</td>";
            echo "<td>" . $order['quantity'] . "</td>";
            echo "<td>" . $order['order_date'] . "</td>";
            echo "<td>" . $order['dispatch_time'] . "</td>";
            echo "<td>" . $order['delivery_date'] . "</td>";
            echo "<td>" . $order['oil_id'] . "</td>";
            echo "<td>" . $order['party_id'] . "</td>";
            echo "<td>" . $order['manager_id'] . "</td>";
            echo "<td>" . $order['driver_id'] . "</td>";
            echo "<td>" . $order['added_by'] . "</td>";
            echo "<td>" . $order['status'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>