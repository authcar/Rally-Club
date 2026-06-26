<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
  .success-hero { background: linear-gradient(135deg, var(--tosca-dk), var(--matcha-d)); padding: 2.5rem; border-radius: 16px; text-align: center; color: #fff; margin-bottom: 2rem; }
  .kode-bayar { font-family: 'Playfair Display', serif; font-size: 2rem; letter-spacing: .15em; color: var(--yellow-d); font-weight: 700; }
  .info-box { background: var(--cream); border: 1px solid rgba(0,0,0,.08); border-radius: 12px; padding: 1.2rem 1.4rem; }
  .info-row { display: flex; justify-content: space-between; padding: .5rem 0; border-bottom: 1px solid rgba(0,0,0,.06); font-size: .9rem; }
  .info-row:last-child { border-bottom: none; }
  .info-label { color: var(--muted); }
  .info-val { font-weight: 700; color: var(--ink); text-align: right; }
  .status-menunggu { background: #fff9c4; color: #7a5800; border: 1px solid #e0c860; border-radius: 20px; padding: 4px 14px; font-size: .82rem; font-weight: 700; }
  .status-lunas    { background: #eaf5e9; color: #2d6a2d; border: 1px solid var(--matcha-d); border-radius: 20px; padding: 4px 14px; font-size: .82rem; font-weight: 700; }
  .upload-zone { border: 2px dashed var(--tosca); border-radius: 14px; padding: 2rem; text-align: center; background: rgba(126,200,200,.06); cursor: pointer; transition: background .2s; }
  .upload-zone:hover { background: rgba(126,200,200,.12); }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container my-5" style="max-width:680px;">

  <!-- Success banner -->
  <div class="success-hero">
    <div style="font-size:3.5rem;margin-bottom:.8rem;">🎉</div>
    <h2 style="margin:0;">Pemesanan Berhasil!</h2>
    <p style="opacity:.85;margin:.5rem 0 1.2rem;">Tunjukkan kode berikut saat datang ke venue</p>
    <div class="kode-bayar"><?= esc($booking['kode_bayar']) ?></div>
    <p style="font-size:.8rem;opacity:.7;margin-top:.5rem;">Simpan kode ini baik-baik</p>
  </div>

  <!-- Booking detail -->
  <div class="cs-card p-4 mb-4">
    <h3 style="font-size:1.2rem;margin-bottom:1rem;">Detail Pemesanan</h3>
    <div class="info-box">
      <div class="info-row"><span class="info-label">Lapangan</span><span class="info-val"><?= esc($booking['nama_lapangan']) ?></span></div>
      <div class="info-row"><span class="info-label">Jenis</span><span class="info-val"><?= ucfirst($booking['jenis']) ?></span></div>
      <div class="info-row"><span class="info-label">Tanggal Main</span><span class="info-val"><?= date('l, d F Y', strtotime($booking['tanggal_main'])) ?></span></div>
      <div class="info-row">
        <span class="info-label">Slot Jam</span>
        <span class="info-val">
          <?php foreach ($slots as $s): ?>
          <span style="background:var(--tosca);color:var(--tosca-dk);border-radius:8px;padding:2px 8px;font-size:.78rem;margin-left:4px;"><?= substr($s['jam_ke'],0,5) ?></span>
          <?php endforeach; ?>
        </span>
      </div>
      <?php if (! empty($tambahan)): ?>
      <div class="info-row">
        <span class="info-label">Tambahan</span>
        <span class="info-val" style="text-align:right;">
          <?php foreach ($tambahan as $t): ?>
          <div><?= esc($t['nama_item']) ?> <small>Rp <?= number_format($t['subtotal'],0,',','.') ?></small></div>
          <?php endforeach; ?>
        </span>
      </div>
      <?php endif; ?>
      <div class="info-row"><span class="info-label">Status</span><span class="info-val"><span class="status-<?= $booking['status_pembayaran'] ?>"><?= ucfirst($booking['status_pembayaran']) ?></span></span></div>
      <div class="info-row" style="margin-top:.4rem;">
        <span class="info-label" style="font-weight:700;color:var(--ink);">Total Pembayaran</span>
        <span style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--tosca-dk);">
          Rp <?= number_format($booking['total_bayar'],0,',','.') ?>
        </span>
      </div>
    </div>
  </div>

  <!-- Payment instruction -->
  <?php if ($booking['status_pembayaran'] === 'menunggu'): ?>
  <div class="cs-card p-4 mb-4">
    <h3 style="font-size:1.1rem;margin-bottom:.8rem;">💳 Instruksi Pembayaran</h3>
    <div style="background:var(--yellow);border-radius:10px;padding:1rem 1.2rem;font-size:.9rem;margin-bottom:1rem;">
      <p class="mb-1"><strong>Transfer ke:</strong></p>
      <p class="mb-1">Bank BCA — No. Rekening: <strong>1234567890</strong></p>
      <p class="mb-1">Atas nama: <strong>CourtServe Tennis</strong></p>
      <p class="mb-0">Nominal: <strong>Rp <?= number_format($booking['total_bayar'],0,',','.') ?></strong></p>
    </div>
    <p style="font-size:.84rem;color:var(--muted);">Setelah transfer, upload bukti pembayaran di bawah ini. Admin akan memverifikasi dalam 1×24 jam.</p>

    <?php if ($booking['bukti_bayar']): ?>
    <div style="background:#eaf5e9;border:1px solid var(--matcha-d);border-radius:10px;padding:1rem;margin-top:.8rem;">
      <i class="bi bi-check-circle me-2" style="color:var(--matcha-d);"></i>
      Bukti pembayaran sudah diupload. Menunggu konfirmasi admin.
    </div>
    <?php else: ?>
    <!-- Upload form -->
    <form action="<?= base_url() ?>booking/upload/<?= $booking['id_pemesanan'] ?>" method="post" enctype="multipart/form-data" class="mt-3">
      <?= csrf_field() ?>
      <label class="upload-zone d-block" for="buktiFile">
        <i class="bi bi-cloud-upload" style="font-size:2rem;color:var(--tosca-d);"></i>
        <p style="margin:.5rem 0 0;font-size:.9rem;color:var(--muted);">Klik atau drag foto bukti transfer di sini</p>
        <p style="font-size:.78rem;color:#ccc;">JPG, PNG, WebP · maks 2MB</p>
        <input type="file" id="buktiFile" name="bukti_bayar" accept="image/*" style="display:none;" onchange="document.getElementById('uploadBtn').click()"/>
      </label>
      <button id="uploadBtn" type="submit" class="btn btn-cs-primary w-100 mt-3" style="border-radius:25px;">
        <i class="bi bi-upload me-2"></i>Upload Bukti Pembayaran
      </button>
    </form>
    <?php endif; ?>
  </div>
  <?php elseif ($booking['status_pembayaran'] === 'lunas'): ?>
  <div style="background:#eaf5e9;border:1px solid var(--matcha-d);border-radius:12px;padding:1.2rem 1.4rem;">
    <i class="bi bi-check-circle-fill me-2" style="color:var(--matcha-d);font-size:1.1rem;"></i>
    <strong>Pembayaran dikonfirmasi!</strong> Lapangan siap untukmu. Jangan lupa bawa kode pemesanan.
  </div>
  <?php endif; ?>

  <div class="d-flex gap-2 mt-4">
    <a href="<?= base_url() ?>booking/history" class="btn btn-cs-outline"><i class="bi bi-clock-history me-1"></i>Riwayat</a>
    <a href="<?= base_url() ?>courts" class="btn btn-cs-primary"><i class="bi bi-plus-circle me-1"></i>Pesan Lagi</a>
  </div>
</div>
<?= $this->endSection() ?>
