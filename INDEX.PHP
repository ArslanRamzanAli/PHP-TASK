    <?php

// PART A 1


$num1 = "42";
$num2 = "3.14";

$intNum = (int)$num1;
$floatNum = (float)$num2;

$sum = $intNum + $floatNum;

echo "Integer: " . $intNum . "<br>";
echo "Float: " . $floatNum . "<br>";
echo "Sum: " . $sum . "<br><br>";



// PART A 2

$value = "25abc";

$result = (int)$value;

echo "Original Value: " . $value . "<br>";
echo "After Casting to Integer: " . $result . "<br><br>";









// PART A 3


function convertAndSum(array $items)
{
    $total = 0;

    foreach ($items as $item)
    {
        if (strpos($item, ".") !== false)
        {
            $total += (float)$item;
        }
        else
        {
            $total += (int)$item;
        }
    }

    return $total;
}

$numbers = ["10", "20.5", "5"];

echo "Total Sum: " . convertAndSum($numbers) . "<br><br>";





// PART A 4

$string = "20";
$boolean = true;
$float = 5.5;

$result = $string + $boolean + $float;

echo "Result: " . $result . "<br><br>";



// PART A 5




function sanitizeFormInput(array $data)
{
    return [
        "name" => $data["name"],
        "age" => (int)$data["age"],
        "price" => (float)$data["price"],
        "subscribed" => (bool)$data["subscribed"]
    ];
}

$formData = [
    "name" => "Hunaid",
    "age" => "21",
    "price" => "199.99",
    "subscribed" => "1"
];

$result = sanitizeFormInput($formData);

print_r($result) . "<br><br>";

?>