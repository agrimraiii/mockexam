<?php

require "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $snackName = $_POST['name'];
    $price = $_POST['price'];

    $sql = "INSERT INTO exam_snacks (name, price )
            VALUES (?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$name, $price]);

    header("Location: index.php");
    exit();

}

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
