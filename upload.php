
<?php
session_start();

$target_dir = "uploads/";

if(isset($_POST['submit'])) {
    $file_name = basename($_FILES['image']['name']);
    $target_file = $target_dir . time() . "_" . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    $max_size = 2 * 1024 * 1024; // 2MB

    // Check file type
    if(!in_array($imageFileType, $allowed_types)) {
        $_SESSION['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
        header("Location: index.php");
        exit();
    }

    // Check file size
    if($_FILES['image']['size'] > $max_size) {
        $_SESSION['message'] = "File size must be less than 2MB.";
        header("Location: index.php");
        exit();
    }

    // Check upload errors
    if($_FILES['image']['error'] !== 0) {
        $_SESSION['message'] = "Error uploading file.";
        header("Location: index.php");
        exit();
    }

    // Move uploaded file
    if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        $_SESSION['uploads'][] = $target_file;
        $_SESSION['message'] = "Image uploaded successfully!";
    } else {
        $_SESSION['message'] = "Failed to upload image.";
    }

    header("Location: index.php");
    exit();
}
?>