<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= esc($title ?? 'Admin — CourtServe') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <style>
    :root {
      --cream:    #F7F4EC;
      --yellow:   #EEE8C4;
      --yellow-d: #D4C97A;
      --tosca:    #7EC8C8;
      --tosca-d:  #4BA8A8;
      --tosca-dk: #2D7A7A;
      --matcha:   #A8C190;
      --matcha-d: #7A9E65;
      --ink:      #1C2B1E;
      --ink-lt:   #3D5240;
      --muted:    #7A8A72;
      --sidebar-w: 240px;
    }
    * { box-sizing: border-box; }
    body { background: var(--cream); font-family: 'Lato', sans-serif; font-weight: 300; margin: 0; }
    h1,h2,h3,h4,h5,h6 { font-family: 'Playfair Display', serif; }

    /* Sidebar */
    .cs-sidebar {
      width: var(--sidebar-w);
      min-height: 100vh;
      background: var(--ink);
      position: fixed; top: 0; left: 0;
      display: flex; flex-direction: column;
      padding: 0;
      z-index: 100;
    }
    .cs-sidebar-brand {
      padding: 1.4rem 1.5rem;
      border-bottom: 1px solid rgba(255,255,255,.1);
      font-family: 'Playfair Display', serif;
      font-size: 1.3rem;
      color: #fff;
      text-decoration: none;
      display: block;
    }
    .cs-sidebar-brand em { font-style: italic; color: var(--yellow-d); }
    .cs-sidebar-brand small { display: block; font-size: .65rem; letter-spacing: .12em; text-transform: uppercase; color: rgba(255,255,255,.45); font-family: 'Lato', sans-serif; margin-top: 2px; }
    .cs-sidebar nav { flex: 1; padding: 1rem 0; }
    .cs-nav-label { font-size: .65rem; letter-spacing: .14em; text-transform: uppercase; color: rgba(255,255,255,.35); padding: .75rem 1.5rem .3rem; font-weight: 700; }
    .cs-nav-link {
      display: flex; align-items: center; gap: .75rem;
      padding: .6rem 1.5rem;
      color: rgba(255,255,255,.65);
      font-size: .88rem;
      text-decoration: none;
      transition: all .15s;
    }
    .cs-nav-link:hover { color: #fff; background: rgba(255,255,255,.06); }
    .cs-nav-link.active { color: var(--yellow-d); background: rgba(255,255,255,.08); border-left: 3px solid var(--yellow-d); }
    .cs-nav-link i { font-size: 1rem; width: 20px; }
    .cs-sidebar-footer { padding: 1rem 1.5rem; border-top: 1px solid rgba(255,255,255,.08); font-size: .8rem; color: rgba(255,255,255,.4); }

    /* Main content */
    .cs-main {
      margin-left: var(--sidebar-w);
      min-height: 100vh;
      padding: 0;
    }
    .cs-topbar {
      background: #fff;
      border-bottom: 1px solid rgba(0,0,0,.07);
      padding: .9rem 2rem;
      display: flex; align-items: center; justify-content: space-between;
      position: sticky; top: 0; z-index: 50;
    }
    .cs-topbar-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--ink); margin: 0; }
    .cs-content { padding: 2rem; }

    /* Cards */
    .cs-card { background: #fff; border: 1px solid rgba(0,0,0,.07); border-radius: 12px; }
    .cs-stat-card { background: #fff; border: 1px solid rgba(0,0,0,.07); border-radius: 12px; padding: 1.4rem; }
    .cs-stat-num { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; }

    /* Buttons */
    .btn-cs-primary { background: var(--tosca-dk); color: #fff; border: none; font-weight: 700; font-size: .85rem; border-radius: 20px; padding: .45rem 1.2rem; }
    .btn-cs-primary:hover { background: var(--tosca-d); color: #fff; }
    .btn-cs-success { background: var(--matcha-d); color: #fff; border: none; font-weight: 700; font-size: .82rem; border-radius: 16px; padding: .35rem 1rem; }
    .btn-cs-danger  { background: #d08080; color: #fff; border: none; font-weight: 700; font-size: .82rem; border-radius: 16px; padding: .35rem 1rem; }
    .btn-cs-outline { background: transparent; color: var(--tosca-dk); border: 1.5px solid var(--tosca-dk); font-weight: 700; font-size: .82rem; border-radius: 16px; padding: .35rem .9rem; }

    /* Badges */
    .badge-menunggu { background: #fff9c4; color: #7a5800; border: 1px solid #e0c860; border-radius: 12px; padding: 3px 10px; font-size: .75rem; font-weight: 700; }
    .badge-lunas    { background: #eaf5e9; color: #2d6a2d; border: 1px solid var(--matcha-d); border-radius: 12px; padding: 3px 10px; font-size: .75rem; font-weight: 700; }
    .badge-ditolak  { background: #fbeaea; color: #8b2020; border: 1px solid #d08080; border-radius: 12px; padding: 3px 10px; font-size: .75rem; font-weight: 700; }
    .badge-aktif    { background: #eaf5e9; color: #2d6a2d; border: 1px solid var(--matcha-d); border-radius: 12px; padding: 3px 10px; font-size: .75rem; font-weight: 700; }
    .badge-maint    { background: #f5f5f5; color: #555; border: 1px solid #ccc; border-radius: 12px; padding: 3px 10px; font-size: .75rem; font-weight: 700; }

    /* Table */
    .cs-table { border-collapse: separate; border-spacing: 0; width: 100%; }
    .cs-table th { background: var(--cream); color: var(--ink-lt); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; padding: .75rem 1rem; }
    .cs-table td { padding: .8rem 1rem; border-bottom: 1px solid rgba(0,0,0,.05); font-size: .88rem; }
    .cs-table tr:last-child td { border-bottom: none; }
    .cs-table tr:hover td { background: rgba(126,200,200,.04); }

    /* Alert */
    .alert-cs-success { background: #eaf5e9; border: 1px solid var(--matcha-d); color: var(--ink-lt); border-radius: 10px; padding: .8rem 1rem; }
    .alert-cs-error   { background: #fbeaea; border: 1px solid #d08080; color: #5a1a1a; border-radius: 10px; padding: .8rem 1rem; }

    @media (max-width: 768px) {
      .cs-sidebar { width: 100%; min-height: auto; position: relative; }
      .cs-main    { margin-left: 0; }
    }
  </style>
  <?= $this->renderSection('styles') ?>
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <aside class="cs-sidebar">
    <a href="<?= base_url() ?>admin/dashboard" class="cs-sidebar-brand">
      Court<em>Serve</em>
      <small>Admin Panel</small>
    </a>
    <nav>
      <p class="cs-nav-label">Utama</p>
      <a href="<?= base_url() ?>admin/dashboard" class="cs-nav-link <?= (current_url(true)->getPath() === '/admin/dashboard' || current_url(true)->getPath() === '/admin') ? 'active' : '' ?>">
        <i class="bi bi-grid-1x2"></i> Dashboard
      </a>

      <p class="cs-nav-label mt-2">Lapangan</p>
      <a href="<?= base_url() ?>admin/courts" class="cs-nav-link <?= str_starts_with(current_url(true)->getPath(), '/admin/courts') ? 'active' : '' ?>">
        <i class="bi bi-geo-alt"></i> Kelola Lapangan
      </a>

      <p class="cs-nav-label mt-2">Pemesanan</p>
      <a href="<?= base_url() ?>admin/bookings" class="cs-nav-link <?= str_starts_with(current_url(true)->getPath(), '/admin/bookings') ? 'active' : '' ?>">
        <i class="bi bi-calendar-check"></i> Semua Pemesanan
      </a>
      <a href="<?= base_url() ?>admin/bookings?status=menunggu" class="cs-nav-link">
        <i class="bi bi-clock-history"></i> Menunggu Validasi
      </a>

      <p class="cs-nav-label mt-2">Lainnya</p>
      <a href="<?= base_url() ?>admin/tambahan" class="cs-nav-link">
        <i class="bi bi-box-seam"></i> Kelola Tambahan
      </a>
      <a href="<?= base_url() ?>courts" class="cs-nav-link" target="_blank">
        <i class="bi bi-eye"></i> Lihat Situs
      </a>
    </nav>
    <div class="cs-sidebar-footer">
      <i class="bi bi-person-circle me-1"></i> <?= esc(session()->get('nama')) ?><br>
      <a href="<?= base_url() ?>logout" style="color:rgba(255,255,255,.4);text-decoration:none;font-size:.78rem;">
        <i class="bi bi-box-arrow-right me-1"></i>Logout
      </a>
    </div>
  </aside>

  <!-- Main -->
  <main class="cs-main w-100">
    <div class="cs-topbar">
      <h1 class="cs-topbar-title"><?= esc($title ?? 'Admin') ?></h1>
      <span style="font-size:.82rem;color:var(--muted);"><?= date('l, d F Y') ?></span>
    </div>

    <!-- Flash messages -->
    <div class="cs-content pb-0">
      <?php if (session()->has('success')): ?>
      <div class="alert-cs-success mb-3"><i class="bi bi-check-circle me-2"></i><?= session('success') ?></div>
      <?php endif; ?>
      <?php if (session()->has('error')): ?>
      <div class="alert-cs-error mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= session('error') ?></div>
      <?php endif; ?>
    </div>

    <?= $this->renderSection('content') ?>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
