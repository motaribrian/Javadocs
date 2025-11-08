<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Hosted Projects</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      color: #333;
      margin: 0;
      padding: 2rem;
    }
    h1, h2 {
      text-align: center;
      margin-bottom: 1.5rem;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 1rem;
      margin-bottom: 3rem;
    }
    .card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      padding: 1.5rem;
      text-align: center;
      transition: transform 0.2s;
    }
    .card:hover {
      transform: scale(1.05);
    }
    a {
      text-decoration: none;
      color: #0077cc;
      font-weight: bold;
    }
    form {
      max-width: 500px;
      margin: 0 auto 3rem;
      background: white;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    input[type="file"] {
      display: block;
      margin-bottom: 1rem;
    }
    input[type="submit"] {
      background: #0077cc;
      color: white;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 5px;
      cursor: pointer;
    }
    .message {
      text-align: center;
      margin-bottom: 1rem;
      color: green;
    }
  </style>
</head>
<body>
  <h1>Available Projects</h1>

  <div class="grid">
    <?php
      $dir = '/var/www/html';
      $items = scandir($dir);

      foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        if (is_dir("$dir/$item") && $item !== '.git') {
          echo "
            <div class='card'>
              <a href='/$item/'>$item</a>
            </div>
          ";
        }
      }
    ?>
  </div>

  <?php
    // Handle uploads
    $message = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['project'])) {
        $fileTmp = $_FILES['project']['tmp_name'];
        $fileName = basename($_FILES['project']['name']);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, ['zip', 'jar'])) {
            $message = "Only ZIP or JAR archives are allowed!";
        } else {
            $extractPath = $dir . '/' . pathinfo($fileName, PATHINFO_FILENAME);
            if (!file_exists($extractPath)) {
                mkdir($extractPath, 0755, true);
            }

            $zip = new ZipArchive();
            if ($zip->open($fileTmp) === TRUE) {
                $zip->extractTo($extractPath);
                $zip->close();

                // Set Apache-friendly permissions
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

    if ($message) {
        echo "<p class='message'>$message</p>";
    }
  ?>

  <h2>Upload New Project (ZIP or JAR)</h2>
  <form action="/upload.php" method="POST" enctype="multipart/form-data">
      <input type="file" name="project" required>
      <input type="submit" value="Upload">
  </form>

</body>
</html>
