<?php
$targetDir = '/var/www/html/'; // Apache root
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['project'])) {
    $fileTmp = $_FILES['project']['tmp_name'];
    $fileName = basename($_FILES['project']['name']);
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($ext, ['zip', 'jar'])) {
        $message = "Only ZIP or JAR archives are allowed!";
    } else {
        $extractPath = $targetDir . pathinfo($fileName, PATHINFO_FILENAME);

        if (!file_exists($extractPath)) {
            mkdir($extractPath, 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($fileTmp) === TRUE) {
            $zip->extractTo($extractPath);
            $zip->close();

            // Set proper permissions for Apache
            chmod($extractPath, 0755);
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($extractPath),
                RecursiveIteratorIterator::SELF_FIRST
            );
            foreach ($iterator as $item) {
                if ($item->isDir()) {
                    chmod($item, 0755);
                } else {
                    chmod($item, 0644);
                }
            }

            $message = "Project uploaded and extracted successfully!";
        } else {
            $message = "Failed to open the archive.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload Project</title>
<style>
    body { font-family: Arial, sans-serif; padding: 2rem; background: #f4f4f9; }
    form { max-width: 500px; margin: 2rem auto; background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    input[type="file"] { display: block; margin-bottom: 1rem; }
    input[type="submit"] { background: #0077cc; color: white; border: none; padding: 0.5rem 1rem; border-radius: 5px; cursor: pointer; }
    .message { text-align: center; margin-bottom: 1rem; color: green; }
</style>
</head>
<body>
<?php if($message): ?>
    <p class="message"><?php echo $message; ?></p>
<?php endif; ?>
<form action="" method="POST" enctype="multipart/form-data">
    <h2>Upload Project (ZIP or JAR)</h2>
    <input type="file" name="project" required>
    <input type="submit" value="Upload">
</form>
</body>
</html>
