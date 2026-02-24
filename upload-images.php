<?php
// Database connection
$db = new mysqli('localhost', 'root', '', 'hrm');

// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

// Helper function to upload images
function uploadImage($file, $folder) {
    $filename = basename($file['name']);
    $imageFileType = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    $allowed_extensions = ['jpg', 'jpeg', 'png'];
    
    if (in_array($imageFileType, $allowed_extensions)) {
        $newFileName = uniqid() . '.' . $imageFileType;
        $uploadPath = $folder . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return $newFileName;
        } else {
            echo "Error uploading: " . $file['name'] . "<br/>";
            return false;
        }
    } else {
        echo "Invalid file type for: " . $file['name'] . "<br/>";
        return false;
    }
}

// Handle image uploads
if (isset($_POST['save']))  {
    $photo = uploadImage($_FILES['image'], 'assets/eimg/');
    $aadhar = uploadImage($_FILES['aadhar_image'], 'assets/aadhar/');
    $pan = uploadImage($_FILES['pan_image'], 'assets/pan/');

       $sql = "INSERT INTO docum (photo, aadhar_image, pan_image, uploaded_at) 
                VALUES ('$photo', '$aadhar', '$pan', NOW())";

}
?>
