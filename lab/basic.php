
<?php





//1
echo "Question number 1:";
echo"<br>";
$length = 10;
$width = 5;

$area = $length * $width;
$perimeter = 2 * ($length + $width);

echo "Length = $length <br>";
echo "Width = $width <br>";
echo "Area = $area <br>";
echo "Perimeter = $perimeter";
echo"<br>";
echo"<br>";

echo "Question number 2:";
echo"<br>";
$amount = 2000;

$vat = $amount * 0.15;

echo "Amount = $amount <br>";
echo "VAT (15%) = $vat";

echo"<br>";
echo"<br>";

echo "Question number 3:";
echo"<br>";
$number = 25;

echo ($number % 2 == 0) ? "$number is Even" : "$number is Odd";

echo"<br>";
echo"<br>";


echo "Question number 4:";
echo"<br>";

$a = 15;
$b = 30;
$c = 20;

if ($a >= $b && $a >= $c)
{
    echo "$a is the Largest";
}
elseif ($b >= $a && $b >= $c)
{
    echo "$b is the Largest";
}
else
{
    echo "$c is the Largest";
}


echo"<br>";
echo"<br>";

echo "Question number 5:";
echo"<br>";

for($i = 10; $i <= 100; $i++)
{
    if($i % 2 != 0)
    {
        echo $i . " ";
    }
}
echo"<br>";
echo"<br>";

echo "Question number 6:";
echo"<br>";

$numbers = array(10, 20, 30, 40, 50);
$search = 30;
$found = false;

for($i = 0; $i < count($numbers); $i++)
{
    if($numbers[$i] == $search)
    {
        $found = true;
        break;
    }
}

if($found)
{
    echo "$search Found in the array.";
}
else
{
    echo "$search Not Found in the array.";
}
echo"<br>";
echo"<br>";

echo "Question number 7(a):";
echo"<br>";

for($i = 1; $i <= 3; $i++)
{
    for($j = 1; $j <= $i; $j++)
    {
        echo "*";
    }
    echo "<br>";
}
echo"<br>";
echo"<br>";

echo "Question number 7(b):";
echo"<br>";

for($i = 3; $i >= 1; $i--)
{
    for($j = 1; $j <= $i; $j++)
    {
        echo $j;
    }
    echo "<br>";
}
echo"<br>";
echo"<br>";

echo "Question number 7(c):";
echo"<br>";

$ch='A';
for($i = 1; $i <= 3; $i++)
{
    for($j = 1; $j <= $i; $j++)
    {
        echo $ch;
        $ch++;
    }
    echo "<br>";
}
echo"<br>";
echo"<br>";










?>