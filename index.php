<?php
require 'connect.php'

// $exam_snacks = $pdo->query('SELECT * FROM exam_snacks')->fetchAll(PDO::FETCH_ASSOC);

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $name   = trim($_POST['name'] ?? '');
//     $price  = trim($_POST['price'] ?? '');

//     if ($name === '' || $price === '') {
//         header('Location: index.php?error=1');
//         exit;
//     } else {
//         $stmt = $pdo->prepare(
//             'INSERT INTO exam_snacks (name, price) VALUES (?, ?)'
//         );
//         $stmt->execute([$name, $price]);
//         header('Location: index.php?success=1');
//         exit;
//     }
// }

// header('Location: index.php');
// exit;

?>

<!DOCTYPE html>
<html>
<head>
<title>Snacks Kitchen</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Snacks Kitchen</h1>
<div>
<form action="save.php" method="post">
  <label for="name">snackName:</label><br>
  <input type="text" id="name" name="name" value=""><br>
  <label for="price">price:</label><br>
  <input type="number" id="price" name="price" step="0.01"><br><br>
  <button type="submit">Save</button>
  
</form> 
</div>

<!-- <div class="card">
  <?php foreach ($exam_snacks as $s): ?>
    <p>Name:<?= htmlspecialchars($s['name']) ?></p>
    <p>Price:<?= htmlspecialchars($s['price']) ?></p>
  <?php endforeach; ?>
</div> -->

</body>
</html>

