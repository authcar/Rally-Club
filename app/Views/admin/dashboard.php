<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="cs-content">

  <!-- Stats row -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="cs-stat-card">
        <div style="font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:.4rem;">Pending Validation</div>
        <div class="cs-stat-num" style="color:#c8860a;"><?= $stats['menunggu'] ?></div>
        <a href="<?= base_url() ?>admin/bookings?status=menunggu" style="font-size:.8rem;color:var(--tosca-dk);text-decoration:none;">View all →</a>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="cs-stat-card">
        <div style="font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:.4rem;">Paid Bookings</div>
        <div class="cs-stat-num" style="color:var(--matcha-d);"><?= $stats['lunas'] ?></div>
        <a href="<?= base_url() ?>admin/bookings?status=lunas" style="font-size:.8rem;color:var(--tosca-dk);text-decoration:none;">View all →</a>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="cs-stat-card">
        <div style="font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:.4rem;">Today's Bookings</div>
        <div class="cs-stat-num" style="color:var(--tosca-dk);"><?= $stats['hari_ini'] ?></div>
        <span style="font-size:.8rem;color:var(--muted);"><?= date('d F Y') ?></span>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="cs-stat-card">
        <div style="font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:.4rem;">Total Revenue</div>
        <div class="cs-stat-num" style="color:var(--ink);font-size:1.4rem;">Rp&nbsp;<?= number_format($stats['pendapatan'],0,',','.') ?></div>
        <span style="font-size:.8rem;color:var(--muted);">From paid bookings</span>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- Pending bookings -->
    <div class="col-lg-7">
      <div class="cs-card">
        <div style="padding:1.2rem 1.4rem;border-bottom:1px solid rgba(0,0,0,.07);display:flex;justify-content:space-between;align-items:center;">
          <h3 style="font-size:1rem;margin:0;"><i class="bi bi-hourglass-split me-2"></i>Pending Validation</h3>
          <a href="<?= base_url() ?>admin/bookings?status=menunggu" style="font-size:.8rem;color:var(--tosca-dk);text-decoration:none;">View all</a>
        </div>
        <?php if (empty($pending)): ?>
        <div style="padding:2.5rem;text-align:center;color:var(--muted);">
          <i class="bi bi-check-circle" style="font-size:2.5rem;color:var(--matcha);"></i>
          <p style="margin:.8rem 0 0;font-size:.9rem;">No payments pending validation</p>
        </div>
        <?php else: ?>
        <table class="cs-table">
          <thead>
            <tr>
              <th>Player</th>
              <th>Court</th>
              <th>Date</th>
              <th>Total</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (array_slice($pending, 0, 6) as $p): ?>
            <tr>
              <td>
                <div style="font-weight:700;font-size:.88rem;"><?= esc($p['nama_user']) ?></div>
                <div style="font-size:.75rem;color:var(--muted);"><?= esc($p['kode_bayar']) ?></div>
              </td>
              <td style="font-size:.85rem;"><?= esc($p['nama_lapangan']) ?></td>
              <td style="font-size:.82rem;color:var(--muted);"><?= date('d M', strtotime($p['tanggal_main'])) ?></td>
              <td style="font-weight:700;font-size:.88rem;color:var(--tosca-dk);">Rp <?= number_format($p['total_bayar'],0,',','.') ?></td>
              <td>
                <a href="<?= base_url() ?>admin/bookings/detail/<?= $p['id_pemesanan'] ?>" class="btn-cs-outline btn" style="font-size:.75rem;padding:.28rem .7rem;">Review</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>
    </div>

    <!-- Courts quick view -->
    <div class="col-lg-5">
      <div class="cs-card">
        <div style="padding:1.2rem 1.4rem;border-bottom:1px solid rgba(0,0,0,.07);display:flex;justify-content:space-between;align-items:center;">
          <h3 style="font-size:1rem;margin:0;"><i class="bi bi-building me-2"></i>Court Status</h3>
          <a href="<?= base_url() ?>admin/courts" style="font-size:.8rem;color:var(--tosca-dk);text-decoration:none;">Manage</a>
        </div>
        <div style="padding:1rem;">
          <?php foreach ($courts as $c): ?>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:.65rem 0;border-bottom:1px solid rgba(0,0,0,.05);">
            <div>
              <div style="font-size:.9rem;font-weight:700;color:var(--ink);"><?= esc($c['nama_lapangan']) ?></div>
              <div style="font-size:.75rem;color:var(--muted);"><?= ucfirst($c['jenis']) ?> · Rp <?= number_format($c['harga_siang'],0,',','.') ?>/jam</div>
            </div>
            <div style="display:flex;align-items:center;gap:.5rem;">
              <span style="font-size:.72rem;font-weight:700;border-radius:10px;padding:2px 9px;
                background:<?= $c['status']==='aktif' ? '#eaf5e9' : '#f5f5f5' ?>;
                color:<?= $c['status']==='aktif' ? '#2d6a2d' : '#555' ?>;
                border:1px solid <?= $c['status']==='aktif' ? 'var(--matcha-d)' : '#ccc' ?>;">
                <?= $c['status'] === 'aktif' ? '<i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Active' : '<i class="bi bi-gear me-1"></i>Maint.' ?>
              </span>
              <form action="<?= base_url() ?>admin/courts/toggle/<?= $c['id_lapangan'] ?>" method="post" style="margin:0;">
                <?= csrf_field() ?>
                <button type="submit" title="Toggle status" style="background:none;border:none;cursor:pointer;font-size:.8rem;color:var(--muted);">
                  <i class="bi bi-toggle2-<?= $c['status']==='aktif' ? 'on' : 'off' ?>"></i>
                </button>
              </form>
            </div>
          </div>
          <?php endforeach; ?>
          <a href="<?= base_url() ?>admin/courts/create" class="btn btn-cs-primary mt-3 w-100" style="font-size:.85rem;">
            <i class="bi bi-plus me-1"></i>Add Court
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent bookings table -->
  <div class="cs-card mt-4">
    <div style="padding:1.2rem 1.4rem;border-bottom:1px solid rgba(0,0,0,.07);">
      <h3 style="font-size:1rem;margin:0;"><i class="bi bi-calendar2-week me-2"></i>Recent Bookings</h3>
    </div>
    <div style="overflow-x:auto;">
      <table class="cs-table">
        <thead>
          <tr><th>ID</th><th>Player</th><th>Court</th><th>Play Date</th><th>Total</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach ($recent as $r): ?>
          <tr>
            <td style="font-size:.8rem;color:var(--muted);">#<?= $r['id_pemesanan'] ?></td>
            <td>
              <div style="font-weight:700;font-size:.88rem;"><?= esc($r['nama_user']) ?></div>
              <div style="font-size:.75rem;color:var(--muted);"><?= esc($r['email']) ?></div>
            </td>
            <td style="font-size:.85rem;"><?= esc($r['nama_lapangan']) ?></td>
            <td style="font-size:.82rem;"><?= date('d M Y', strtotime($r['tanggal_main'])) ?></td>
            <td style="font-weight:700;font-size:.88rem;">Rp <?= number_format($r['total_bayar'],0,',','.') ?></td>
            <td>
              <span style="font-size:.75rem;font-weight:700;border-radius:12px;padding:3px 10px;
                background:<?= $r['status_pembayaran']==='lunas' ? '#eaf5e9' : ($r['status_pembayaran']==='ditolak' ? '#fbeaea' : '#fff9c4') ?>;
                color:<?= $r['status_pembayaran']==='lunas' ? '#2d6a2d' : ($r['status_pembayaran']==='ditolak' ? '#8b2020' : '#7a5800') ?>;
                border:1px solid <?= $r['status_pembayaran']==='lunas' ? 'var(--matcha-d)' : ($r['status_pembayaran']==='ditolak' ? '#d08080' : '#e0c860') ?>;">
                <?= ucfirst($r['status_pembayaran']) ?>
              </span>
            </td>
            <td><a href="<?= base_url() ?>admin/bookings/detail/<?= $r['id_pemesanan'] ?>" class="btn-cs-outline btn" style="font-size:.75rem;padding:.25rem .65rem;">View</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<?= $this->endSection() ?>
