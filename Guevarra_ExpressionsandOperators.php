<?php
$gift = "Teddy Bear";
$stock = 12;
$wanted = 8;

$can_buy = ($wanted <= $stock);
$remaining = $stock - $wanted;
$status = $can_buy ? "Yes" : "No";
$message = $can_buy ? "Remaining Stock After Purchase: $remaining" : "Not enough stock. Need more."; 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gift Store - Expressions & Operators</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <h1>Welcome to My Gift Store</h1>
    <h2>Gift Availability Checker</h2>

    <p>Gift Item: <strong><?= $gift ?></strong></p>
    <p>Stock Available: <?= $stock ?></p>
    <p>Quantity Wanted: <?= $wanted ?></p>
    <p><strong>Can the customer buy it?</strong> <?= $status ?></p>
    <p><?= $message ?></p>

</body>
</html>
