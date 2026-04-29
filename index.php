<?php
//question 1 (if,else)
$age = 20; 
if ($age > 18) {
    echo "Log in to the site";
} elseif ($age == 18) {
    echo "disapproval letter";
} else {
    echo "disapproval letter";  
}
echo "<br>";
echo "<hr>";
//questio 2 (function)
function calculate($num1, $num2) {
    $multiply = $num1 * $num2;
    if ($num2 != 0) {
        $divide = $num1 / $num2;
    } else {
        $divide = "It cannot be divided by zero";
    }
    return [
        'multiplication' => $multiply,
        'division' => $divide
    ];
}
$result = calculate(10, 2);
echo "Multiplication" . $result['multiplication'] . "<br>";
echo "Division" . $result['division'];
echo "<br>";
echo "<hr>";
//======================================//
//question 3 (function with array )
function sumArray($numbers) {
    $sum = 0;
    foreach ($numbers as $number) {
        $sum += $number;
    }
    return $sum;
}
$arr = [1, 2, 3, 4, 5];
echo "SUM:" . sumArray($arr); 
echo "<br>";
echo "<hr>";
//========================//
//Question 4 (Search)
$films = array("Fast", "Predestination", "Persuit", "Prestige");
$keyword = "avatar";
$found = false;
foreach ($films as $film) {
    if (strtolower($film) == strtolower($keyword)) {
        $found = true;
        break;
    }
}
if ($found) {
    echo "yes";
} else {
    echo "NO<br>";
    sort($films);
    echo  "first the film in the loop: " . $films[0];
}
echo "<br>";
echo "<hr>";
//====================//
//Question 5 (Bubble sort)
function RouteBubble($arr) {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
    return $arr;
}
$tests = array(5, 4, 9, 3, 1, 7, 5, 8, 6);
$sorted = RouteBubble($tests);
echo "The array after sorting:";
print_r($sorted);
echo "<br>";
echo "<hr>";
//Question 6 (MAX)
$tests = array(5, 4, 9, 3, 1, 7, 5, 8, 6);
$max = $tests[0];
foreach ($tests as $num) {
    if ($num > $max) {
        $max = $num;
    }
}
echo "Maximum Number:" . $max; 
echo "<br>";
echo "<hr>";
//question 7 (Counting)
$films = array("avatar", "Prestige", "avatar", "Prestige");
$keyword = "avatar";

$count = 0;
foreach ($films as $film) {
    if ($film == $keyword) {
        $count++;
    }
}
echo "Number of Repetition'$keyword': " . $count;
echo "<br>";
echo "<hr>";
// question 8 (Function RouteRandomPass)
function RouteRandomPass($length) {
    $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
    $password = "";
    
    for ($i = 0; $i < $length; $i++) {
        $randomIndex = rand(0, strlen($chars) - 1);
        $password .= $chars[$randomIndex];
    }
    return $password;
    echo "<br>";
}
echo "Password:" . RouteRandomPass(10);
echo "<br>";
echo "<hr>";
//question 9 (Boolean)
$tests = array(1, "tariq", 1.5, true, 7, 's', false);

foreach ($tests as $item) {
    if (is_bool($item)) {
        echo "Yes - ";
        if ($item === true) {
            echo "true";
        } else {
            echo "false";
        }
    } else {
        echo "NO - " . gettype($item);
    }
    echo "<br>";
}
echo "<br>";
echo "<hr>";
//==============//
//question 10 (sorting)
$tests = array(6, 4, 9, 3, 12, 8, 7);
sort($tests);
echo "The arranged array";
foreach ($tests as $num) {
    echo $num . " ";
}
echo "<br>";
echo "<hr>";
//=================//
//question 11 (Same Values)
$arr1 = array('a', 'b', 'c', 'd');
$arr2 = array('c', 'd', 'e', 'f');
$common = array_intersect($arr1, $arr2);
echo "The Same Values";
echo implode(" - ", $common);
?>