<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Image Gallery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Uploaded Image Gallery</h1>
        <a href="index.php">Upload More Images</a>

        <div class="gallery">
            <?php
            if(isset($_SESSION['uploads']) && count($_SESSION['uploads']) > 0) {
                foreach($_SESSION['uploads'] as $image) {
                    echo "<div class='gallery-item'>";
                    echo "<img src='$image' alt='Uploaded Image'>";
                    echo "</div>";
                }
            } else {
                echo "<p>No images uploaded yet.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>