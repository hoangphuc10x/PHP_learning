<?php
    $y = 80;

    function sayHello ($name) {
        // global này để khai báo lại biến bên ngoài hàm mục đích sử dụng được ở mọi nơi
        global $y;
        echo 'hello baby nho: '.$name." <br>Ban da duoc $y diem";
    }
    sayHello('Phuc');
    // hàm ẩn danh và gán vào biến
    $multiply = function ($a, $b) {
        return $a + $b ;
    };
    print '<br>';
    echo 'tong = '.$multiply ( 1,3);

    $subtract = fn($a,$b) => $a - $b ;

    // hàm với số lượng tham số không cố định
    function sumAll(...$numbers) {
        return array_sum($numbers);
    }

    echo sumAll(1, 2, 3, 4);  // Output: 10
    //Hàm có sẵn tiện dụng
    //Xử lý chuỗi
    echo strlen("Hello");             // Độ dài chuỗi
    echo strtoupper("hello");         // HELLO
    echo strtolower("HELLO");         // hello
    echo str_replace("world", "PHP", "Hello world"); // Hello PHP
    echo strpos("Hello world", "world"); // 6 (vị trí)

    // Xử lý số
    echo max(1, 5, 3);    // 5
    echo min(1, 5, 3);    // 1
    echo round(3.14159, 2); // 3.14 làm tròn
    echo rand(1, 100);    // số ngẫu nhiên từ 1-100
    $array1 = [1, 2, 3, 4, 5 , 6];
    $array2 = [7,8,9,10];
    $merge_array = array_merge($array1, $array2);
    echo $merge_array;

    // lấy giá trị của mảng 1 2 mặc định chớ không lấy giá trị đã thay đổi ở sau
    $merge_array_1_and_array_2 = [...$array1, ...$array2];
    echo $$merge_array_1_and_array_2;
    //Xử lý thời gian
    echo date("Y-m-d H:i:s"); // 2025-09-15 12:34:56
    echo time();              // Unix timestamp

    //Xử lý mảng
    $fruits = ["Apple", "Banana"];
    array_push($fruits, "Cherry");   // thêm cuối mảng
    array_pop($fruits);              // xoá phần tử cuối
    array_unshift($fruits, "pile");
    echo implode(", ", $fruits);     // "Apple, Banana"
    print_r(array_reverse($fruits)); // Đảo ngược mảng

    //Đếm phần tử mảng
    $fruits = ["Apple", "Banana", "Cherry"];
    echo count($fruits); // Output: 3

    $str = "Xin chào";
    echo mb_strlen($str); // Output: 8 (đúng với tiếng Việt)

    //đếm số lần xuất hiện trong chuỗi
    $text = "banana";
    echo substr_count($text, "a"); // Output: 3

    //đếm số lần xuất hiện trong mảng
    $fruits = ["Apple", "Banana", "Apple", "Cherry"];
    print_r(array_count_values($fruits));

    //Đếm số phần tử thoả điều kiện – array_filter() + count()
    $numbers = [1, 2, 3, 4, 5, 6];
    $evenNumbers = array_filter($numbers, fn($n) => $n % 2 === 0);
    echo count($evenNumbers); // Output: 3

    $newNumber = range(0, 9);
    print_r($newNumber);
    $sqrtNumber = array_map(
        function($eachNumber) {
            return $eachNumber * $eachNumber ;
        }, $newNumber
    );

    print_r($sqrtNumber);
?>