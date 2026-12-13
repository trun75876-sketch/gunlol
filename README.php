<?php
// Edit these values to customize your profile.
$profile = [
    "name" => "YOUR NAME",
    "tagline" => "Create your own path.",
    "location" => "Your City",
    "bio" => "A little space on the internet to share my world.",
    "avatar" => "YN", // initials shown in the avatar
    "background" => "#08090d",
];

$links = [
    ["label" => "Instagram", "url" => "https://instagram.com/yourusername", "icon" => "◎"],
    ["label" => "YouTube",   "url" => "https://youtube.com/@yourusername", "icon" => "▶"],
    ["label" => "GitHub",    "url" => "https://github.com/yourusername", "icon" => "⌘"],
    ["label" => "Contact",   "url" => "mailto:you@example.com", "icon" => "✉"],
];

// Lightweight per-session view count. Replace with a database counter for a public production site.
session_start();
if (!isset($_SESSION['profile_view_counted'])) {
    $counterFile = __DIR__ . '/views.txt';
    $fp = fopen($counterFile, 'c+');
    if ($fp) {
        flock($fp, LOCK_EX);
        $count = (int) trim(stream_get_contents($fp));
        $count++;
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, (string)$count);
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
        $_SESSION['profile_view_counted'] = true;
    } else {
        $count = 1;
    }
} else {
    $counterFile = __DIR__ . '/views.txt';
    $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 1;
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#08090d">
  <meta name="description" content="<?= e($profile['bio']) ?>">
  <title><?= e($profile['name']) ?> — Profile</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="noise" aria-hidden="true"></div>
  <div class="ambient ambient-one" aria-hidden="true"></div>
  <div class="ambient ambient-two" aria-hidden="true"></div>

  <main class="page-shell">
    <header class="topbar">
      <a class="brand" href="#" aria-label="Home"><span class="brand-mark">✳</span> <span>MY SPACE</span></a>
      <button class="theme-toggle" id="themeToggle" type="button" aria-label="Toggle light theme">◐</button>
    </header>

    <section class="profile-card" aria-labelledby="profileName">
      <div class="card-topline"><span class="status-dot"></span> PERSONAL PROFILE <span class="topline-right">ONLINE SPACE</span></div>
      <div class="avatar-wrap">
        <div class="avatar-ring"></div>
        <div class="avatar" aria-label="Profile initials"><?= e($profile['avatar']) ?></div>
        <span class="avatar-spark">✦</span>
      </div>

      <p class="eyebrow">WELCOME TO MY WORLD</p>
      <h1 id="profileName"><?= e($profile['name']) ?></h1>
      <p class="tagline"><?= e($profile['tagline']) ?></p>

      <div class="meta-row">
        <span class="meta-pill"><span>⌖</span> <?= e($profile['location']) ?></span>
        <span class="meta-pill"><span>◉</span> <?= number_format($count) ?> visits</span>
      </div>

      <p class="bio"><?= e($profile['bio']) ?></p>

      <div class="divider"><span>CONNECT WITH ME</span></div>
      <nav class="social-links" aria-label="Social links">
        <?php foreach ($links as $link): ?>
          <a class="social-link" href="<?= e($link['url']) ?>" target="_blank" rel="noopener noreferrer">
            <span class="social-icon"><?= e($link['icon']) ?></span>
            <span><?= e($link['label']) ?></span>
            <span class="arrow">↗</span>
          </a>
        <?php endforeach; ?>
      </nav>

      <button class="copy-button" id="copyButton" type="button">
        <span>⌁</span> <span id="copyText">COPY PROFILE LINK</span>
      </button>
      <p class="footer-note">MADE WITH <span>♥</span> AND A LITTLE CODE</p>
    </section>
    <footer class="page-footer">© <?= date('Y') ?> <?= e($profile['name']) ?> · ALL RIGHTS RESERVED</footer>
  </main>
  <div class="toast" id="toast" role="status" aria-live="polite">Link copied</div>
  <script src="script.js"></script>
</body>
</html>
