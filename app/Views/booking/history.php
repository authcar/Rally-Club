<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="container my-5">
  <p class="section-label">Akun Saya</p>
  <h1 style="font-size:2rem;margin-bottom:.4rem;">Riwayat Pemesanan</h1>
  <p style="color:var(--muted);margin-bottom:2rem;">Semua pemesanan lapangan yang pernah kamu buat.</p>

  <?php if (empty($bookings)): ?>
  <div class="text-center py-5" style="background:#fff;border-radius:16px;">
    <div style="font-size:4rem;margin-bottom:1rem;">📋</div>
    <h3 style="color:var(--muted);">Belum ada pemesanan</h3>
    <p style="color:var(--muted);">Yuk booking lapangan sekarang!</p>
    <a href="<?= base_url() ?>courts" class="btn btn-cs-primary mt-2">Lihat Lapangan</a>
  </div>
  <?php else: ?>
  <div class="row g-3">
    <?php foreach ($bookings as $b): ?>
    <div class="col-12">
      <div class="cs-card p-0 overflow-hidden">
        <div style="display:flex;align-items:stretch;gap:0;flex-wrap:wrap;">
          <!-- Left accent bar -->
          <div style="width:6px;background:<?= $b['status_pembayaran']==='lunas' ? 'var(--matcha-d)' : ($b['status_pembayaran']==='ditolak' ? '#d08080' : 'var(--yellow-d)') ?>;flex-shrink:0;"></div>

          <!-- Court thumb -->
          <?php if ($b['foto']): ?>
          <img src="<?= base_url() ?>uploads/courts/<?= esc($b['foto']) ?>" style="width:100px;object-fit:cover;" alt=""/>
          <?php else: ?>
          <div style="width:100px;background:<?= $b['jenis']==='indoor' ? 'linear-gradient(135deg,var(--tosca),var(--tosca-dk))' : 'linear-gradient(135deg,var(--matcha),var(--tosca-d))' ?>;display:flex;align-items:center;justify-content:center;font-size:2rem;flex-shrink:0;">🎾</div>
          <?php endif; ?>

          <!-- Info -->
          <div style="flex:1;padding:1rem 1.2rem;">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
              <div>
                <h4 style="font-size:1rem;margin:0;"><?= esc($b['nama_lapangan']) ?></h4>
                <p style="font-size:.83rem;color:var(--muted);margin:.2rem 0 0;">
                  <?= date('D, d M Y', strtotime($b['tanggal_main'])) ?>
                  · Kode: <strong><?= esc($b['kode_bayar']) ?></strong>
                </p>
              </div>
              <div class="text-end">
                <div style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:var(--tosca-dk);">
                  Rp <?= number_format($b['total_bayar'],0,',','.') ?>
                </div>
                <span class="badge-<?= $b['status_pembayaran'] ?>"
                  style="font-size:.75rem;border-radius:20px;padding:3px 12px;font-weight:700;
                  background:<?= $b['status_pembayaran']==='lunas' ? '#eaf5e9' : ($b['status_pembayaran']==='ditolak' ? '#fbeaea' : '#fff9c4') ?>;
                  color:<?= $b['status_pembayaran']==='lunas' ? '#2d6a2d' : ($b['status_pembayaran']==='ditolak' ? '#8b2020' : '#7a5800') ?>;
                  border:1px solid <?= $b['status_pembayaran']==='lunas' ? 'var(--matcha-d)' : ($b['status_pembayaran']==='ditolak' ? '#d08080' : '#e0c860') ?>;">
                  <?= ucfirst($b['status_pembayaran']) ?>
                </span>
              </div>
            </div>
            <a href="<?= base_url() ?>booking/success/<?= $b['id_pemesanan'] ?>" class="btn btn-cs-outline mt-2" style="font-size:.78rem;padding:.3rem .8rem;">
              Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
