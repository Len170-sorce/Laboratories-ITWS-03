<?php
$listings = [
    [
        'id' => 1,
        'title' => 'SOfware Engineer',
        'description' => 'We are seking a skilled software engineer to develop high quality software solutions',
        'salary' => 80000,
        'location' => 'San francisco',
        'tags' => ['Java', 'Python', 'PHP']
    ],
    [
        'id' => 2,
        'title' => 'Frontend Developer',
        'description' => 'We are seeking a skilled frontend developer to build responsive web applications',
        'salary' => 75000,
        'location' => 'New York',
        'tags' => ['JavaScript', 'React', 'CSS']

    ],
    [
        'id' => 3,
        'title' => 'DataBase Encoder',
        'description' => 'We are seeking a skilled database encoder to manage and optimize our data storage solutions',
        'salary' => 70000,
        'location' => 'Chicago',
        'tags' => []

    ],
    [
        'id' => 4,
        'title' => 'DevOps Engineer',
        'description' => 'We are seeking a skilled DevOps engineer to automate and streamline our software development and deployment processes',
        'salary' => 80500,
        'location' => 'Seattle',
        'tags' => ['AWS', 'Docker', 'Kubernetes']

    ],
    [
        'id' => 5,
        'title' => 'Mobile App Developer',
        'description' => 'We are seeking a skilled mobile app developer to create innovative and user-friendly mobile applications',
        'salary' => 78000,
        'location' => 'Austin',
        'tags' => ['iOS', 'Android', 'React Native']
    ],
];

function add($a, $b)
{


    return $a + $b;
}

add(5, 3);

echo $result = add(5, 3);

$y = 18;
echo "<br>";

function testing()
{

    global $y;
}
echo $y; // error undefined variable x

//Splat operatror
function sum(...$numbers)
{


    return array_sum($numbers);
}



echo   sum(1, 2, 3, 4, 5, 6, 7);

//Constant 
// Site name
//Host database 
// Tax/deduction/ interest
//formula
//app version

echo "<br>";

//define();
define("SITE_NAME", "CICT");

echo SITE_NAME;


echo "<br>";
//CONST
const TAX_RATE = 0.12;
echo TAX_RATE;

//helper function 

function formatSalary($salary)
{
    return '$' . number_format($salary, 2);

    //number_format ay built in function sa php
}

echo "<br>";

//arrow function

$add = function ($a, $b) {
    return $a + $b;
};

$add = fn($a, $b) => $a + $b;

//Anonymous function

$hello = function () {
    echo "hello";
};
$hello();


echo "<br>";


function run($greet)
{
    $greet();
}

run($hello);

echo "<br>";

//closure
$kaibigan = "Steve";

$kumusta = function () use ($kaibigan) {
    echo "KELAN ka $kaibigan";
};
$kumusta();

echo "<br>";
// named function - pag may panaglan/ pag madami ginagawa or complicated
// anonymous - pag wala pangalan
// arrow - pag mga helper function

function filterByLocation($listings, $location)
{
    return array_filter($listings, function ($job) use ($location) {
        return strcasecmp($job['location'], $location) === 0;
    });
}
if (isset($_GET['location'])) {
    $location = $_GET['location'];

    $listings = filterByLocation($listings, $location);
} else {
    $filteredLocations = $listings;
}





?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Job Listings</title>
</head>

<body class="bg-gray-100">
    <header class="bg-blue-500 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold">Job Listings</h1>
        </div>
    </header>
    <div class="container mx-auto p-4 mt-4">
        <!-- Output -->
        <?php foreach ($listings as $index => $job) : ?>
            <div class="md my-4">
                <div class="<?php if ($index % 2 === 0) : ?>
                bg-blue-500
                <?php else : ?>
                bg-white-500
                <?php endif; ?>
                rounded-lg shadow-md">

                    <div class="p-4">
                        <h2 class="text-xl font-semibold"><?= $job['title'] ?></h2>
                        <p class="text-gray-700 text-lg mt-2"><?= $job['description'] ?></p>
                        <ul class="mt-4">
                            <li class="mb-2">
                                <strong>Salary:</strong><?= formatSalary($job['salary']) ?>
                            </li>
                            <li class="mb-2">
                                <strong>Location:</strong><span class="text-red-500"> <?= $job['location']; ?>
                                    <?php if ($job['location'] === 'New York') : ?>
                                        <div class="span text-xs text-white bg-blue100 rounded-full px-2 py-1 ml-2">Remote </div>
                                    <?php endif; ?>
                            </li>
                            <li class="mb-2">
                                <?php if (!empty($job['tags'])) : ?>
                                    <strong>Tags:</strong> <?= implode(', ', $job['tags']); ?>
                                <?php endif; ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>
</body>

</html>