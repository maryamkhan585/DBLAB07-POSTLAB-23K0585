<?php include 'db.php'; ?>
<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $price = $_POST['price'];
  $quantity = $_POST['quantity'];

  $conn->query("UPDATE products SET price='$price', quantity='$quantity' WHERE id=$id");
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Update Product</title></head>
<body>
  <h2>Update Product</h2>
  <form method="post">
    Price: <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>"><br><br>
    Quantity: <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>"><br><br>
    <input type="submit" value="Update">
  </form>
  <br>
  <a href="index.php">Back to Inventory</a>
</body>
</html>
