<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>First Page</h1>
    <?php
// This is PHP code
echo "Hello from PHP!";
$name = "SU MYAT";
$price = 2300;
$age = 23;
var_dump($name);
var_dump($age);
var_dump($price);
?>
</body>


<?php
$user = [
    "name" => "Alice",
    "email" => "alice@test.com",
    "age" => 28
];
echo $user["name"] . " (" . $user["email"] . ")";
var_dump($user);
?>
<?php
$cars = array("Volvo", "BMW", "Toyota");
var_dump($cars);
?>