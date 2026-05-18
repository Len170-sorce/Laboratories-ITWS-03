<?php
$names = ['Lapu-Lapu Prito', 'Rizal Mercado', 'Jacob Capuge', 'Claude Dexter'];

$users = [
    ["name" => "Lapu-Lapu Prito", "email" => "lapulapu@gmail.com"],
    ["name" => "Rizal Mercado", "email" => "rizal@gmail.com"],
    ["name" => "Jacob Capuge", "email" => "jacob@gmail.com"],
    ["name" => "Claude Dexter", "email" => "claude@gmail.com"]
];



?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title> LOOPING </title>
</head>

<body class="bg-gray-100">
    <header class="bg-blue-500 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold"> PHP </h1>
        </div>
    </header>
    <div class="container mx-auto mt-auto p-4 mt-4">

        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <script src="https://cdn.tailwindcss.com"></script>
            <title>LOOPING</title>
        </head>

        <body class="bg-gray-100">

            <header class="bg-blue-500 text-white p-4">
                <div class="container mx-auto">
                    <h1 class="text-3xl font-semibold">PHP LOOP</h1>
                </div>
            </header>

            <div class="container mx-auto p-4 mt-4">
                <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                    <!-- Output -->

                    <h3 class="text-xl font-semibold mb-4">Using a for loop</h3>
                    <ul class="mb-6">
                        <?php for ($i = 0; $i < count($names); $i++) : ?>
                            <li><?= $names[$i] ?></li>
                        <?php endfor; ?>
                    </ul>


                    <h3 class="text-xl font-semibold mb-4">Using a foreach loop</h3>
                    <ul class="mb-6">
                        <?php foreach ($names as $name) : ?>
                            <li><?= $name ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <h3 class="text-xl font-semibold mb-4">Using a foreach loop with index</h3>
                    <ul class="mb-6">
                        <?php foreach ($names as $index => $name) : ?>
                            <li><?= $index . ':' . $name ?> </li>
                        <?php endforeach; ?>
                    </ul>

                    <h3 class="text-xl font-semibold mb-4">Using a foreach loop with associative array</h3>
                    <ul class="mb-6">
                        <?php foreach ($users as $user) : ?>
                            <li><?= "Name: " . $user['name'] . " - Email: " . $user['email'] ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <h3 class="text-xl font-semibold mb-4">Getting key names and values from associative array</h3>
                    <ul class="mb-6">
                        <?php foreach ($users as $user) : ?>
                            <?php foreach ($user as $key => $value) : ?>
                                <li><?= $key . ': ' . $value . ' '; ?></li>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </ul>

                </div>
            </div>

        </body>

        </html>


        // if-else
        // switch
        // Ternary Operator
        // Null Coalescing Operator

        $age = 20;

        if ($age >=21) {
        echo "You can vote & drink";
        } else if ($age >=18) {
        echo "You can vote";
        } else {
        echo "You cannot vote";
        }