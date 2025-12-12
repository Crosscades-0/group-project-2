<?php
include 'db.php'; // 🔗 Reuse connection

$results = $conn->query("SELECT * FROM inventory");

?>
<!DOCTYPE html>
<html>
<head>
<title>Inventory</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">

<h2 class="text-2xl font-semibold mb-4">Inventory</h2>

<table class="w-full bg-white rounded-lg shadow">
    <tr class="bg-emerald-600 text-white">
        <th class="p-3">Item</th>
        <th>Quantity</th>
        <th>Unit</th>
        <th>Expiry Date</th>
    </tr>

    <?php while($row = $results->fetch_assoc()): ?>
    <tr class="border-b text-center hover:bg-gray-50">
        <td class="p-3"><?= $row['item_name']; ?></td>
        <td><?= $row['qty']; ?></td>
        <td><?= $row['unit']; ?></td>
        <td><?= $row['expiry_date']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
