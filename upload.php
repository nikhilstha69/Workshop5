<?php
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!isset($_FILES['portfolio'])) {
            throw new Exception("No file uploaded.");
        }

        $file = $_FILES['portfolio'];
        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
        $maxSize = 2 * 1024 * 1024;

        if ($file['error'] !== 0) {
            throw new Exception("Upload error.");
        }

        if ($file['size'] > $maxSize) {
            throw new Exception("File exceeds 2MB.");
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            throw new Exception("Invalid file type.");
        }

        // Rename file
        $newName = "portfolio_" . time() . "." . $ext;
        $destination = "uploads/" . $newName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new Exception("Failed to save file.");
        }

        echo "<p style='color:green;'>File uploaded successfully.</p>";

    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<form method="post" enctype="multipart/form-data">
    <label>Upload Portfolio (PDF, JPG, PNG - Max 2MB):</label><br>
    <input type="file" name="portfolio"><br><br>
    <button type="submit">Upload</button>
</form>

<?php include 'includes/footer.php'; ?>
