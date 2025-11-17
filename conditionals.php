<?php
    $age = 18;

    if ($age >= 18) {
        echo "You are an adult.";
    } else {
        echo "You are underage.";
    }
    $score = 75;

    if ($score >= 90) {
        echo "Grade A";
    } elseif ($score >= 70) {
        echo "Grade B";
    } elseif ($score >= 50) {
        echo "Grade C";
    } else {
        echo "Fail";
    }
    $ages = 20;
    echo ($ages >= 18) ? "Adult" : "Minor";

    $day = "Monday";

    switch ($day) {
        case "Monday":
            echo "Start of the week!";
            break;
        case "Friday":
            echo "Weekend is coming!";
            break;
        case "Saturday":
        case "Sunday":
            echo "It's weekend!";
            break;
        default:
            echo "Just a normal day.";
    }

    $date = "Monday";

    echo match ($date) {
        "Monday" => "Start of the week!",
        "Friday" => "Weekend is coming!",
        "Saturday", "Sunday" => "It's weekend!",
        default => "Just a normal day.",
    };
?>