<?php
date_default_timezone_set('America/New_York');


$output = Null;

$ids = [10, 22, 15, 67, 45];
$users = ['user1', 'user2', 'user3'];
sort($ids);
rsort($ids);

array_push($ids, 100);
array_pop($ids);

array_shift($ids);
array_unshift($ids, 67);

$ids2 = array_slice($ids, 2, 3);
var_dump($ids2);

array_splice($ids, 1, 1, 'new user');



$output = count($ids);
$output = 'Sum of array ids: ' . array_sum($ids);

$output = "User 2 is at index: " . array_search('user2', $users);
$output = "User 3 exists: " . in_array('user3', $users);

$tags = 'saleslady, collector, callcenter, Pulis';
$tagArray = explode(', ', $tags);

var_dump($tagArray);

//for (i=1 ; i <= 4; i++) {
//code sa loob
//}

//initialization; 
//while (condition) {
//code sa loob
//increment/decrement
//} 

//init.
//do {
//code sa loob
//increment/decrement
//} while (condition);

//for each (array as subArray) {
//echo sub array ;
//}

$output = date('F/d/Y H:i:s A');

?>

//array function
//count();
//sort();
//rsort(); reverse sort
//array_push(); add last element
//array_pop(); erase the last element
//array_shift(); erase the first element
//array_unshift(); add the first element
//array_slice(); extract an portion of array


//Iteraration
//loooping
//for loop - kung ilang loop ang mangyayari
//while loop - habang umi ikot
//for each loop

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title> Array Function </title>
</head>

<body class="bg-gray-100">
    <header class="bg-blue-500 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold"> PHP </h1>
        </div>
    </header>
    <div class="container mx-auto mt-auto p-4 mt-4">
        <div class="bg-white rounded-lg shadow-md p-6 mt-4">
            <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                <!-- Output -->
                <p class="text-xl"><?= $output ?></p>
                <h2 class="text-xl font-semibold my-4"> IDs Array </h2>
                <p><?php print_r($ids); ?></p>

            </div>
        </div>
</body>

</html>