<?php
/*47. Design an HTML registration form and develop a PHP program to process and validate
the submitted data using server-side validation. The form should contain:
• Name
• Address
• Username
• Email
• Password
• Website
• Phone
• Gender
• Course
Apply appropriate validation rules for each field, including regular expressions where
necessary. Display suitable error messages for invalid input and a success message when all
data is valid.*/
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $address = trim($_POST["address"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $website = trim($_POST["website"]);
    $phone = trim($_POST["phone"]);
    $gender = $_POST["gender"] ?? '';
    $course = $_POST["course"] ?? '';

    // Validation
    $errors = [];

    if (empty($name) || !preg_match("/^[a-zA-Z ]+$/", $name)) {
        $errors[] = "Please enter a valid name (letters and spaces only).";
    }
    if (empty($address)) {
        $errors[] = "Please enter your address.";
    }
    if (empty($username) || !preg_match("/^[a-zA-Z0-9_]{5,20}$/", $username)) {
        $errors[] = "Please enter a valid username (5-20 characters, letters, numbers, underscores).";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Please enter a password with at least 6 characters.";
    }
    if (!empty($website) && !filter_var($website, FILTER_VALIDATE_URL)) {
        $errors[] = "Please enter a valid website URL.";
    }
    if (empty($phone) || !preg_match("/^\d{10}$/", $phone)) {
        $errors[] = "Please enter a valid 10-digit phone number.";
    }
    if (empty($gender)) {
        $errors[] = "Please select your gender.";
    }
    if (empty($course)) {
        $errors[] = "Please select a course.";
    }
}

?>
<form action="" method="post">
    Name: <input type="text" name="name" value="<?= htmlspecialchars($name ?? '') ?>"><br>
    Address: <input type="text" name="address" value="<?= htmlspecialchars($address ?? '') ?>"><br>
    Username: <input type="text" name="username" value="<?= htmlspecialchars($username ?? '') ?>"><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>"><br>
    Password: <input type="password" name="password"><br>
    Website: <input type="url" name="website" value="<?= htmlspecialchars($website ?? '') ?>"><br>
    Phone: <input type="text" name="phone" value="<?= htmlspecialchars($phone ?? '') ?>"><br>
    Gender:
    <input type="radio" name="gender" value="Male" <?= (isset($gender) && $gender == 'Male') ? 'checked' : '' ?>> Male
    <input type="radio" name="gender" value="Female" <?= (isset($gender) && $gender == 'Female') ? 'checked' : '' ?>> Female<br>
    Course:
    <select name="course">
        <option value="">Select a course</option>
        <option value="PHP" <?= (isset($course) && $course == 'PHP') ? 'selected' : '' ?>>PHP</option>
        <option value="JavaScript" <?= (isset($course) && $course == 'JavaScript') ? 'selected' : '' ?>>JavaScript</option>
        <option value="Python" <?= (isset($course) && $course == 'Python') ? 'selected' : '' ?>>Python</option>
    </select><br><br>
    <input type="submit" value="Register">