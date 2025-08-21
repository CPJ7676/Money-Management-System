
<?php
// Include config file
require_once "config.php";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["receivecash"]) && !empty($_POST["receivecash"])) {
        $id = $_POST["id"];
        $input_receivecash = trim($_POST["receivecash"]);
        $input_addcash=0;
        $date=date('Y-m-d');
        $bid = 0;
        $sql = "INSERT INTO  record ( id,Date,addcash,receivecash,bid ) VALUES (?,?,?,?,?)";


        if ($stmt = mysqli_prepare($link, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "isiii", $id,$date,$input_addcash,$input_receivecash,$bid);
           
            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Records updated successfully. Redirect to index page
                header("location: home.php");
                exit();
            } else {
                echo "Something went wrong. Please try again later.";
            }
        }
        else {
                 echo "Buy cash value is required.";
        }

     }
}

// Close connection
mysqli_close($link);
?>