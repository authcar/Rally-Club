<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="cs-content">
  <a href="<?= base_url() ?>admin/bookings" style="color:var(--tosca-dk);text-decoration:none;font-size:.88rem;"><i class="bi bi-arrow-left me-1"></i>Back to Bookings</a>

  <div class="row mt-3 g-4">
    <div class="col-lg-7">
      <div class="cs-card p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <h2 style="font-size:1.3rem;margin:0;">Booking #<?= $booking['id_pemesanan'] ?></h2>
          <span style="font-size:.82rem;font-weight:700;border-radius:16px;padding:4px 14px;
            background:<?= $booking['status_pembayaran']==='lunas' ? '#eaf5e9' : ($booking['status_pembayaran']==='ditolak' ? '#fbeaea' : '#fff9c4') ?>;
            color:<?= $booking['status_pembayaran']==='lunas' ? '#2d6a2d' : ($booking['status_pembayaran']==='ditolak' ? '#8b2020' : '#7a5800') ?>;
            border:1px solid <?= $booking['status_pembayaran']==='lunas' ? 'var(--matcha-d)' : ($booking['status_pembayaran']==='ditolak' ? '#d08080' : '#e0c860') ?>;">
            <?= ucfirst($booking['status_pembayaran']) ?>
          </span>
        </div>

        <div style="background:var(--cream);border-radius:12px;padding:1.1rem 1.3rem;margin-bottom:1.2rem;">
          <p style="font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:.8rem;">Player Information</p>
          <div style="display:flex;justify-content:space-between;font-size:.9rem;padding:.4rem 0;border-bottom:1px solid rgba(0,0,0,.06);"><span style="color:var(--muted);">Name</span><strong><?= esc($booking['nama_user']) ?></strong></div>
          <div style="display:flex;justify-content:space-between;font-size:.9rem;padding:.4rem 0;border-bottom:1px solid rgba(0,0,0,.06);"><span style="color:var(--muted);">Email</span><span><?= esc($booking['email']) ?></span></div>
          <div style="display:flex;justify-content:space-between;font-size:.9rem;padding:.4rem 0;"><span style="color:var(--muted);">Phone</span><span><?= esc($booking['no_telp']) ?></span></div>
        </div>

        <div style="background:var(--cream);border-radius:12px;padding:1.1rem 1.3rem;margin-bottom:1.2rem;">
          <p style="font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:.8rem;">Booking Details</p>
          <div style="display:flex;justify-content:space-between;font-size:.9rem;padding:.4rem 0;border-bottom:1px solid rgba(0,0,0,.06);"><span style="color:var(--muted);">Court</span><strong><?= esc($booking['nama_lapangan']) ?> (<?= ucfirst($booking['jenis']) ?>)</strong></div>
          <div style="display:flex;justify-content:space-between;font-size:.9rem;padding:.4rem 0;border-bottom:1px solid rgba(0,0,0,.06);"><span style="color:var(--muted);">Play Date</span><strong><?= date('l, d F Y', strtotime($booking['tanggal_main'])) ?></strong></div>
          <div style="display:flex;justify-content:space-between;font-size:.9rem;padding:.4rem 0;border-bottom:1px solid rgba(0,0,0,.06);"><span style="color:var(--muted);">Pay Code</span><code style="background:#fff;padding:2px 8px;border-radius:5px;"><?= esc($booking['kode_bayar']) ?></code></div>
          <div style="padding:.4rem 0;">
            <span style="color:var(--muted);font-size:.9rem;">Time Slots:</span>
            <div style="margin-top:.4rem;">
              <?php foreach ($slots as $s): ?>
              <span style="display:inline-block;background:<?= $s['tipe_harga']==='malam' ? 'var(--ink)' : 'var(--tosca)' ?>;color:<?= $s['tipe_harga']==='malam' ? '#fff' : 'var(--tosca-dk)' ?>;border-radius:8px;padding:3px 10px;font-size:.8rem;font-weight:700;margin:2px;">
                <?= substr($s['jam_ke'],0,5) ?> (<?= ucfirst($s['tipe_harga']) ?> · Rp <?= number_format($s['harga_slot'],0,',','.') ?>)
              </span>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <?php if (! empty($tambahan)): ?>
        <div style="background:var(--cream);border-radius:12px;padding:1.1rem 1.3rem;margin-bottom:1.2rem;">
          <p style="font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:.8rem;">Add-ons</p>
          <?php foreach ($tambahan as $t): ?>
          <div style="display:flex;justify-content:space-between;font-size:.9rem;padding:.3rem 0;border-bottom:1px solid rgba(0,0,0,.05);">
            <span><?= esc($t['nama_item']) ?> ×<?= $t['qty'] ?></span>
            <strong>Rp <?= number_format($t['subtotal'],0,',','.') ?></strong>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div style="background:var(--yellow);border-radius:12px;padding:1rem 1.3rem;display:flex;justify-content:space-between;align-items:center;">
          <span style="font-weight:700;">Total Payment</span>
          <span style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--tosca-dk);">
            Rp <?= number_format($booking['total_bayar'],0,',','.') ?>
          </span>
        </div>
      </div>
    </div>

    <!-- Right: Bukti + Actions -->
    <div class="col-lg-5">
      <div class="cs-card p-4 mb-3">
        <h3 style="font-size:1rem;margin-bottom:1rem;"><i class="bi bi-image me-2"></i>Payment Proof</h3>
        <?php if ($booking['bukti_bayar']): ?>
        <img src="<?= base_url() ?>uploads/bukti/<?= esc($booking['bukti_bayar']) ?>" class="img-fluid" style="border-radius:10px;width:100%;" alt="Payment Proof"/>
        <?php else: ?>
        <div style="background:var(--cream);border-radius:10px;padding:2rem;text-align:center;color:var(--muted);">
          <i class="bi bi-image" style="font-size:2.5rem;"></i>
          <p style="margin:.5rem 0 0;font-size:.88rem;">No proof uploaded yet</p>
        </div>
        <?php endif; ?>
      </div>

      <?php if ($booking['status_pembayaran'] === 'menunggu'): ?>
      <div class="cs-card p-4">
        <h3 style="font-size:1rem;margin-bottom:1rem;"><i class="bi bi-shield-check me-2"></i>Validation Actions</h3>
        <form action="<?= base_url() ?>admin/bookings/approve/<?= $booking['id_pemesanan'] ?>" method="post" class="mb-2">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-cs-success w-100" style="border-radius:20px;padding:.55rem;"
            onclick="return confirm('Confirm this payment as PAID?')">
            <i class="bi bi-check-circle me-2"></i>Confirm as Paid
          </button>
        </form>
        <form action="<?= base_url() ?>admin/bookings/reject/<?= $booking['id_pemesanan'] ?>" method="post">
          <?= csrf_field() ?>
          <textarea name="catatan" rows="2" class="form-control mb-2" style="border-radius:10px;border:1.5px solid rgba(0,0,0,.12);font-size:.85rem;" placeholder="Rejection reason...">Payment proof is invalid.</textarea>
          <button type="submit" class="btn btn-cs-danger w-100" style="border-radius:20px;padding:.55rem;"
            onclick="return confirm('Are you sure you want to reject this payment?')">
            <i class="bi bi-x-circle me-2"></i>Reject Payment
          </button>
        </form>
      </div>
      <?php elseif ($booking['catatan_admin']): ?>
      <div class="cs-card p-4">
        <p style="font-size:.82rem;font-weight:700;color:var(--muted);">Admin Note:</p>
        <p style="font-size:.9rem;color:var(--ink);"><?= esc($booking['catatan_admin']) ?></p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
