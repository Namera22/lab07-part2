<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="description" content="Demonstrates the use of PHP variables, arrays and operators">
    <meta name="keywords" content="PHP, variables, arrays, operators">
    <meta name="author" content="Namera Nayat">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
</head>

<body>

    <h1>Rohirrim Tour Booking Confirmation</h1>

    <?php
    $firstname = isset($_POST['firstname']) ? $_POST['firstname'] : '';
    $lastname = isset($_POST['lastname']) ? $_POST['lastname'] : '';
    $age = isset($_POST['age']) ? $_POST['age'] : '';
    $species = isset($_POST['species']) ? $_POST['species'] : '';
    $food = isset($_POST['food']) ? $_POST['food'] : '';
    $bookday = isset($_POST['bookday']) ? $_POST['bookday'] : '';
    $partysize = isset($_POST['partysize']) ? $_POST['partysize'] : '';

    // Checkboxes - only present in $_POST if ticked
    $accom = isset($_POST['accom']) ? $_POST['accom'] : null;
    $day4 = isset($_POST['4day']) ? $_POST['4day'] : null;
    $day10 = isset($_POST['10day']) ? $_POST['10day'] : null;

    // Build booked tours list
    $tours = [];
    if ($accom)
        $tours[] = 'Accommodation';
    if ($day4)
        $tours[] = '4 Day Tour';
    if ($day10)
        $tours[] = '10 Day Tour';

    echo "<p>Welcome " . htmlspecialchars($firstname) . " " . htmlspecialchars($lastname) . " !</p>";

    if (!empty($tours)) {
        echo "<p>You are now booked on the " . htmlspecialchars(implode(' and ', $tours)) . "</p>";
    }

    echo "<p>Species: " . htmlspecialchars($species) . "</p>";
    echo "<p>Age: " . htmlspecialchars($age) . "</p>";
    echo "<p>Meal Preference: " . htmlspecialchars($food) . "</p>";
    echo "<p>Date: " . htmlspecialchars($bookday) . "</p>";
    echo "<p>Number of travellers: " . htmlspecialchars($partysize) . "</p>";
    ?>

</body>

</html>