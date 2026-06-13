<?php

// print "lolWorld welcome ";
// echo "longer ";

// define("NAME", "John");

// echo NAME;

// premitive types


// $name = null;
// echo $name;

// $numberOne;

echo "Enter a number: ";
// fgets for input values
$numberGet = fgets(STDIN);

for($i = 0; $i < 5; $i++) {
    echo "You entered: {$numberGet} and what now? \n";
}