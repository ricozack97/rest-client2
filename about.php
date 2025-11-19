<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tentang - Portal Berita Rico Aditio</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style>
    body.dark-mode { background-color: #121212; color: white; }
    .navbar.dark-mode { background-color: #1e1e1e !important; }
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
      <li class="nav-item"><a class="nav-link" href="news.php">News</a></li>
      <li class="nav-item active"><a class="nav-link" href="about.php">About</a></li>
    </ul>
    <button class="btn btn-sm btn-light btn-toggle mt-2 mt-lg-0" id="toggleMode">🌙 Dark Mode</button>
  </div>
</nav>

<div class="container text-center" style="margin-top:120px;">
  <h2>Tentang Portal Berita Rico Aditio</h2>
  <p class="lead mt-3">
    Portal ini menampilkan berita terkini dari berbagai sumber menggunakan NewsAPI.
    Dibangun dengan PHP, Bootstrap, dan integrasi API publik agar pengguna bisa membaca berita
    dengan tampilan modern dan fitur Dark Mode.
  </p>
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
