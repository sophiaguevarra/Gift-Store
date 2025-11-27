<?php
$details = [
    'popularity' => 92,
    'uniqueness' => 88,
    'rating'     => 94, // percentage rating
];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>The Gift Store</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <h1>Welcome to My Gift Store</h1>
    <h2>Product Highlights</h2>

    <p>Popularity: <?php echo $details['popularity']; ?>%</p>
    <p>Uniqueness: <?php echo $details['uniqueness']; ?>%</p>
    <p>Customer Rating: <?php echo $details['rating']; ?>%</p>
</body>
</html>
