<?php
// Connect to your database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mylaw";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['forgot_password'])) 
{
    $email = $_POST['dr_email'];

    // Check if email exists in your database
    $sql = "SELECT * FROM lawyer WHERE dr_email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Generate a random password or a password reset link and send it to the user's email
        // For simplicity, let's assume we're generating a random password
        $new_password = generateRandomPassword();

        // Update the password in the database
        $update_sql = "UPDATE lawyer SET u_pass = '$new_password' WHERE dr_email = '$email'";
        if ($conn->query($update_sql) === TRUE) {
            echo "Password updated successfully. Your new password is: $new_password";
        } else {
            echo "Error updating password: " . $conn->error;
        }
    } else {
        echo "Email not found in our database!";
    }
}

function generateRandomPassword($length = 8) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $password;
}
?>