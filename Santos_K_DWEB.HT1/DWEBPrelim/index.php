<?php 
//1. The code starts by declaring a variable to hold the visitor's username. It is called $username because a variable name should always start with a dollar symbol, followed by the name that describes the type of data it holds.
$username = 'Kristoffe';
//2. A variable called $pagbati is declared to hold a greeting for the visitor. This issues the string operator to join the string Hello, and the name of the visitor.
$pagbati = 'Hello. '. $username;
//3. A variable called $offer is created to hold the details of an item is on special offer. Its value is an array with four elements.
$offer =  [
    'Hot Coco'. 1, 10, 15, 20
];
//The item of offer
//the quantity they must purchase
//The normal price per pack (without discount)
//The discounted price per pack
//The first element, which describes the item on offer, uses a string data type. the other values are integers. 
//4. A variable called $reg_price is created its value is the cost of the items without discount. This is calculated by multiplying two of the values stored in the array: the quantity and the price.
$reg_price = $offer[3] * $offer[2];

//5. A variable called $offer_price is created. It's value is the cost of the items with the discount applied. This is calculated by multiplying the quantity and the discounted price that were stored in the array.
$offer_price = $offer[3] * $offer[1];
//6. A variable called $saving is created to hold the total saving for the customer. This is calculated by subtracting the value stored in the $offer_price variable (created in Step 5) from the value stored in $usual_price (created in Step 4).
//The second half of the page will create the HTML that is sent back to the browser. It starts with the HTML DOCTYPE declaration (as usual). PHP is only used to write out values that were stored in variables in the previous steps:
$saving  = $reg_price - $offer_price
//7. The greeting, which is the word Hello followed by the visitor's name, is written out to the page using the shorthand for the echo command. 

//8. The total saving, which is stored in the $saving variable (created in Step 6) is shown as a circle. CSS is used to place this circle in the top right corner of the browser window.

//9. A paragraph explains the details of the offer. It shows the quantity of product the visitor has to buy, and the name of the product.

//10. This is followed by the discounted price stored in $offer_price and the casual price in $casual_price.


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Coffee Shop</title> 
    <h1> Coffee Offer</h1>
    <h2> Coffees: </h2>
    <p>  <?= $pagbati ?> </p>  //7. The greeting, which is the word Hello followed by the visitor's name, is written out to the page using the shorthand for the echo command. 

    <p> Buy <?= $offer[2] ?> Cup of Coffee for only $<?= $saving ?> </p> //8. The total saving, which is stored in the $saving variable (created in Step 6) is shown as a circle. CSS is used to place this circle in the top right corner of the browser window.
    <p></p>
</head>
<body>
    
</body>
</html>