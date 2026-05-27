<?php
// This is PHP code
echo "Hello from PHP!";
$age    = 25;
$name   = "Hla";
$number = 99.66;
var_dump($name);
var_dump($number);
$data   = null;
$scores = [69, 90, 88];
var_dump($data);
var_dump($scores);

for ($i = 1; $i <= 5; $i++) {
    echo "Count:$i";
}
echo "<br>";
$n = 1;
while ($n <= 3) {
    echo("While:$n<br>");
    $n++;
}
echo "<br>";

$x = 10;
do {
    echo "Do:$x ";
    $x++;

} while ($x <= 12);
echo "<br>";
$fruits = ["Apple", "Banana", "Cherry"];
foreach ($fruits as $index => $fruit) {
    echo $index + 1 . ":" . $fruit;
}
