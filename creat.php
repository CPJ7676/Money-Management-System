<?php
require_once "config.php";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $input_name = trim($_POST["name"]);
    $name = $input_name;

    $input_number = trim($_POST["number"]);
    $number = $input_number;

    // Prepare an insert statement
    $sql = "INSERT INTO customer (name, number) VALUES (?, ?)";

    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "ss", $param_name, $param_number);
        // Set parameters
        $param_name = $name;
        $param_number = $number;

        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            // Records created successfully.
        } else {
            echo "Something went wrong. Please try again later.";
        }
    }

    // Retrieve the newly inserted record
    $sql2 = "SELECT * FROM customer WHERE name=? AND number=?";
    $id = 0;
    if ($stmt2 = mysqli_prepare($link, $sql2)) {
        mysqli_stmt_bind_param($stmt2, "ss", $name, $number);

        if (mysqli_stmt_execute($stmt2)) {
            $result = mysqli_stmt_get_result($stmt2);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                $id = $row["id"];
            } else {
                header("location: error.php");
            }
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
    }

    mysqli_stmt_close($stmt2);
    mysqli_stmt_close($stmt);
    mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Form</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 400px;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        .result h3, .result h2 {
            margin: 10px 0;
            color: #555;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #6200ea;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .back-link:hover {
            background-color: #3700b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Customer Form</h2>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($id)) {
            echo "<div class='result'><h1>Your Identity Number Is : $id</h1> <h2>Name: $name</h2> <h2>Number: $number</h2></div>";
            echo "<a class='back-link' href='home.php'>Back</a>";
        }
        ?>
    </div>
</body>
</html>
