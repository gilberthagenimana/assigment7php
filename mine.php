<?php
require_once __DIR__ . '/auth.php';

/*$i=1;
while($i<6){


    echo $i; //print the value of i
    echo "<br>";
    $i++;

}
$i=1;
while ($i<12){
    if($i==5) break; //stop the loop when i is 5
    echo $i;
    echo "<br>";
    $i++;
    
}
$i = 0;
while ($i < 6) {
  $i++;
  if ($i == 3) continue; // Skip the number 3
  echo $i;
}
  $i = 1;
while ($i < 6):
  echo $i;
  $i++;
endwhile;

$i = 0;
while ($i < 100) {
  $i+=10; // Increment by 10
  echo $i . "<br>" ;
}
$i=0;
while($i<10){
    $i++;
    if($i==7){
        continue; //skip the value 7
    }else{
        echo $i;
        echo "<br>";

    }
}

$i=1;
do{
    echo $i;
    echo "<br>";
    $i++;
}while($i<6);

$students =[
    ["name"=>"Alice","age"=>20],
    ["name"=>"Bob","age"=>22],
    ["name"=>"Charlie","age"=>19],
    ["name"=>"David","age"=>21],
    ["name"=>"Eve","age"=>20],
    ["name"=>"Frank","age"=>23],
    ["name"=>"Grace","age"=>18],
]
;
foreach($students as $student){
    echo "Name: ".$student['name'].", Age: ".$student['age']; 
    echo "<br>";
}

$fruits=["orange","banana","apple","grape","mango"];
foreach($fruits as $fruit ){
    echo $fruit;
    echo "<br>";
}

$persons =["name"=>"alex","age"=>25,"city"=>"kigali"]; //associative array
foreach($persons as $key=>$values){
    echo $key.": ". $values;
    echo "<br>";

}


$employees=[
    ["name"=>"John","age"=>30,"department"=>"HR"],   //multidimensional array
    ["name"=>"Jane","age"=>25,"department"=>"IT"],
    ["name"=>"Doe","age"=>28,"department"=>"Finance"],
];
foreach($employees as $employee){
    echo "Name: ".$employee['name'].", Age: ".$employee['age'].", Department: ".$employee['department'];
    echo "<br>";
}



$data = [
    [
        [
            "name" => "John",
            "age"  => 30
        ],
        [
            "name" => "Jane",
            "age"  => 25
        ]
    ],
    [
        [
            "name" => "Tom",
            "age"  => 35
        ],
        [
            "name" => "Anna",
            "age"  => 28
        ]
    ]
]; //multidimensional array or 3D array

foreach ($data as $group) {
    foreach ($group as $person) {
        echo $person["name"] . " - " . $person["age"] . "<br>";//print name and age
    }
}


echo addcslashes("Welcome Home alex Wizzp", "a..z");


function sayHello() {
 return "Hello, World!";
}
sayHello();
echo sayHello();


//function with parameters
function addNumbers($a, $b) {
   echo $a + $b;
}
addNumbers(5,4); 


function addNumbers($a, $b) { //function with parameters and return value
    $sum = $a + $b;
    return $sum;
}
echo addNumbers(5,4);

function adultCheck($age) {
    if ($age >= 18) {
        return "You are an adult.";
    } else {
        return "You are not an adult.";
    }
}   

echo adultCheck(30);

function factorial($n) {
 if ($n <= 1) {
 return 1;
 } else {
 return $n * factorial($n - 1);
 }
}
echo factorial(5);

$fruits =array("banana","apple");
array_push($fruits,"grape");
foreach($fruits as $fruit){
    echo $fruit;
    echo "<br>";
}

$message ="PHP Programming";
echo strlen ($message);

$student =array ("banana","apple","orange");


foreach($student as $value){
    echo $value;
    echo "<br>";
}

$name = "alex";
echo str_ireplace("al","tech",$name);
$number =10;
printf("The number is: %d",$number);*

$num = false;
Echo gettype($num); //prints the type of variable
echo "<br>";

var_dump($num); //prints detailed information about the variable
echo "<br>";
settype($num, "integer"); //change the type of variable
Echo gettype($num); //prints the new type of variable

$country =["rwanda","burundi","uganda","kenya"];
array_push($country,"tanzania");
print_r($country); //print the array in a human-readable format
echo "<br>";
foreach($country as $value){
    echo $value;
    echo "<br>";
}
$numbers = [1, 2, 3, 4, 5];
$name = ["alex", "wizzp", "john", "doe", "jane"];
$result = array_replace($name, $numbers); // Assignment operator
print_r($result);



echo $a + $b."<br>"; 
echo $a - $b."<br>"; 
echo $a * $b."<br>"; 
echo $a / $b."<br>";
echo $a % $b; //modulus operator
$a = 5;
$b = 5;
var_dump($a == $b);  // true  (type juggling)
var_dump($a === $b); // false (strict)

var_dump(10 < 20);   // true
var_dump(10 >= 20);  // false
$text = "Php programming";   
echo "Welcome to " . ucwords($text) . "!";
$score = 95;
printf("Using printf: Your score is :%d", $score);
$val = 123.45;
echo "Using var_dump:<br>";
var_dump($val);

$a = 10;
$b = "10";   // string, so you can see the difference with ===

// Greater than
echo "\$a > \$b : ";
var_dump($a > $b);

$marks = 51;


if($marks >100 || $marks <0){
    echo "Invalid marks";
}
elseif($marks >= 80){
    echo "Grade A";
}
elseif($marks >= 70){
    echo "Grade B";
}
elseif($marks >= 60){
    echo "Grade C";
}
elseif($marks >= 50){
    echo "Grade D";
}
else{
    echo "Fail";
}
$name = "hello world";
$result =strtoupper($name);
echo $result;
$fruit =["apple","banana"];
array_push($fruit,"grape");
foreach ($fruit as $fruits){
    echo $fruits."<br>";
}
$message ="PHP Programming";
echo strlen ($message);


?>