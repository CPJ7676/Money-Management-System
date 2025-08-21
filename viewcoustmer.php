<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h3 {
            color: #333;
        }
        h2 {
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .back-link, .reset-button {
            display: inline-block;
            padding: 10px 15px;
            color: #fff;
            background-color: #007BFF;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .reset-button {
            background-color: #DC3545;
        }
        .back-link:hover, .reset-button:hover {
            background-color: #0056b3;
        }
        .reset-button:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST["id"]) && !empty($_POST["id"])) {
                $id = $_POST["id"];
                
                // Include config file
                require_once "config.php";

                // Prepare a select statement
                $sql = "SELECT * FROM customer WHERE id = ? ";
                if ($stmt = mysqli_prepare($link, $sql)) {
                    // Bind variables to the prepared statement as parameters
                    mysqli_stmt_bind_param($stmt, "i", $param_id);
                    // Set parameters
                    $param_id = $id;

                    // Attempt to execute the prepared statement
                    if (mysqli_stmt_execute($stmt)) {
                        $result = mysqli_stmt_get_result($stmt);
                        if (mysqli_num_rows($result) == 1) {
                            /* Fetch result row as an associative array. */
                            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                            // Retrieve individual field value
                            $name = $row["name"];
                            $number = $row["number"];
                        } else {
                            // URL doesn't contain valid id parameter. Redirect to error page
                            header("location: error.php");
                            exit();
                        }
                    } else {
                        echo "Oops! Something went wrong. Please try again later.";
                    }
                }
                // Close statement
                mysqli_stmt_close($stmt);

                echo "<h1>ID: $id</h1>";
                echo "<h2>Name: $name</h2>";
                echo "<h2>Number: $number</h2>";
                $bid =0;
                // Attempt select query execution
                $sql = "SELECT * FROM record WHERE id = $id AND bid = $bid";
                $give_total = 0;
                $receive_total = 0;
                if ($result = mysqli_query($link, $sql)) {
                    if (mysqli_num_rows($result) > 0) {
                        echo '<table>';
                        echo "<thead>";
                        echo "<tr>";
                        echo "<th>Sr No.</th>";
                        echo "<th>Give cash</th>";
                        echo "<th>Receive cash</th>";
                        echo "<th>Date</th>";
                        echo "</tr>";
                        echo "</thead>";
                        echo "<tbody>";
                        $sr = 1;
                        while ($row = mysqli_fetch_array($result)) {
                            echo "<tr>";
                            echo "<td>" . $sr . "</td>";
                            echo "<td>" . $row['addcash'] . "</td>";
                            echo "<td>" . $row['receivecash'] . "</td>";
                            echo "<td>" . $row['Date'] . "</td>";
                            echo "</tr>";
                            $give_total += $row['addcash'];
                            $receive_total += $row['receivecash'];
                            $sr++;
                        }
                        echo "</tbody>";
                        echo "</table>";
                        echo "<br><a class='back-link' href='home.php'>Back</a>";
                        // Free result set
                        mysqli_free_result($result);
                    } else {
                        echo '<em>No records were found.</em>';
                    }
                } else {
                    echo "Oops! Something went wrong. Please try again later.";
                }
                // Close connection
                mysqli_close($link);
            }
        }
        ?>
       <p><b>Give Cash</b> = <?php echo $give_total; ?></p>
       <p><b>Receive Cash</b> = <?php echo $receive_total; ?></p>

        <form action="reset.php" method="get">
            <input type="hidden" name="id" value="<?php echo $id; ?>"/>
            <input class="reset-button" type="submit" value="DELETE RECORD">
        </form>
    </div>
</body>
</html>
