<?php
    // echo "hello world", "world is very beautiful"; // eco can print many string
    // print "\n12345\n"; // print just only can print 1 string
    // print_r(['1 phuc', '2 phuc deptrai', '3 phuc 00000']) // print result => print array, object
    // var_dump(true); // print both value and type of this value
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    alo baby
    <h1>
        <?php
            echo 'nhúng thẻ php vào trong htlm'
        ?>
            <!-- có thể thay echo thành dấu = -->
        <h2>
            <?='thay echo ở đây';?>
        </h2>
    </h1>
</body>
</html>