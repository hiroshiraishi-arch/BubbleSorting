<!DOCTYPE html>
<html>
<head>
    <title>Bubble Sort in PHP</title>
</head>
<body>

<h2>Bubble Sort Program</h2>

<form method="POST">
    <label>Enter numbers (comma-separated):</label><br>
    <input type="text" name="numbers" placeholder="Ex: 9,2,7,4,3" required><br><br>

    <label>Sort Order:</label><br>
    <select name="order">
        <option value="asc">Ascending</option>
        <option value="desc">Descending</option>
    </select><br><br>

    <button type="submit">Sort</button>
</form>

<?php

function bubbleSort($arr, $order) {
    $n = count($arr);
    $swaps = 0;

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {

            $condition = ($order == "asc")
                ? ($arr[$j] > $arr[$j + 1])
                : ($arr[$j] < $arr[$j + 1]);

            if ($condition) {
                
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;

                $swaps++;
            }
        }
    }

    return ["sorted" => $arr, "swaps" => $swaps];
}
?>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    $numbers = explode(",", $_POST["numbers"]);
    $numbers = array_map('intval', $numbers);

    $order = $_POST["order"];

  
    $original = $numbers;

    
    $result = bubbleSort($numbers, $order);

    echo "<h3>Results</h3>";
    echo "Original Array: [" . implode(", ", $original) . "]<br>";
    echo "Sorted ($order): [" . implode(", ", $result['sorted']) . "]<br>";
    echo "Total Swaps: " . $result['swaps'];
}
?>

</body>
</html>
