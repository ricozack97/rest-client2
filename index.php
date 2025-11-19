<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portal Berita Rico Aditio</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style>
    body.dark-mode { background-color: #121212; color: white; }
    .navbar.dark-mode { background-color: #1e1e1e !important; }
    .form-control.dark-mode { background-color: #333; color: white; border: 1px solid #666; }
    .btn-toggle { margin-left: auto; transition: all 0.3s ease; }
    .transition { transition: all 0.3s ease-in-out; }
    @media (max-width: 768px) {
      .btn-toggle { width: 100%; margin-top: 10px; margin-left: 0; text-align: center; }
    }
  </style>
</head>
<body class="transition">

<nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-info transition" id="navbar">
  <a class="navbar-brand" href="#">Portal Berita Rico Aditio</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse text-center" id="navbarNav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active"><a class="nav-link" href="index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="news.php">News</a></li>
      <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
    </ul>
    <button class="btn btn-sm btn-light btn-toggle mt-2 mt-lg-0" id="toggleMode">🌙 Dark Mode</button>
  </div>
</nav>

<div class="container text-center" style="margin-top:120px;">
  <h2>Selamat Datang di Portal Berita Rico Aditio</h2>
  <p class="lead">Dapatkan berita terkini dari berbagai sumber menggunakan NewsAPI.</p>

  <form action="news.php" method="get" class="form-inline justify-content-center mt-4">
    <input type="text" name="q" class="form-control mr-2" style="width: 300px;" placeholder="Cari berita...">
    <button type="submit" class="btn btn-info">Cari</button>
  </form>

  <a href="news.php" class="btn btn-success mt-3">Lihat Semua Berita</a>
</div>

<script src="js/jquery-3.4.1.slim.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
const toggleButton = document.getElementById('toggleMode');
const body = document.body;
const navbar = document.getElementById('navbar');

if (localStorage.getItem('theme') === 'dark') {
  body.classList.add('dark-mode');
  navbar.classList.add('dark-mode');
  toggleButton.textContent = '☀️ Light Mode';
  toggleButton.classList.remove('btn-light');
  toggleButton.classList.add('btn-dark');
}

toggleButton.addEventListener('click', () => {
  body.classList.toggle('dark-mode');
  navbar.classList.toggle('dark-mode');
  if (body.classList.contains('dark-mode')) {
    localStorage.setItem('theme', 'dark');
    toggleButton.textContent = '☀️ Light Mode';
    toggleButton.classList.replace('btn-light','btn-dark');
  } else {
    localStorage.setItem('theme', 'light');
    toggleButton.textContent = '🌙 Dark Mode';
    toggleButton.classList.replace('btn-dark','btn-light');
  }
});
</script>

</body>
</html>
