<?php
date_default_timezone_set('Asia/Manila');

//DST - Dayligth Saving Time



echo 'Hello world', 'Lennard'; //echo for multiple entity
echo '<br ?>';
print 'Kumusta PHP'; // print for single entity


$firstName = 'Len';
$lastName = 'Torres';
$first_Name = 'Lennard';

$title = 'PHP';
$heading = 'Mark Lennard Torres';
$body = 'Where did we go wrong? I though we started out alright';

$fullName = $firstName . ' ' .  $lastName;

"Hello my name is $fullName"; // double quote is for string interpolation

//PHP is Loosely type language $Age ='43.3';
//Implicit type casting/juggling

$num1 = 5;
$num2 = 20;
$num3 = '10';
$prutas = 'Banana';

echo '<br ?>';

$result = (string)$num2;
var_dump($result);

//Arithmetic operators 
// + - * / % ++ --


//Assignment operators
//$x=10 += -= *= /=

//Math functions
//abs(), round() is for round off, ceil() is for pinaka mataas na value, floor() rounddown, sqrt(), pow(), max(), min(), rand(), mt_rand()


$output = date('Y');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title> <?= $title ?> </title>
</head>

<body class="bg-gray-100">
    <header class="bg-blue-500 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold">WS 03</h1>
        </div>
    </header>
    <div class="container mx-auto mt-auto p-4 mt-4">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-semibold mb-4"><?= $heading ?> </h2>
            <p> <?= $body ?> </p>
        </div>
    </div>
</body>

</html>