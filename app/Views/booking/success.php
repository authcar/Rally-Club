<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
  .success-hero {
    background: var(--ink);
    padding: 2.8rem 2rem 2.2rem;
    border-radius: 20px;
    text-align: center;
    color: #fff;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
  }
  /* subtle corner decoration */
  .success-hero::before {
    content: '';
    position: absolute;
    width: 220px; height: 220px;
    border-radius: 50%;
    background: rgba(126,200,200,.07);
    top: -60px; right: -60px;
  }
  .success-hero::after {
    content: '';
    position: absolute;
    width: 160px; height: 160px;
    border-radius: 50%;
    background: rgba(168,193,144,.06);
    bottom: -50px; left: -40px;
  }
  .check-ring {
    width: 64px; height: 64px; border-radius: 50%;
    background: rgba(126,200,200,.15);
    border: 2px solid rgba(126,200,200,.35);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 1.2rem;
  }
  .kode-bayar {
    display: inline-block;
    font-family: 'Playfair Display', serif;
    font-size: 1.9rem;
    letter-spacing: .18em;
    color: var(--yellow-d);
    font-weight: 700;
    background: rgba(255,255,255,.06);
    border: 1.5px solid rgba(212,201,122,.3);
    border-radius: 12px;
    padding: .5rem 1.6rem;
    margin: .4rem 0;
  }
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

  <div class="success-hero">
    <div class="check-ring" style="position:relative;z-index:1;">
      <i class="bi bi-check-lg" style="font-size:1.8rem;color:var(--tosca);"></i>
    </div>
    <h2 style="margin:0;font-size:1.8rem;letter-spacing:.01em;position:relative;z-index:1;">Booking Confirmed!</h2>
    <p style="opacity:.55;margin:.4rem 0 1.4rem;font-size:.88rem;position:relative;z-index:1;">Show this code when you arrive at the venue</p>
    <div class="kode-bayar" style="position:relative;z-index:1;"><?= esc($booking['kode_bayar']) ?></div>
    <p style="font-size:.75rem;opacity:.4;margin-top:.7rem;letter-spacing:.06em;text-transform:uppercase;position:relative;z-index:1;">Keep this code safe</p>
  </div>

  <div class="cs-card p-4 mb-4">
    <h3 style="font-size:1.2rem;margin-bottom:1rem;">Booking Details</h3>
    <div class="info-box">
      <div class="info-row"><span class="info-label">Court</span><span class="info-val"><?= esc($booking['nama_lapangan']) ?></span></div>
      <div class="info-row"><span class="info-label">Type</span><span class="info-val"><?= ucfirst($booking['jenis']) ?></span></div>
      <div class="info-row"><span class="info-label">Play Date</span><span class="info-val"><?= date('l, d F Y', strtotime($booking['tanggal_main'])) ?></span></div>
      <div class="info-row">
        <span class="info-label">Time Slots</span>
        <span class="info-val">
          <?php foreach ($slots as $s): ?>
          <span style="background:var(--tosca);color:var(--tosca-dk);border-radius:8px;padding:2px 8px;font-size:.78rem;margin-left:4px;"><?= substr($s['jam_ke'],0,5) ?></span>
          <?php endforeach; ?>
        </span>
      </div>
      <?php if (! empty($tambahan)): ?>
      <div class="info-row">
        <span class="info-label">Add-ons</span>
        <span class="info-val" style="text-align:right;">
          <?php foreach ($tambahan as $t): ?>
          <div><?= esc($t['nama_item']) ?> <small>Rp <?= number_format($t['subtotal'],0,',','.') ?></small></div>
          <?php endforeach; ?>
        </span>
      </div>
      <?php endif; ?>
      <div class="info-row"><span class="info-label">Status</span><span class="info-val">
        <span class="status-<?= $booking['status_pembayaran'] ?>">
          <?= $booking['status_pembayaran']==='lunas' ? 'Paid' : ($booking['status_pembayaran']==='ditolak' ? 'Rejected' : 'Pending') ?>
        </span>
      </span></div>
      <div class="info-row" style="margin-top:.4rem;">
        <span class="info-label" style="font-weight:700;color:var(--ink);">Total Payment</span>
        <span style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--tosca-dk);">
          Rp <?= number_format($booking['total_bayar'],0,',','.') ?>
        </span>
      </div>
    </div>
  </div>

  <?php if ($booking['status_pembayaran'] === 'menunggu'): ?>
  <div class="cs-card p-4 mb-4">
    <h3 style="font-size:1.1rem;margin-bottom:.8rem;"><i class="bi bi-credit-card me-2"></i>Payment Instructions</h3>
    <div style="background:var(--yellow);border-radius:10px;padding:1rem 1.2rem;font-size:.9rem;margin-bottom:1rem;">
      <p class="mb-1"><strong>Transfer to:</strong></p>
      <p class="mb-1">Bank BCA — Account No: <strong>1234567890</strong></p>
      <p class="mb-1">Account name: <strong>Rally Club</strong></p>
      <p class="mb-0">Amount: <strong>Rp <?= number_format($booking['total_bayar'],0,',','.') ?></strong></p>
    </div>
    <p style="font-size:.84rem;color:var(--muted);">After transferring, upload your payment proof below. Admin will verify within 24 hours.</p>

    <?php if ($booking['bukti_bayar']): ?>
    <div style="background:#eaf5e9;border:1px solid var(--matcha-d);border-radius:10px;padding:1rem;margin-top:.8rem;">
      <i class="bi bi-check-circle me-2" style="color:var(--matcha-d);"></i>
      Payment proof uploaded. Awaiting admin confirmation.
    </div>
    <?php else: ?>
    <form action="<?= base_url() ?>booking/upload/<?= $booking['id_pemesanan'] ?>" method="post" enctype="multipart/form-data" class="mt-3">
      <?= csrf_field() ?>
      <label class="upload-zone d-block" for="buktiFile">
        <i class="bi bi-cloud-upload" style="font-size:2rem;color:var(--tosca-d);"></i>
        <p style="margin:.5rem 0 0;font-size:.9rem;color:var(--muted);">Click or drag your transfer receipt here</p>
        <p style="font-size:.78rem;color:#ccc;">JPG, PNG, WebP · max 2MB</p>
        <input type="file" id="buktiFile" name="bukti_bayar" accept="image/*" style="display:none;" onchange="document.getElementById('uploadBtn').click()"/>
      </label>
      <button id="uploadBtn" type="submit" class="btn btn-cs-primary w-100 mt-3" style="border-radius:25px;">
        <i class="bi bi-upload me-2"></i>Upload Payment Proof
      </button>
    </form>
    <?php endif; ?>
  </div>
  <?php elseif ($booking['status_pembayaran'] === 'lunas'): ?>
  <div style="background:#eaf5e9;border:1px solid var(--matcha-d);border-radius:12px;padding:1.2rem 1.4rem;">
    <i class="bi bi-check-circle-fill me-2" style="color:var(--matcha-d);font-size:1.1rem;"></i>
    <strong>Payment confirmed!</strong> Your court is ready. Don't forget to bring your booking code.
  </div>
  <?php endif; ?>

  <div class="d-flex gap-2 mt-4">
    <a href="<?= base_url() ?>booking/history" class="btn btn-cs-outline"><i class="bi bi-clock-history me-1"></i>History</a>
    <a href="<?= base_url() ?>courts" class="btn btn-cs-primary"><i class="bi bi-plus-circle me-1"></i>Book Again</a>
  </div>
</div>
<?= $this->endSection() ?>
