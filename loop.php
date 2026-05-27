<?php
include"welcome.php";
// for loop
for($i=1; $i <=5; $i++){
echo"Count:$i <br>";
}
echo"<br>";


// while loop
$n=1;
while($n <= 3){
    echo"While:$n<br>";
    $n++;
}
echo"<br>";
// do--while loop

$x=10;
do{
    echo"Do: $x <br>";
    $x++;
}while($x <= 12);

echo"<br>";

// for each
$fruits=["Apple","Banana","Cherry"];
foreach($fruits as $index => $fruit){
    echo $index + 1 .":". $fruit."<br>";
}
?>