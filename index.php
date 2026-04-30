
<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Image Upload Application</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Upload Your Image</h1>

        <?php
        if(isset($_SESSION['message'])) {
            echo "<p class='message'>" . $_SESSION['message'] . "</p>";
            unset($_SESSION['message']);
        }
        ?>

        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="image" required>
            <button type="submit" name="submit">Upload Image</button>
        </form>

        <a href="gallery.php">View Gallery</a>
    </div>
</body>
</html>
