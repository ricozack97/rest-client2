<?php
include("config/config.php");

$api_key = "176e3373bf8e4d978cf5fbe52d696dc7";
$search = isset($_GET['q']) ? $_GET['q'] : '';
$url = "https://newsapi.org/v2/top-headlines?country=id&apiKey=" . $api_key;
if ($search) {
  $url = "https://newsapi.org/v2/everything?q=" . urlencode($search) . "&apiKey=" . $api_key;
}

$context = stream_context_create([
  "http" => ["header" => "User-Agent: MyNewsApp/1.0\r\n"]
]);
$data = file_get_contents($url, false, $context);
$hasil = json_decode($data, true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Berita - Portal Rico Aditio</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style>
    body.dark-mode { background-color: #121212; color: white; }
    .navbar.dark-mode { background-color: #1e1e1e !important; }
    .card { transition: transform 0.3s, box-shadow 0.3s; cursor: pointer; }
    .card:hover { transform: scale(1.05); box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
    .btn-toggle { margin-left: auto; transition: all 0.3s ease; }
    @media (max-width: 768px) { .btn-toggle { width: 100%; margin-top: 10px; text-align: center; } }
  </style>
</head>
<body>

<nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-info transition" id="navbar">
  <a class="navbar-brand" href="#">Portal Berita Rico Aditio</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse text-center" id="navbarNav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
      <li class="nav-item active"><a class="nav-link" href="news.php">News</a></li>
      <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
    </ul>
    <button class="btn btn-sm btn-light btn-toggle mt-2 mt-lg-0" id="toggleMode">🌙 Dark Mode</button>
  </div>
</nav>

<div class="container" style="margin-top:100px;">
  <form action="news.php" method="get" class="form-inline justify-content-center mb-4">
    <input type="text" name="q" class="form-control mr-2" style="width: 300px;" placeholder="Cari berita..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-info">Cari</button>
  </form>

  <div class="row">
    <?php
    if (!empty($hasil['articles'])) {
      foreach ($hasil['articles'] as $row) {
        if (!empty($row['urlToImage'])) {
          echo "
          <div class='col-md-4 mb-4'>
            <div class='card'>
              <img src='{$row['urlToImage']}' class='card-img-top' alt='Gambar Berita' height='200'>
              <div class='card-body'>
                <h6 class='card-title'>{$row['title']}</h6>
                <p class='card-text'><i>" . ($row['author'] ?: 'Anonim') . "</i></p>
                <a href='{$row['url']}' class='btn btn-info btn-sm' target='_blank'>Baca Selengkapnya</a>
              </div>
            </div>
          </div>";
        }
      }
    } else {
      echo "<p class='text-center'>Tidak ada berita ditemukan.</p>";
    }
    ?>
  </div>
</div>

<script src="js/jquery-3.4.1.slim.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
const toggleButton = document.getElementById('toggleMode');
const body = document.body;
const navbar = document.getElementById('navbar');
if (localStorage.getItem('theme') === 'dark') {
  body.classList.add('dark-mode'); navbar.classList.add('dark-mode');
  toggleButton.textContent = '☀️ Light Mode'; toggleButton.classList.replace('btn-light','btn-dark');
}
toggleButton.addEventListener('click', () => {
  body.classList.toggle('dark-mode'); navbar.classList.toggle('dark-mode');
  if (body.classList.contains('dark-mode')) {
    localStorage.setItem('theme', 'dark');
    toggleButton.textContent = '☀️ Light Mode'; toggleButton.classList.replace('btn-light','btn-dark');
  } else {
    localStorage.setItem('theme', 'light');
    toggleButton.textContent = '🌙 Dark Mode'; toggleButton.classList.replace('btn-dark','btn-light');
  }
});
</script>
</body>
</html>
