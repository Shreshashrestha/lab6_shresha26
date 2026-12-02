<?php
/*Write a PHP program to upload a CV. Allow only PDF and DOC/DOCX files and
restrict the maximum file size to 1 MB. Validate the uploaded file before storing it on the
server.*/
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $file = $_FILES['cv'];
    $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    $maxSize = 1 * 1024 * 1024; // 1 MB

    if ($file['error'] === UPLOAD_ERR_OK) {
        if (in_array($file['type'], $allowedTypes)) {
            if ($file['size'] <= $maxSize) {
                $uploadDir = 'uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $destination = $uploadDir . basename($file['name']);
                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    echo "File uploaded successfully.";
                } else {
                    echo "Error moving the uploaded file.";
                }
            } else {
                echo "File size exceeds the maximum limit of 1 MB.";
            }
        } else {
            echo "Invalid file type. Only PDF and DOC/DOCX files are allowed.";
        }
    } else {
        echo "Error uploading file. Error code: " . $file['error'];
    }
}

?>
<form action="" method="post" enctype="multipart/form-data">
    <label for="cv">Upload your CV (PDF or DOC/DOCX, max 1 MB):</label><br>
    <input type="file" name="cv" id="cv" required><br><br>
    <input type="submit" value="Upload">
</form>