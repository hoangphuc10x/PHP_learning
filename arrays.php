<?php
    echo 'ARRAYS<br>';
    $arrays_number = [1,3,5,7,9];
    $arrays_too = array('na', 'chuoi', 'buoi', 'hong');
    var_dump($arrays_number);
    print '<br>' ;
    print_r($arrays_too) ;
    print '<br>' ;
    echo $arrays_too[1] ;
    print '<br>' ;
    // array key ; value
    $index = [
        1 => 'red',
        2 => 'yellow',
        3 => 'orange',
        4 => 'green',
        5 => 'blue',
        7 => 'gray',
        8 => 'purple'
    ];
    
    echo $index[1], $index[2];

    $dictionary = [
        'r' => 'red',
        'y' => 'yellow',
        'o' => 'orange',
        'g' => 'green',
        'b' => 'blue',
        'gr' => 'gray',
        'p' => 'purple'
    ];
    print '<br>' ;
    print_r($index);
    print '<br>' ;
    print_r($dictionary);
?>