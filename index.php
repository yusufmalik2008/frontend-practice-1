<?php
// ===================================
// vibe.php – Shoelace + PHP in ONE FILE
// Termux-ready, max content, pure design
// ===================================

// Fake DB (max content)
$projects = [
  ["title" => "Quantum Terminal", "desc" => "Reactive CLI in Rust + WASM", "lang" => "Rust", "stars" => 420],
  ["title" => "Neon Dashboard", "desc" => "Real-time analytics with Chart.js", "lang" => "JS", "stars" => 1337],
  ["title" => "VibeScript", "desc" => "Compiles vibes → code", "lang" => "Vibe", "stars" => 9999],
  ["title" => "Termux AI", "desc" => "Run LLMs in Termux", "lang" => "Python", "stars" => 404],
  ["title" => "Shoelace Dark", "desc" => "Custom dark theme", "lang" => "CSS", "stars" => 256],
  ["title" => "PHP Vibe Engine", "desc" => "This file. Meta.", "lang" => "PHP", "stars" => 1],
];

// Search filter
$query = $_GET['q'] ?? '';
$filtered = array_filter($projects, fn($p) => 
  !$query || 
  stripos($p['title'], $query) !== false || 
  stripos($p['desc'], $query) !== false
);

?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>VibeCode | One File</title>

  <!-- Shoelace CDN -->
  <script type="module" src="https://cdn.jsdelivr.net/npm/@shoelace-style/shoelace@2.15.0/dist/shoelace.esm.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@shoelace-style/shoelace@2.15.0/dist/themes/light.css" />

  <style>
    :root {
      --sl-font-sans: 'Geist', 'Inter', system-ui, sans-serif;
      --sl-color-primary-600: #6d28d9;
      --sl-color-neutral-800: #1a1a1e;
    }
    body {
      margin: 0; padding: 0;
      background: #0f0f12;
      color: #e2e8f0;
      font-family: var(--sl-font-sans);
      line-height: 1.6;
    }
    .container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 1rem;
    }
    header {
      padding: 1rem 0;
      border-bottom: 1px solid #2d2d35;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    h1 {
      margin: 0;
      font-size: 1.8rem;
      color: #c4b5fd;
    }
    .search {
      max-width: 400px;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 1.5rem;
      margin: 2rem 0;
    }
    .card {
      background: #1a1a1e;
      border-radius: 12px;
      padding: 1.5rem;
      border: 1px solid #2d2d35;
      transition: all 0.2s ease;
      position: relative;
    }
    .card:hover {
      border-color: #6d28d9;
      transform: translateY(-4px);
      box-shadow: 0 10px 30px rgba(109, 40, 217, 0.2);
    }
    .card h3 {
      margin: 0 0 0.5rem;
      color: #ddd6fe;
      font-size: 1.2rem;
    }
    .card p {
      margin: 0 0 1rem;
      font-size: 0.95rem;
      color: #94a3b8;
    }
    .tags {
      display: flex;
      gap: 0.5rem;
      align-items: center;
    }
    sl-badge {
      position: absolute;
      top: -8px;
      right: -8px;
    }
    footer {
      margin-top: 4rem;
      padding: 2rem 0;
      text-align: center;
      color: #64748b;
      font-size: 0.9rem;
      border-top: 1px solid #2d2d35;
    }
    .live {
      position: fixed;
      bottom: 1rem;
      right: 1rem;
      background: #6d28d9;
      color: white;
      padding: 0.5rem 1rem;
      border-radius: 50px;
      font-size: 0.8rem;
      animation: pulse 2s infinite;
    }
    @keyframes pulse {
      0% { opacity: 1; }
      50% { opacity: 0.7; }
      100% { opacity: 1; }
    }
  </style>
</head>
<body>

  <!-- Drawer Menu -->
  <sl-drawer label="Menu">
    <sl-menu>
      <sl-menu-item>Home</sl-menu-item>
      <sl-menu-item>Projects</sl-menu-item>
      <sl-menu-item>Blog</sl-menu-item>
      <sl-menu-item>Contact</sl-menu-item>
    </sl-menu>
    <sl-button slot="footer" variant="primary" size="small">Logout</sl-button>
  </sl-drawer>

  <div class="container">
    <header>
      <h1>VibeCode</h1>
      <div>
        <sl-button variant="text" size="large" onclick="document.querySelector('sl-drawer').show()">
          <sl-icon name="list"></sl-icon>
        </sl-button>
      </div>
    </header>

    <!-- Live Search -->
    <form class="search" style="margin: 1.5rem 0;">
      <sl-input 
        placeholder="Search projects..." 
        clearable 
        value="<?= htmlspecialchars($query) ?>"
        onchange="this.form.submit()">
        <sl-icon name="search" slot="prefix"></sl-icon>
      </sl-input>
    </form>

    <!-- Max Content Grid -->
    <div class="grid">
      <?php foreach ($filtered as $p): ?>
        <div class="card">
          <sl-badge variant="primary" pill><?= $p['stars'] ?> stars</sl-badge>
          <h3><?= htmlspecialchars($p['title']) ?></h3>
          <p><?= htmlspecialchars($p['desc']) ?></p>
          <div class="tags">
            <sl-tag size="small" variant="neutral"><?= htmlspecialchars($p['lang']) ?></sl-tag>
            <sl-button size="small" variant="text" style="margin-left:auto;">
              <sl-icon name="box-arrow-up-right"></sl-icon>
            </sl-button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if (empty($filtered)): ?>
      <p style="text-align:center; color:#94a3b8;">No vibes found. Try again?</p>
    <?php endif; ?>

    <footer>
      <p>Made with <sl-icon name="heart-fill" style="color:#f43f5e;"></sl-icon> in Termux</p>
      <p><strong>One file. Zero excuses.</strong></p>
    </footer>
  </div>

  <!-- Live Reload Indicator -->
  <div class="live">LIVE</div>

  <!-- Auto-reload on save (Termux dev mode) -->
  <script>
    // Connect to WebSocket for live reload
    try {
      const ws = new WebSocket('ws://' + location.host);
      ws.onmessage = () => location.reload();
    } catch(e) {}
  </script>
</body>
</html>
