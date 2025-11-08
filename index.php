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
    h1 {
      text-align: center;
      margin-bottom: 2rem;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 1rem;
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
        if (is_dir("$dir/$item")) {
          echo "
            <div class='card'>
              <a href='/$item/'>$item</a>
            </div>
          ";
        }
      }
    ?>
  </div>
</body>
</html>
