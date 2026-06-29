<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= esc($title ?? 'Rally Club') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Lato:wght@300;400;700&display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <style>
    :root {
      --cream:      #F7F4EC;
      --yellow:     #EEE8C4;
      --yellow-d:   #D4C97A;
      --tosca:      #7EC8C8;
      --tosca-d:    #4BA8A8;
      --tosca-dk:   #2D7A7A;
      --matcha:     #A8C190;
      --matcha-d:   #7A9E65;
      --ink:        #1C2B1E;
      --ink-lt:     #3D5240;
      --muted:      #7A8A72;
      --card-bg:    #FDFBF5;
    }
    * { box-sizing: border-box; }
    img, svg, .bento-tile, .cs-card, .court-img-placeholder, footer.cs-footer { user-select: none; -webkit-user-select: none; }
    body { background: var(--cream); color: var(--ink); font-family: 'Lato', sans-serif; font-weight: 300; min-height: 100vh; display: flex; flex-direction: column; }
    body > main, body > .page-content { flex: 1; }
    h1,h2,h3,h4,h5 { font-family: 'Playfair Display', serif; }

    /* ── Navbar ── */
    .cs-navbar {
      background: rgba(255,255,255,.92);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(0,0,0,.07);
      padding: .25rem 1.5rem;
      position: sticky; top: 0; z-index: 999;
      transition: box-shadow .3s;
    }
    .cs-navbar.scrolled {
      box-shadow: 0 4px 24px rgba(0,0,0,.08);
    }
    .cs-navbar .navbar-brand {
      font-family: 'Playfair Display', serif;
      font-size: 1.45rem;
      color: var(--tosca-dk) !important;
      font-weight: 700;
      letter-spacing: -.01em;
      user-select: none;
      -webkit-user-select: none;
    }
    .cs-navbar .nav-link {
      color: var(--ink-lt) !important;
      font-size: .88rem;
      font-weight: 400;
      padding: .5rem 1rem !important;
      position: relative;
      transition: color .2s;
    }
    .cs-navbar .nav-link::after {
      content: '';
      position: absolute;
      bottom: 2px; left: 1rem; right: 1rem;
      height: 2px;
      background: var(--tosca-dk);
      border-radius: 2px;
      transform: scaleX(0);
      transition: transform .25s cubic-bezier(.4,0,.2,1);
    }
    .cs-navbar .nav-link:hover { color: var(--tosca-dk) !important; }
    .cs-navbar .nav-link:hover::after { transform: scaleX(1); }
    .cs-navbar .nav-link.active { color: var(--tosca-dk) !important; font-weight: 700; }
    .cs-navbar .nav-link.active::after { transform: scaleX(1); }

    /* ── User badge ── */
    .cs-user-badge {
      display: flex; align-items: center; gap: .5rem;
      padding: .3rem .75rem .3rem .3rem;
      background: var(--cream);
      border: 1px solid rgba(0,0,0,.07);
      border-radius: 30px;
      font-size: .82rem;
      color: var(--ink-lt);
      font-weight: 400;
    }
    .cs-user-avatar {
      width: 28px; height: 28px;
      background: var(--tosca-dk);
      color: #fff;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: .7rem;
      font-weight: 700;
      flex-shrink: 0;
      text-transform: uppercase;
    }

    /* ── Navbar toggler ── */
    .cs-navbar .navbar-toggler {
      border: 1.5px solid rgba(0,0,0,.12);
      border-radius: 8px;
      padding: .35rem .55rem;
      color: var(--ink-lt);
    }
    .cs-navbar .navbar-toggler:focus { box-shadow: 0 0 0 3px rgba(78,168,168,.2); }

    /* ── Buttons ── */
    .btn-cs-primary {
      background: var(--tosca-dk); color: #fff; border: none;
      font-weight: 700; font-size: .85rem; letter-spacing: .05em;
      border-radius: 25px; padding: .55rem 1.4rem;
      transition: background .2s;
    }
    .btn-cs-primary:hover { background: var(--tosca-d); color: #fff; }
    .btn-cs-outline {
      background: transparent; color: var(--tosca-dk);
      border: 1.5px solid var(--tosca-dk);
      font-weight: 700; font-size: .85rem; letter-spacing: .05em;
      border-radius: 25px; padding: .5rem 1.3rem;
      transition: all .2s;
    }
    .btn-cs-outline:hover { background: var(--tosca-dk); color: #fff; }
    .btn-cs-yellow {
      background: var(--yellow-d); color: var(--ink);
      border: none; font-weight: 700; font-size: .85rem;
      border-radius: 25px; padding: .55rem 1.4rem;
      transition: background .2s;
    }
    .btn-cs-yellow:hover { background: #c4b960; color: var(--ink); }

    /* ── Cards ── */
    .cs-card {
      background: var(--card-bg);
      border: 1px solid rgba(0,0,0,.07);
      border-radius: 14px;
      transition: box-shadow .2s, transform .2s;
    }
    .cs-card:hover { box-shadow: 0 8px 28px rgba(0,0,0,.1); transform: translateY(-2px); }

    /* ── Alerts ── */
    .alert-cs-success { background: #eaf5e9; border: 1px solid var(--matcha-d); color: var(--ink-lt); border-radius: 10px; }
    .alert-cs-error   { background: #fbeaea; border: 1px solid #d08080; color: #5a1a1a; border-radius: 10px; }

    /* ── Status badges ── */
    .badge-menunggu  { background: #fff9c4; color: #7a5800; border: 1px solid #e0c860; }
    .badge-lunas     { background: #eaf5e9; color: #2d6a2d; border: 1px solid var(--matcha-d); }
    .badge-ditolak   { background: #fbeaea; color: #8b2020; border: 1px solid #d08080; }

    /* ── Misc ── */
    .section-label { font-size: .7rem; font-weight: 700; letter-spacing: .15em; text-transform: uppercase; color: var(--tosca-d); }
    .text-muted-cs { color: var(--muted); }
    footer.cs-footer { background: var(--ink); color: rgba(255,255,255,.5); padding: 2.5rem; text-align: center; font-size: .85rem; margin-top: 5rem; }
    footer.cs-footer a { color: var(--tosca); text-decoration: none; }
  </style>
  <?= $this->renderSection('styles') ?>
</head>
<body>

<!-- Navbar -->
<?php
  $segment = ltrim(str_replace(base_url(), '', current_url()), '/');
?>
<nav class="cs-navbar navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url() ?>">
      <img src="<?= base_url('assets/images/logo.png') ?>" alt="Rally Club" height="48">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <i class="bi bi-list" style="font-size:1.25rem;"></i>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto gap-1 align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link <?= str_starts_with($segment, 'courts') ? 'active' : '' ?>" href="<?= base_url() ?>courts">
            <i class="bi bi-grid me-1"></i>Courts
          </a>
        </li>
        <?php if (session()->get('user_id')): ?>
        <li class="nav-item">
          <a class="nav-link <?= str_starts_with($segment, 'booking/history') ? 'active' : '' ?>" href="<?= base_url() ?>booking/history">
            <i class="bi bi-clock-history me-1"></i>History
          </a>
        </li>
        <?php endif; ?>
        <li class="nav-item d-flex align-items-center gap-2 mt-2 mt-lg-0 ms-lg-2">
          <?php if (session()->get('user_id')): ?>
            <?php
              $nama     = esc(session()->get('nama') ?? 'User');
              $initials = strtoupper(mb_substr($nama, 0, 1));
              $words    = explode(' ', $nama);
              if (count($words) > 1) $initials = strtoupper(mb_substr($words[0],0,1).mb_substr($words[1],0,1));
            ?>
            <div class="cs-user-badge">
              <div class="cs-user-avatar"><?= $initials ?></div>
              <span><?= $nama ?></span>
            </div>
            <?php if (session()->get('role') === 'admin'): ?>
            <a href="<?= base_url() ?>admin/dashboard" class="btn-cs-outline btn">
              <i class="bi bi-shield-check me-1"></i>Admin
            </a>
            <?php endif; ?>
            <a href="<?= base_url() ?>logout" class="btn-cs-primary btn">
              <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
          <?php else: ?>
            <a href="<?= base_url() ?>login" class="btn-cs-outline btn">Login</a>
            <a href="<?= base_url() ?>register" class="btn-cs-primary btn">Register</a>
          <?php endif; ?>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Flash messages -->
<?php if (session()->has('success')): ?>
<div class="container mt-3"><div class="alert-cs-success p-3"><i class="bi bi-check-circle me-2"></i><?= session('success') ?></div></div>
<?php endif; ?>
<?php if (session()->has('error')): ?>
<div class="container mt-3"><div class="alert-cs-error p-3"><i class="bi bi-exclamation-circle me-2"></i><?= session('error') ?></div></div>
<?php endif; ?>

<!-- Page content -->
<main style="flex:1;">
<?= $this->renderSection('content') ?>
</main>

<!-- Footer -->
<footer class="cs-footer">
  <div style="margin-bottom:.8rem;">
    <svg xmlns="http://www.w3.org/2000/svg" width="72" height="72" viewBox="0 0 100 100" fill="none" opacity=".85">
      <!-- ball -->
      <circle cx="50" cy="14" r="9" fill="#7EC8C8"/>
      <path d="M42 14 Q50 8 58 14" stroke="#1C2B1E" stroke-width="1.5" fill="none"/>
      <path d="M42 14 Q50 20 58 14" stroke="#1C2B1E" stroke-width="1.5" fill="none"/>
      <!-- left racket (rotated -35deg around center) -->
      <g transform="rotate(-35 50 55)">
        <!-- head -->
        <ellipse cx="50" cy="38" rx="14" ry="17" fill="#7EC8C8" stroke="#4BA8A8" stroke-width="2"/>
        <!-- strings horizontal -->
        <line x1="37" y1="33" x2="63" y2="33" stroke="#1C2B1E" stroke-width="1.2"/>
        <line x1="37" y1="38" x2="63" y2="38" stroke="#1C2B1E" stroke-width="1.2"/>
        <line x1="37" y1="43" x2="63" y2="43" stroke="#1C2B1E" stroke-width="1.2"/>
        <!-- strings vertical -->
        <line x1="44" y1="23" x2="44" y2="53" stroke="#1C2B1E" stroke-width="1.2"/>
        <line x1="50" y1="21" x2="50" y2="55" stroke="#1C2B1E" stroke-width="1.2"/>
        <line x1="56" y1="23" x2="56" y2="53" stroke="#1C2B1E" stroke-width="1.2"/>
        <!-- throat -->
        <path d="M44 55 L47 65 L53 65 L56 55 Z" fill="#A8C190"/>
        <!-- handle -->
        <rect x="47" y="65" width="6" height="20" rx="3" fill="#EEE8C4"/>
        <rect x="46" y="81" width="8" height="5" rx="2" fill="#D4C97A"/>
      </g>
      <!-- right racket (rotated +35deg around center) -->
      <g transform="rotate(35 50 55)">
        <ellipse cx="50" cy="38" rx="14" ry="17" fill="#7EC8C8" stroke="#4BA8A8" stroke-width="2"/>
        <line x1="37" y1="33" x2="63" y2="33" stroke="#1C2B1E" stroke-width="1.2"/>
        <line x1="37" y1="38" x2="63" y2="38" stroke="#1C2B1E" stroke-width="1.2"/>
        <line x1="37" y1="43" x2="63" y2="43" stroke="#1C2B1E" stroke-width="1.2"/>
        <line x1="44" y1="23" x2="44" y2="53" stroke="#1C2B1E" stroke-width="1.2"/>
        <line x1="50" y1="21" x2="50" y2="55" stroke="#1C2B1E" stroke-width="1.2"/>
        <line x1="56" y1="23" x2="56" y2="53" stroke="#1C2B1E" stroke-width="1.2"/>
        <path d="M44 55 L47 65 L53 65 L56 55 Z" fill="#A8C190"/>
        <rect x="47" y="65" width="6" height="20" rx="3" fill="#EEE8C4"/>
        <rect x="46" y="81" width="8" height="5" rx="2" fill="#D4C97A"/>
      </g>
    </svg>
  </div>
  <p>Premium tennis court reservations, anytime & anywhere.</p>
  <p class="mt-2">© <?= date('Y') ?> Rally Club. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  (function(){
    const nav = document.querySelector('.cs-navbar');
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, {passive: true});
    onScroll();
  })();
</script>
<!-- Motion One (vanilla) + CourtServe scroll animations -->
<script src="<?= base_url('assets/js/motion.min.js') ?>"></script>
<script src="<?= base_url('assets/js/animations.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
