<link rel="stylesheet" href="style.css">
<?php
require "config.php";
?>


<!DOCTYPE html>
<html>
<head>
    <title>addsnack</title>
</head>

<body>

<div class="container">

    <h1>Snack</h1>

    <form method="POST">

        <label>snackName</label>
        <input type="text" name="name" required>

        <label>price</label>
        <input type="decimal" name="price" required>

        <button type="submit">Save</button>

    </form>

    <a href="index.php">Back</a>

</div>
</body>
</html>


