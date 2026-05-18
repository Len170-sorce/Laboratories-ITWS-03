<?php

// if-else
// switch
// Ternary Operator
// Null Coalescing Operator

//$age = 20;

//if ($age >=21) {
//echo "You can vote & drink";
//} else if ($age >=18) {
//echo "You can vote";
//} else {
//echo "You cannot vote";
//}



//isset() - checks if a variable exist






//Comparison Operators
// == equal to
// === identical to
// != not equal to or <> not equal to
// > greater than
// < less than
// >= greater than or equal to
// <= less than or equal to

$x = 10;
$y = '10';

var_dump($x !== $y);


//Logical Operators
// && = Both are true
// and = Both are true
// or = If one is true
// || = If one is true
// x or = only one is true not both
// ! = Not true (negation) (reversd of the function)





$isloggedIn = True;
$name = 'Lennard';
?>


<DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <title>PHP</title>
    </head>

    <body class="bg-gray-100">
        <header class="bg-blue-500 text-white p-4">
            <div class="container mx-auto">
                <h1 class="text-3xl font-semibold">PHP</h1>
            </div>
        </header>

        <div class="container mx-auto p-4 mt-4">
            <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                <!-- Output -->
                <?php if ($isloggedIn): ?>
                    <?php if (isset($name)): ?>
                        Welcome, <?= $name ?>!
                    <?php else: ?>
                        Welcome, Guest!
                    <?php endif; ?>
                <?php else: ?>
                    Please log in.
                <?php endif; ?>


                <?php if ($isloggedIn && $name): ?>
                    <?php if (isset($name)): ?>
                        Welcome, <?= $name ?>!
                    <?php elseif (!$isloggedIn) : ?>
                        Welcome, Guest!
                    <?php endif; ?>
                <?php else: ?>
                    Please log in.
                <?php endif; ?>


            </div>
        </div>
    </body>

    </html>