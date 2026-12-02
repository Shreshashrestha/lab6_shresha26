<?php
/*Write a PHP program to create and validate a user registration form. Validate the
username, email address, date of birth, and phone number before storing the user's
information.    */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $dob = trim($_POST["dob"]);
    $phone = trim($_POST["phone"]);

    // Validation
    $errors = [];

    if (empty($username) || !preg_match("/^[a-zA-Z0-9_]{5,20}$/", $username)) {
        $errors[] = "Please enter a valid username (5-20 characters, letters, numbers, underscores).";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (empty($dob) || !preg_match("/^\d{4}-\d{2}-\d{2}$/", $dob)) {
        $errors[] = "Please enter a valid date of birth in YYYY-MM-DD format.";
    }
    if (empty($phone) || !preg_match("/^\d{10}$/", $phone)) {
        $errors[] = "Please enter a valid 10-digit phone number.";
    }

    if (empty($errors)) {
        echo "Registration successful!";
        // Here you can add code to store the user's information in a database or file.
    } else {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
}
?>
<form action="" method="post">
    <label for="username">Username:</label><br>
    <input type="text" name="username" id="username" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" name="email" id="email" required><br><br>

    <label for="dob">Date of Birth (YYYY-MM-DD):</label><br>
    <input type="date" name="dob" id="dob" required><br><br>

    <label for="phone">Phone Number:</label><br>
    <input type="text" name="phone" id="phone" required><br><br>

    <input type="submit" value="Register">
</form>