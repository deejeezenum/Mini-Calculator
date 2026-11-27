
<!DOCTYPE html>
<html>
<head>
    <title>Boholano Business Helper Calculator</title>
</head>

<body>

<div class="container">

    <h2>Boholano Business Helper</h2>

    <p class="description">
        Simple Calculator for Local Businesses
    </p>

    <form method="POST">

        <label>First Number:</label>
        <input type="number" name="num1" step="any" required>

        <label>Second Number:</label>
        <input type="number" name="num2" step="any" required>

        <label>Select Operation:</label>
        <select name="operation">
            <option value="add">Add</option>
            <option value="subtract">Subtract</option>
            <option value="multiply">Multiply</option>
            <option value="divide">Divide</option>
        </select>

        <label>Business Type:</label>

        <div class="business">
            <input type="radio" name="business" value="Merkado de Tubigon" required>
            Merkado de Tubigon<br>

            <input type="radio" name="business" value="Canteen ni Goy">
            Canteen ni Goy<br>

            <input type="radio" name="business" value="Hulyo Sari-sari Store">
            Hulyo Sari-sari Store
        </div>

        <input type="submit" name="calculate" value="Calculate">

    </form>

    <?php

    if (isset($_POST['calculate'])) {

        $num1 = (float) $_POST['num1'];
        $num2 = (float) $_POST['num2'];

        $operation = $_POST['operation'];
        $business = $_POST['business'];

        if ($operation == "add") {

            $result = $num1 + $num2;

        } elseif ($operation == "subtract") {

            $result = $num1 - $num2;

        } elseif ($operation == "multiply") {

            $result = $num1 * $num2;

        } elseif ($operation == "divide") {

            if ($num2 == 0) {

                echo "<div class='result'>";
                echo "Cannot divide by zero!";
                echo "</div>";

            } else {

                $result = $num1 / $num2;

            }
        }

        if ($operation != "divide" || $num2 != 0) {

            echo "<div class='result'>";
            echo "<h3>Calculation Result:</h3>";

            if ($business == "Merkado de Tubigon") {

                echo "Ang total para sa imong palit: ₱" . $result;

            } elseif ($business == "Canteen ni Goy") {

                echo "Total para sa imong order: ₱" . $result;

            } elseif ($business == "Hulyo Sari-sari Store") {

                if ($operation == "subtract") {

                    echo "Ang sukli gikan sa ₱" . $num1 . ": ₱" . $result;

                } else {

                    echo "Total sa imong palit: ₱" . $result;

                }
            }

            echo "</div>";

        }

    }

    ?>

    <p class="footer">
        Boholano Business Helper Calculator | DC 202
    </p>

</div>

</body>
</html>
