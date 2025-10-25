<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head><title>Add Product</title></head>
<body>
  <h2>Add New Product</h2>
  <form method="post">
    Name: <input type="text" name="name"><br><br>
    Category: <input type="text" name="category"><br><br>
    Price: <input type="number" step="0.01" name="price"><br><br>
    Quantity: <input type="number" name="quantity"><br><br>
    <input type="submit" value="Add Product">
  </form>

  <?php
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO products (name, category, price, quantity)
            VALUES ('$name', '$category', '$price', '$quantity')";
    if ($conn->query($sql)) {
      echo "<p>Product added successfully!</p>";
    } else {
      echo "<p>Error: " . $conn->error . "</p>";
    }
  }
  ?>
  <br>
  <a href="index.php">Back to Inventory</a>
</body>
</html>
