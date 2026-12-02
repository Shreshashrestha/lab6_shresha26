<?php
/*Write a PHP program to upload a profile image. Allow only PNG and JPEG/JPG files
and restrict the maximum file size to 500 KB. Validate the uploaded file before storing it on the server.*/
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $file = $_FILES['profile_image'];
    $allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
    $maxSize = 500 * 1024; // 500 KB

    if ($file['error'] === UPLOAD_ERR_OK) {
        if (in_array($file['type'], $allowedTypes)) {
            if ($file['size'] <= $maxSize) {
                $uploadDir = 'uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $destination = $uploadDir . basename($file['name']);
                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    echo "Profile image uploaded successfully.";
                } else {
                    echo "Error moving the uploaded file.";
                }
            } else {
                echo "File size exceeds the maximum limit of 500 KB.";
            }
        } else {
            echo "Invalid file type. Only PNG and JPEG/JPG files are allowed.";
        }
    } else {
        echo "Error uploading file. Error code: " . $file['error'];
    }
}
?>
<form action="" method="post" enctype="multipart/form-data">
    <label for="profile_image">Upload your profile image (PNG or JPEG/JPG, max 500 KB):</label><br>
    <input type="file" name="profile_image" id="profile_image" required><br><br>
    <input type="submit" value="Upload">
</form>