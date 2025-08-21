<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Records</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 18px;
            min-width: 400px;
            background-color: #ffffff;
        }
        table th, table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        table th {
            background-color: #f2f2f2;
            color: #333;
        }
        table tr {
            border-bottom: 1px solid #ddd;
        }
        table tr:nth-of-type(even) {
            background-color: #f9f9f9;
        }
        table tr:last-of-type {
            border-bottom: 2px solid #009879;
        }
        table tr:hover {
            background-color: #f1f1f1;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            text-decoration: none;
            color: #ffffff;
            background-color: #009879;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .back-link:hover {
            background-color: #007f67;
        }
    </style>
</head>
<body>
    <?php
    require_once "config.php";
    $sql = "SELECT * FROM customer";

    if ($result = mysqli_query($link, $sql)) {
        $numbersort = array();
        $namesort = array();
        $idsort = array();
        if (mysqli_num_rows($result) > 0) {
            echo '<table>';
            echo "<thead>";
            echo "<tr>";
            echo "<th>Sr No.</th>";
            echo "<th>Id</th>";
            echo "<th>Name</th>";
            echo "<th>Number</th>";
            echo "<th>Operation</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
            $sr = 1;
            $index = 0;
            while ($row = mysqli_fetch_array($result)) {
                $namesort[$index] = $row['name'];
                $idsort[$index] = $row['id'];
                $numbersort[$index] = $row['number'];
                $index++;
            }
            for ($i = 0; $i < mysqli_num_rows($result) - 1; $i++) {
                for ($j = 0; $j < mysqli_num_rows($result) - $i - 1; $j++) {
                    if (strcasecmp($namesort[$j], $namesort[$j + 1]) > 0) {
                        $temp = $namesort[$j];
                        $namesort[$j] = $namesort[$j + 1];
                        $namesort[$j + 1] = $temp;

                        $temp = $idsort[$j];
                        $idsort[$j] = $idsort[$j + 1];
                        $idsort[$j + 1] = $temp;

                        $temp = $numbersort[$j];
                        $numbersort[$j] = $numbersort[$j + 1];
                        $numbersort[$j + 1] = $temp;
                    }
                }
            }
            $index = 0;
            for ($i = 0; $i < mysqli_num_rows($result); $i++) {
                echo "<tr>";
                echo "<td>" . $sr . "</td>";
                echo "<td>" . $idsort[$index] . "</td>";
                echo "<td>" . $namesort[$index] . "</td>";
                echo "<td>" . $numbersort[$index] . "</td>";
                echo "<td>";
                echo "<a href='update.php?id=" . $idsort[$index] . "'>Update Record</a>";
                echo "&nbsp;&nbsp;";
                echo "</td>";
                echo "</tr>";
                $sr++;
                $index++;
            }
            echo "</tbody>";
            echo "</table>";
            echo "<a class='back-link' href='home.php'>Back</a>";
            mysqli_free_result($result);
        } else {
            echo '<em>No records were found.</em>';
        }
    } else {
        echo "Oops! Something went wrong. Please try again later.";
    }

    mysqli_close($link);
    ?>
</body>
</html>
