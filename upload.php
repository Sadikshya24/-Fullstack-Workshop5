<?php
include 'header.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (!isset($_FILES['portfolio'])) {
            throw new Exception("No file uploaded.");
        }

        $file = $_FILES['portfolio'];
        $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];

        if (!in_array($file['type'], $allowedTypes)) {
            throw new Exception("Invalid file type.");
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            throw new Exception("File size exceeds 2MB.");
        }

        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = strtolower(str_replace(' ', '_', pathinfo($file['name'], PATHINFO_FILENAME)));
        $newFileName = $newName . '_' . time() . '.' . $extension;

        if (!move_uploaded_file($file['tmp_name'], 'uploads/' . $newFileName)) {
            throw new Exception("File upload failed.");
        }

        $success = "File uploaded successfully!";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<h3>Upload Portfolio</h3>

<?php if ($error): ?>
    <p style="color:red"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green"><?php echo $success; ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="portfolio" required><br><br>
    <button type="submit">Upload</button>
</form>

<?php include 'footer.php'; ?>
