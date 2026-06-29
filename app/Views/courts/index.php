<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
  /* ── Bento hero (Direction 3 layout) ── */
  .bento-wrap { padding: 2rem 0 1rem; }
  .bento-grid {
    display: grid; gap: 14px;
    grid-template-columns: 1.55fr 1fr 1fr;
    grid-auto-rows: 1fr;
  }
  .bento-tile { border-radius: 18px; padding: 1.4rem 1.5rem; box-sizing: border-box; }
  .bento-hero {
    grid-row: span 2;
    background: linear-gradient(150deg, var(--tosca-dk) 0%, var(--tosca) 60%, var(--matcha) 100%);
    color: #fff; position: relative; overflow: hidden;
    display: flex; flex-direction: column; justify-content: space-between;
    min-height: 230px;
    user-select: none; -webkit-user-select: none;
  }
  .bento-hero::before {
    content: ''; position: absolute; inset: 0;
    background: repeating-linear-gradient(45deg,transparent,transparent 28px,rgba(255,255,255,.04) 28px,rgba(255,255,255,.04) 29px);
  }
  .bento-stat, .bento-accent, .bento-soft, .bento-ink {
    user-select: none; -webkit-user-select: none;
  }
  .bento-hero .ball-deco {
    position: absolute; right: -18px; top: -18px;
    width: 120px; height: 120px; border-radius: 50%;
    background: radial-gradient(circle at 35% 35%, #d9e84a, #b5c728);
    box-shadow: inset -6px -6px 18px rgba(0,0,0,.2), 0 16px 50px rgba(0,0,0,.2);
  }
  .bento-hero .ball-deco::after {
    content: ''; position: absolute;
    top: 18%; left: 10%; width: 80%; height: 64%;
    border: 2.5px solid rgba(255,255,255,.3);
    border-radius: 50% / 80%; transform: rotate(-18deg);
  }
  .bento-stat { display: flex; flex-direction: column; justify-content: space-between; min-height: 108px; }
  .bento-stat .stat-num { font-family: 'Playfair Display', serif; font-size: 2.4rem; line-height: 1; font-weight: 700; }
  .bento-accent { background: var(--yellow-d); color: var(--ink); }
  .bento-soft   { background: var(--card-bg); border: 1px solid rgba(0,0,0,.07); }
  .bento-ink    { background: var(--ink); color: #fff; }
  @media (max-width: 767px) {
    .bento-grid { grid-template-columns: 1fr 1fr; }
    .bento-hero { grid-column: span 2; grid-row: auto; }
  }

  .filter-bar { background: #fff; border-bottom: 1px solid rgba(0,0,0,.07); padding: .8rem 0; }
  .court-card-link { text-decoration: none; color: inherit; display: block; height: 100%; }
  .filter-btn {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .45rem 1.1rem; border-radius: 20px;
    font-size: .84rem; font-weight: 700; text-decoration: none;
    border: 1.5px solid rgba(0,0,0,.12); color: var(--muted);
    transition: all .2s;
  }
  .filter-btn.active, .filter-btn:hover { background: var(--tosca-dk); color: #fff; border-color: var(--tosca-dk); }
  .court-img { height: 180px; object-fit: cover; width: 100%; }
  .court-img-placeholder {
    height: 180px; display: flex; align-items: center; justify-content: center;
    font-size: 3rem;
    user-select: none; -webkit-user-select: none;
  }
  .price-badge {
    display: inline-block;
    background: var(--yellow); color: var(--ink-lt);
    border-radius: 20px; padding: 3px 12px;
    font-size: .78rem; font-weight: 700;
  }
  .fasilitas-tag {
    display: inline-block;
    background: rgba(126,200,200,.15); color: var(--tosca-dk);
    border-radius: 12px; padding: 2px 10px; font-size: .75rem;
    margin: 2px 2px 2px 0;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Bento hero -->
<div class="bento-wrap">
  <div class="container">
    <div class="bento-grid" data-animate-group>

      <!-- Big intro tile -->
      <div class="bento-tile bento-hero">
        <div class="ball-deco"></div>
        <p class="section-label position-relative" style="color:rgba(255,255,255,.75);">Choose Your Court</p>
        <div class="position-relative">
          <h1 style="color:#fff;font-size:clamp(1.6rem,3.4vw,2.6rem);max-width:460px;line-height:1.15;margin-bottom:.5rem;">
            <em style="font-style:italic;color:var(--yellow);">Premium</em> Tennis Courts
          </h1>
          <p style="color:rgba(255,255,255,.85);max-width:380px;font-size:.92rem;margin:0;">
            Fast booking, real-time availability. Open every day 06:00–22:00.
          </p>
        </div>
      </div>

      <!-- Accent stat: lapangan tersedia -->
      <div class="bento-tile bento-accent bento-stat">
        <span class="section-label" style="color:#6b6326;">Courts available</span>
        <div><span class="stat-num"><?= $stats['total'] ?></span><span style="font-size:.9rem;opacity:.7;"> courts</span></div>
      </div>

      <!-- Stat: booking hari ini -->
      <div class="bento-tile bento-soft bento-stat">
        <span class="section-label">Today's bookings</span>
        <div><span class="stat-num" style="color:var(--tosca-dk);"><?= $stats['bookingHariIni'] ?></span><span style="font-size:.9rem;color:var(--muted);"> slots</span></div>
      </div>

      <!-- Stat: indoor -->
      <div class="bento-tile bento-soft bento-stat">
        <span class="section-label"><i class="bi bi-house-door me-1"></i>Indoor</span>
        <div><span class="stat-num" style="color:var(--tosca-dk);"><?= $stats['indoor'] ?></span></div>
      </div>

      <!-- Stat: outdoor (ink) -->
      <div class="bento-tile bento-ink bento-stat">
        <span class="section-label" style="color:var(--tosca);"><i class="bi bi-sun me-1"></i>Outdoor</span>
        <div><span class="stat-num"><?= $stats['outdoor'] ?></span></div>
      </div>

    </div>
  </div>
</div>

<!-- Filter bar -->
<div class="filter-bar">
  <div class="container d-flex gap-2 flex-wrap align-items-center">
    <span style="font-size:.8rem;color:var(--muted);margin-right:.5rem;">Filter:</span>
    <a href="<?= base_url() ?>courts" class="filter-btn <?= !$jenis ? 'active' : '' ?>">
      <i class="bi bi-grid-3x3-gap"></i> All
    </a>
    <a href="<?= base_url() ?>courts?jenis=indoor" class="filter-btn <?= $jenis==='indoor' ? 'active' : '' ?>">
      <i class="bi bi-house-door"></i> Indoor
    </a>
    <a href="<?= base_url() ?>courts?jenis=outdoor" class="filter-btn <?= $jenis==='outdoor' ? 'active' : '' ?>">
      <i class="bi bi-sun"></i> Outdoor
    </a>
  </div>
</div>

<!-- Court grid -->
<div class="container my-5">
  <?php if (empty($courts)): ?>
    <div class="text-center py-5">
      <div style="font-size:3rem;margin-bottom:1rem;"><i class="bi bi-building" style="color:var(--tosca);"></i></div>
      <h3 style="color:var(--muted);">No courts available.</h3>
      <p style="color:var(--muted);">Try a different filter or check back later.</p>
    </div>
  <?php else: ?>
  <div class="row g-4" data-animate-group>
    <?php foreach ($courts as $court): ?>
    <div class="col-md-6 col-lg-4">
      <div class="cs-card overflow-hidden h-100 d-flex flex-column">

        <!-- Image / Placeholder -->
        <?php if ($court['foto']): ?>
        <img src="<?= base_url() ?>uploads/courts/<?= esc($court['foto']) ?>" class="court-img" alt="<?= esc($court['nama_lapangan']) ?>"/>
        <?php else: ?>
        <div class="court-img-placeholder" style="background:<?= $court['jenis']==='indoor' ? 'linear-gradient(135deg,var(--tosca) 40%,var(--tosca-dk))' : 'linear-gradient(135deg,var(--matcha) 40%,var(--tosca-d))' ?>;color:#fff;">
          <i class="bi bi-grid-3x3" style="font-size:3rem;"></i>
        </div>
        <?php endif; ?>

        <div class="p-4 d-flex flex-column flex-grow-1">
          <!-- Tags -->
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="fasilitas-tag">
              <?= $court['jenis'] === 'indoor' ? '<i class="bi bi-house-door me-1"></i>Indoor' : '<i class="bi bi-sun me-1"></i>Outdoor' ?>
            </span>
            <span class="badge-<?= $court['status'] === 'aktif' ? 'aktif' : 'maint' ?>"
                  style="font-size:.72rem;border-radius:10px;padding:2px 9px;font-weight:700;
                  background:<?= $court['status']==='aktif' ? '#eaf5e9' : '#f5f5f5' ?>;
                  color:<?= $court['status']==='aktif' ? '#2d6a2d' : '#555' ?>;
                  border:1px solid <?= $court['status']==='aktif' ? 'var(--matcha-d)' : '#ccc' ?>;">
              <?= $court['status'] === 'aktif' ? '<i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Available' : '<i class="bi bi-gear me-1"></i>Maintenance' ?>
            </span>
          </div>

          <h3 style="font-size:1.2rem;margin-bottom:.4rem;"><?= esc($court['nama_lapangan']) ?></h3>
          <p style="font-size:.85rem;color:var(--muted);flex-grow:1;line-height:1.6;">
            <?= esc(substr($court['deskripsi'] ?? '', 0, 100)) ?>…
          </p>

          <!-- Fasilitas -->
          <?php if ($court['fasilitas']): ?>
          <div class="my-2">
            <?php foreach (explode(',', $court['fasilitas']) as $f): ?>
            <span class="fasilitas-tag"><?= esc(trim($f)) ?></span>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <!-- Price -->
          <div class="d-flex gap-2 align-items-center mt-3 mb-4">
            <span class="price-badge"><i class="bi bi-sun me-1"></i>Rp <?= number_format($court['harga_siang'],0,',','.') ?>/hr</span>
            <span class="price-badge" style="background:var(--tosca-dk);color:#fff;"><i class="bi bi-moon-stars me-1"></i>Rp <?= number_format($court['harga_malam'],0,',','.') ?>/hr</span>
          </div>

          <!-- CTA -->
          <?php if ($court['status'] === 'aktif'): ?>
          <a href="<?= base_url() ?>courts/<?= $court['id_lapangan'] ?>" class="btn btn-cs-primary w-100">
            View & Book <i class="bi bi-arrow-right ms-1"></i>
          </a>
          <?php else: ?>
          <button class="btn w-100" disabled style="background:#eee;color:#999;border-radius:25px;padding:.55rem;">Under Maintenance</button>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
