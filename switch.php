<?php
$dayOftheWeek = date('l');
switch ($dayOftheWeek) {
    case 'Monday':
        $message = 'Monday Blues';
        $color = 'blue';
        break;
    case 'Tuesday':
        $message = 'Tuesday Vibes';
        $color = 'green';
        break;
    case 'Wednesday':
        $message = 'Wednesday Hump Day';
        $color = 'yellow';
        break;
    case 'Thursday':
        $message = 'Thursday Almost There';
        $color = 'orange';
        break;
    case 'Friday':
        $message = 'Friday Last Day';
        $color = 'pink';
        break;
    case 'Saturday':
        $message = 'Sabado Nights';
        $color = 'purple';
        break;
    case 'Sunday':
        $message = 'Sunday Relaxation';
        $color = 'red';
        break;
}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> WHAT DAY IS IT? </title>
    <link rel=preconnect href="https://fonts.googleapis.com">
    <link rel=preconnect href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: <?php echo $color; ?>;
            color: Black;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
    </style>
</head>

<body>
    <h1> <?php echo $message; ?> </h1>
</body>

</html>