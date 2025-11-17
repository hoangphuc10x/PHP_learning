<?php
    for($i = 0; $i<10 ; $i++) {
        echo "i = $i <br>";
    }
    $fruits = ["Apple", "Banana", "Cherry"];

    // Duyệt giá trị
    foreach ($fruits as $fruit) {
        echo "Fruit: $fruit<br>";
    }

    // Duyệt cả key và value
    foreach ($fruits as $index => $fruit) {
        echo "Index $index: $fruit<br>";
    }

    $count = 1;

    while ($count <= 5) {
        echo "Count: $count<br>";
        $count++;
    }

    $count = 8;

    do {
        echo "Count: $count<br>";
        $count++;
    } while ($count <= 5);
?>