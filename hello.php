<?php 
/*
Full Stack Web Development
Muhammad Fareez bin Borhanudin

Activity : My First PHP project

*/

// This line prints a message to the browser
 echo "Hello World!"; 

 $nama = "Fareez";
 $umur = 11;
 $berat = 30.5;
 $isStudent = true;

# You can also include HTML tags inside echo
 echo "<h1>Welcome to Full Stack Web Develpoment Class</h1>";
 echo "<br>"; 
 echo "<h2>Selamat Datang $nama</h2>";

 echo "<hr>";



 echo $umur ."<br>";
 echo $berat ."<br>";
 echo $isStudent;
 
echo "<hr>";
echo "<h3>Variable vs Constant</h3>";

// 1. Define Constant
define("TAX_RATE", 0.06); // 6% Sales Tax

// 2. Declare Variable
$itemName = "Laptop";
$price = 2500;

$itemName = "Keyboard";
$price = 15;



// 3. Calculation
$totalTax = $price * TAX_RATE;
$totalPrice = $price + $totalTax;
 // 4. Output
echo "Item: " . $itemName . "<br>";
echo "Base Price: RM " . $price . "<br>";
echo "Total with Tax: RM " . $totalPrice;





?>
<p style="height: 400px;">