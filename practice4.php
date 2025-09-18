<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $size = intval($_POST["size"]);

    if ($size > 0) {
        echo "<h2>Multiplication Table of size $size × $size</h2>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>";


        echo "<tr><th></th>";
        for ($i = 1; $i <= $size; $i++) {
            echo "<th>$i</th>";
        }
        echo "</tr>";


        for ($row = 1; $row <= $size; $row++) {
            echo "<tr>";
            echo "<th>$row</th>"; // Row header
            for ($col = 1; $col <= $size; $col++) {
                echo "<td>" . ($row * $col) . "</td>";
            }
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "Please enter a positive integer.";
    }
}
?>

