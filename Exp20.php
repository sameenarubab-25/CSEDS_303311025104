<?php

// Control Statement
$a = 10;

if($a > 0)
{
    echo "Positive Number<br>";
}
else
{
    echo "Negative Number<br>";
}

// Loop
for($i = 1; $i <= 5; $i++)
{
    echo $i . "<br>";
}

// Array
$fruits = array("Apple", "Mango", "Banana");

foreach($fruits as $fruit)
{
    echo $fruit . "<br>";
}

// Function
function add($x, $y)
{
    return $x + $y;
}

echo "Sum = " . add(10, 20);

?>