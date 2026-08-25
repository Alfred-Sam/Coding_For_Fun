<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pilihan Game</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #0f172a;
      color: #f8fafc;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }

    .main-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      flex: 1;
      width: 100%;
      padding: 20px;
    }

    h1 {
      margin-bottom: 30px;
      font-size: 2rem;
      text-align: center;
    }

    .game-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      width: 100%;
      max-width: 800px;
    }

    .card {
      background-color: #1e293b;
      border: 2px solid #334155;
      border-radius: 12px;
      padding: 25px;
      text-align: center;
      position: relative;
      transition: transform 0.2s, border-color 0.2s;
    }

    .card.active {
      border-color: #38bdf8;
      cursor: pointer;
      text-decoration: none;
      color: inherit;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .card.active:hover {
      transform: translateY(-5px);
      border-color: #0284c7;
      background-color: #1e293b;
    }

    .card.disabled {
      opacity: 0.6;
      cursor: not-allowed;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .card-icon {
      font-size: 2rem;
      margin-bottom: 8px;
    }

    .badge {
      display: inline-block;
      margin-top: 10px;
      padding: 4px 10px;
      font-size: 0.75rem;
      font-weight: bold;
      border-radius: 20px;
      background-color: #f59e0b;
      color: #000;
    }

    .badge-play {
      background-color: #22c55e;
      color: #fff;
    }

    @media (max-width: 600px) {
      body {
        justify-content: flex-start;
      }

      .main-content {
        padding: 15px;
      }
    }
  </style>
</head>

<body>

  <div class="main-content">
    <h1>Pilih Permainan</h1>
    <div class="game-grid">
      <!-- Hit And Slash (Aktif) -->
      <a href="inside-cup.php" class="card active">
        <div class="card-icon">⚔️</div>
        <h2>Hit And Slash</h2>
        <span class="badge badge-play">Main Sekarang</span>
      </a>

      <!-- King or Clown (Aktif) -->
      <a href="kingorclown.php" class="card active">
        <div class="card-icon">👑🃏</div>
        <h2>King or Clown</h2>
        <span class="badge badge-play">Main Sekarang</span>
      </a>

      <!-- Pac Man (Coming Soon) -->
      <div class="card disabled">
        <div class="card-icon">👾</div>
        <h2>Pac Man</h2>
        <span class="badge">Coming Soon</span>
      </div>

      <!-- Game Lainnya (Coming Soon) -->
      <div class="card disabled">
        <div class="card-icon">❓</div>
        <h2>Game Lainnya</h2>
        <span class="badge">Coming Soon</span>
      </div>
    </div>
  </div>
  <!-- Panggil pemutar musik di sini (Hanya dipanggil sekali, jadi musik TIDAK AKAN MATI) -->
  <?php include 'music-player.php'; ?>

  <script>
    function loadPage(pageUrl) {
      fetch(pageUrl)
        .then(response => response.text())
        .then(html => {
          // Ganti konten layar tanpa mereload halaman utama
          document.getElementById('app-container').innerHTML =
            `<button class="btn-back" onclick="location.reload()">⬅ Kembali ke Menu</button>` + html;

          // Jalankan skrip JS milik game yang baru dimuat
          const scripts = document.getElementById('app-container').querySelectorAll("script");
          scripts.forEach(oldScript => {
            const newScript = document.createElement("script");
            Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
            newScript.appendChild(document.createTextNode(oldScript.innerHTML));
            oldScript.parentNode.replaceChild(newScript, oldScript);
          });
        })
        .catch(err => console.error('Gagal memuat halaman:', err));
    }
  </script>
</body>

</html>