<?php 
$user = 'Kristoffe';
$greet = 'Welcome Back. '. $user;
$offer =  [
    'Hot Coco'. 1, 10, 15, 20
];

$offer_price = $offer[3] * $offer[1];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Coffee Shop</title> 
    <?= require'includes/header.php'; ?>
    <h1> Coffee Offer</h1>
    <h2> Coffees: </h2>
    <p>  <?= $greet ?> </p>  

    <p>  </p> 
    <p></p>
</head>
<body>
        <?= require'includes/footer.php'; ?>
</body>
</html>