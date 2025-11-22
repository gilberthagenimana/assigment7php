<?php
require_once __DIR__ . '/auth.php';

// Note: this file previously created its own DB connection. The
// application-wide connection is provided by `config.php` included
// via `auth.php`. If you need a separate DB, re-add the connection
// below (but avoid duplicating `$conn`).
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="">
        <label for="firstname">First Name:</label>
        <input type="text" id="firstname" name="firstname">
        <br><br>

        <label for="lastname">Last Name:</label>
        <input type="text" id="lastname" name="lastname">
        <br><br>

        <input type="submit" value="submit" id="submit" name="submit">
    </form>
</body>
</html>
<?php
if (isset($_POST['submit'])) {

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];

    // FIXED QUERY (add quotes)
    $insertQuery = "INSERT INTO details (firstname, lastname) 
                    VALUES ('$firstname', '$lastname')";

                    if(mysqli_query($conn, $insertQuery)){ 
                        echo "<script>alert('Data inserted successfully');</script>";
                    } else {
                   echo "subiramo musaza";
               }
            }
?>
