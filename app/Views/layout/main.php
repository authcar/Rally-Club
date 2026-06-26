<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= esc($title ?? 'CourtServe') ?></title>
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
    body { background: var(--cream); color: var(--ink); font-family: 'Lato', sans-serif; font-weight: 300; }
    h1,h2,h3,h4,h5 { font-family: 'Playfair Display', serif; }

    /* ── Navbar ── */
    .cs-navbar {
      background: var(--white, #fff);
      border-bottom: 1px solid rgba(0,0,0,.08);
      padding: 0 2rem;
      position: sticky; top: 0; z-index: 999;
    }
    .cs-navbar .navbar-brand {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      color: var(--tosca-dk) !important;
      font-weight: 700;
    }
    .cs-navbar .navbar-brand em { font-style: italic; color: var(--yellow-d); }
    .cs-navbar .nav-link { color: var(--ink-lt) !important; font-size: .9rem; font-weight: 400; padding: .5rem .9rem !important; }
    .cs-navbar .nav-link:hover { color: var(--tosca-dk) !important; }
    .cs-navbar .nav-link.active { color: var(--tosca-dk) !important; font-weight: 700; }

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
<nav class="cs-navbar navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= base_url() ?>">Court<em>Serve</em></a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>courts">Lapangan</a></li>
        <?php if (session()->get('user_id')): ?>
        <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>booking/history">Riwayat</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <?php if (session()->get('user_id')): ?>
          <span class="text-muted-cs small">👋 <?= esc(session()->get('nama')) ?></span>
          <?php if (session()->get('role') === 'admin'): ?>
          <a href="<?= base_url() ?>admin/dashboard" class="btn-cs-outline btn">Admin Panel</a>
          <?php endif; ?>
          <a href="<?= base_url() ?>logout" class="btn-cs-primary btn">Logout</a>
        <?php else: ?>
          <a href="<?= base_url() ?>login" class="btn-cs-outline btn">Login</a>
          <a href="<?= base_url() ?>register" class="btn-cs-primary btn">Daftar</a>
        <?php endif; ?>
      </div>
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
<?= $this->renderSection('content') ?>

<!-- Footer -->
<footer class="cs-footer">
  <div style="font-family:'Playfair Display',serif;font-size:1.3rem;color:rgba(255,255,255,.9);margin-bottom:.5rem;">Court<em>Serve</em></div>
  <p>Reservasi lapangan tenis premium, kapan saja & di mana saja.</p>
  <p class="mt-2">© <?= date('Y') ?> CourtServe. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Motion One (vanilla) + CourtServe scroll animations -->
<script src="<?= base_url('assets/js/motion.min.js') ?>"></script>
<script src="<?= base_url('assets/js/animations.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
