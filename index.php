<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Product Inventory</title>
  <style>
    body { font-family: Arial; margin: 40px; }
    table, th, td { border: 1px solid black; border-collapse: collapse; padding: 8px; }
    .low { color: red; font-weight: bold; }
  </style>
</head>
<body>
  <h2>Product Inventory Management</h2>
  <a href="add.php">Add New Product</a><br><br>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Quantity</th><th>Status</th><th>Actions</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM products");
    while($row = $result->fetch_assoc()) {
      $status = $row['quantity'] < 10 ? "<span class='low'>Low Stock</span>" : "In Stock";
      echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['category']}</td>
        <td>{$row['price']}</td>
        <td>{$row['quantity']}</td>
        <td>$status</td>
        <td>
          <a href='edit.php?id={$row['id']}'>Update</a> |
          <a href='delete.php?id={$row['id']}'>Delete</a>
        </td>
      </tr>";
    }
    ?>
  </table>
</body>
</html>
