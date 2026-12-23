<?php
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$name = trim($_POST['sname'] ?? '');
	$price = $_POST['price'] ?? '';

	if((strlen($name) > 100) || ($name === '')) {
		$error = "Either word limit exceeds or it is empty";
	} else if((!is_numeric($price)) || ($price < 0)) {
		$error = "Invalid Price!";
	} else {
		$stmt = $pdo->prepare('INSERT INTO exam_snacks(snackName, price) VALUES(? ,?)');
		$stmt->execute([$name, $price]);
		header('Location: index.php');
		exit;
	}
}
?>

<?php
require __DIR__ . '/header.php';
?>

<h2>ADDING NEW SNACK</h2>

<?php if($error !== ''): ?>
	<p><?php echo htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method='post' action='add.php'>
  <label for="sname">snackName:</label><br>
  <input type="text" id="sname" name="sname" required><br>

  <label for="price">price:</label><br>
  <input type="number" id="price" name="price" step="0.01" min=0 required><br><br>

  <input type="submit"></button>

</form>

<a href="index.php">Redirect back to Main Page ----></a>


<?php
require __DIR__ . '/footer.php';
?>