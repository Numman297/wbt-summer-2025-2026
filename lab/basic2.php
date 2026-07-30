

<?php
//1
echo "Question number 1:";
echo"<br>";
$principal =100;
$rate = 10;
$time=30;
$interest= ($principal*$rate*$time)/100;
echo "principal : $principal<br>";
echo "rate: $rate <br>";
echo "time: $time <br>";
echo "Simple Interest: $interest";
echo"<br>";
echo"<br>";

echo "Question number 2:";
echo"<br>";
$num = 17;
$count = 0;

for ($i = 1; $i <= $num; $i++) {
    if ($num % $i == 0) {
        $count++;
    }
}

if ($count == 2) {
    echo "$num is a Prime Number";
} else {
    echo "$num is Not a Prime Number";
}
echo"<br>";
echo"<br>";

echo "Question number 3:";
echo"<br>";
$num = 5;
$factorial = 1;

for ($i = 1; $i <= $num; $i++) {
    $factorial *= $i;
}

echo "Factorial of $num = $factorial";
echo"<br>";
echo"<br>";


echo "Question number 4:";
echo"<br>";

$numbers = array(10, 20, 30, 40, 50);

$sum = 0;
$count = count($numbers);

for ($i = 0; $i < $count; $i++) {
    $sum += $numbers[$i];
}

$average = $sum / $count;

echo "Sum = $sum <br>";
echo "Average = $average";


echo"<br>";
echo"<br>";

echo "Question number 5:";
echo"<br>";

for ($i = 1; $i <= 4; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $i . " ";
    }
    echo "<br>";
}
?>

















