<!DOCTYPE html>
<html>
<head>
    <title>Documents</title>
</head>
<body>
    <h2>Sort Program</h2>

    <form method="post" action="">
        <label>Enter numbers</label><br>
        <input type="text" name="numbers" placeholder="e.g. 9,2,7,4,3" required><br><br>

        <label>Choose order:</label><br>
        <select name="order">
            <option value="asc">Ascending</option>
            <option value="desc">Descending</option>
        </select><br><br>

        <input type="submit" name="submit" value="Sort">
    </form>

    <?php
    function bubbleSort($arr, $order) {
        $n = count($arr);
        $swaps = 0;

        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                $condition = ($order == "asc") ? ($arr[$j] > $arr[$j + 1]) : ($arr[$j] < $arr[$j + 1]);

                if ($condition) {
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $temp;
                    $swaps++;
                }
            }
        }

        return array("sortedArray" => $arr, "swapCount" => $swaps);
    }

    if (isset($_POST['submit'])) {
        $numbers = $_POST['numbers'];
        $order = $_POST['order'];

        $arr = array_map('intval', explode(',', str_replace(' ', '', $numbers)));

        echo "<h3>Results:</h3>";
        echo "Original Array: [" . implode(", ", $arr) . "]<br>";

        $result = bubbleSort($arr, $order);

        echo "Sorted ($order): [" . implode(", ", $result['sortedArray']) . "]<br>";
        echo "Total Swaps: " . $result['swapCount'] . "<br>";
    }
    ?>
</body>
</html>
