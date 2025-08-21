<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #343a40; 
            background-image: url("image.png");
            background-size: cover;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            color: #fff; 
            margin-bottom: 20px;
        }

        .nav-links {
            margin-bottom: 20px;
        }

        .nav-links a {
            text-decoration: none;
            color: white; 
            font-weight: 500;
            margin-right: 10px;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: white; 
        }

        .form-container {
            background-color: #fff; 
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
            margin-bottom: 20px;
            width: 400px;
            transition: transform 0.3s ease; 
        }

        .form-container:hover {
            transform: translateY(-5px); 
        }

        .form-container label {
            display: block;
            margin-bottom: 8px;
            color: #555; 
        }

        .form-container input[type="number"] {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ced4da; 
            border-radius: 3px;
        }

        .form-container input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #007bff; 
            color: #fff; 
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .form-container input[type="submit"]:hover {
            background-color: #0056b3; 
        }
    </style>
</head>
<body>
    <h1>Money Management System</h1>
    
    <?php
    require_once "config.php";
    ?>
    <div class="nav-links">
        <a href="create1.php">Create Record</a>
        <br>
        <a href="info.php">View All Details</a>
    </div>
    <form action="changecash1.php" method="get" class="form-container">
        <label for="give-cash-id">GIVE CASH:</label>
        <input type="number" id="give-cash-id" name="id" placeholder="Enter Identity" required>
        <input type="submit" value="Search Identity">
    </form>

    <form action="changecash.php" method="get" class="form-container">
        <label for="add-receive-id">RECEIVE CASH:</label>
        <input type="number" id="add-receive-id" name="id" placeholder="Enter Identity" required>
        <input type="submit" value="Search Identity">
    </form>

    <form action="viewcoustmer.php" method="post" class="form-container">
        <label for="current-record-id">RECORD:</label>
        <input type="number" id="current-record-id" name="id" placeholder="Enter Identity" required>
        <input type="submit" value="Search Identity">
    </form>

</body>
</html>
