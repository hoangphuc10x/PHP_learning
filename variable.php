<?php
    echo "variable";
    $name = 'Phuc' ;
    $age = 18 ;
    $is_man = true ;
    echo $name , $age , 'is man: ', $is_man;
    var_dump($name);
    // nối thêm vào chuỗi
    echo $name.' is '.$age.' year old '."<br>";
    echo '<br>';
    // chú ý là nếu muốn dùng mấy biến này thì phải dùng dấu "" chớ '' nó không nhận các biến
    echo "$name is $age years old";
    // hoặc
    // echo "${name} is ${age} years old"; => sai từ ver 8.2 trở lên
    // khi khai báo biến thì có dấu $ còn khai báo hằng thì không có
    define('Server_Name', 'localhost');
    print '<br>' ;
    define('Database', 'hr_management');
    echo "server " .Server_Name ,'<br>' , 'database ' .Database ;
?>