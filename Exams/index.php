<?php
require 'connect.php';
$index= $pdo->query('SELECT * FROM exam_snacks')->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><
  	<h1>Snacks</h1>
  </title>
  <link rel="stylesheet" href="style.css">
</head>
	<body>
	<form >
	Snack: <input type="text" name="snackName"><br>
	Price: <input type="text" name="price"><br>
	<input type="submit">
	</form>

    <?php foreach ($Snacks as $row): ?>   
    <tr>
      <td><?= htmlspecialchars($row['SnackID']) ?></td> 
      <td><?= htmlspecialchars($row['SnackName']) ?></td>
      <td><?= htmlspecialchars($row['Price']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>