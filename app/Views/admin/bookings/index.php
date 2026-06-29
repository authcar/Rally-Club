<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="cs-content">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
      <p class="section-label mb-0">Management</p>
      <h2 style="font-size:1.5rem;margin:0;">All Bookings</h2>
    </div>
    <!-- Filter tabs -->
    <div class="d-flex gap-2">
      <?php foreach ([''=>'All','menunggu'=>'Pending','lunas'=>'Paid','ditolak'=>'Rejected'] as $val => $label): ?>
      <a href="<?= base_url() ?>admin/bookings<?= $val ? '?status='.$val : '' ?>"
        style="font-size:.8rem;font-weight:700;padding:.35rem .9rem;border-radius:16px;text-decoration:none;
        background:<?= $status===$val ? 'var(--tosca-dk)' : 'transparent' ?>;
        color:<?= $status===$val ? '#fff' : 'var(--muted)' ?>;
        border:1.5px solid <?= $status===$val ? 'var(--tosca-dk)' : 'rgba(0,0,0,.12)' ?>;">
        <?= $label ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="cs-card" style="overflow-x:auto;">
    <table class="cs-table">
      <thead>
        <tr><th>#</th><th>Player</th><th>Court</th><th>Play Date</th><th>Pay Code</th><th>Total</th><th>Proof</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($bookings)): ?>
        <tr><td colspan="9" style="text-align:center;padding:3rem;color:var(--muted);">No bookings found.</td></tr>
        <?php else: ?>
        <?php foreach ($bookings as $b): ?>
        <tr>
          <td style="font-size:.8rem;color:var(--muted);">#<?= $b['id_pemesanan'] ?></td>
          <td>
            <div style="font-weight:700;font-size:.88rem;"><?= esc($b['nama_user']) ?></div>
            <div style="font-size:.75rem;color:var(--muted);"><?= esc($b['no_telp']) ?></div>
          </td>
          <td style="font-size:.85rem;"><?= esc($b['nama_lapangan']) ?><br><small style="color:var(--muted);"><?= ucfirst($b['jenis']) ?></small></td>
          <td style="font-size:.85rem;"><?= date('d M Y', strtotime($b['tanggal_main'])) ?></td>
          <td><code style="font-size:.78rem;background:var(--cream);padding:2px 6px;border-radius:5px;"><?= esc($b['kode_bayar']) ?></code></td>
          <td style="font-weight:700;font-size:.88rem;">Rp <?= number_format($b['total_bayar'],0,',','.') ?></td>
          <td>
            <?php if ($b['bukti_bayar']): ?>
            <a href="<?= base_url() ?>uploads/bukti/<?= esc($b['bukti_bayar']) ?>" target="_blank"
              style="font-size:.78rem;color:var(--tosca-dk);font-weight:700;text-decoration:none;">
              <i class="bi bi-image me-1"></i>Lihat
            </a>
            <?php else: ?>
            <span style="font-size:.78rem;color:#ccc;">Not uploaded</span>
            <?php endif; ?>
          </td>
          <td>
            <span style="font-size:.75rem;font-weight:700;border-radius:12px;padding:3px 9px;
              background:<?= $b['status_pembayaran']==='lunas' ? '#eaf5e9' : ($b['status_pembayaran']==='ditolak' ? '#fbeaea' : '#fff9c4') ?>;
              color:<?= $b['status_pembayaran']==='lunas' ? '#2d6a2d' : ($b['status_pembayaran']==='ditolak' ? '#8b2020' : '#7a5800') ?>;
              border:1px solid <?= $b['status_pembayaran']==='lunas' ? 'var(--matcha-d)' : ($b['status_pembayaran']==='ditolak' ? '#d08080' : '#e0c860') ?>;">
              <?= ucfirst($b['status_pembayaran']) ?>
            </span>
          </td>
          <td>
            <div class="d-flex gap-1 flex-wrap">
              <a href="<?= base_url() ?>admin/bookings/detail/<?= $b['id_pemesanan'] ?>" class="btn btn-cs-outline" style="font-size:.72rem;padding:.25rem .6rem;">Detail</a>
              <?php if ($b['status_pembayaran'] === 'menunggu'): ?>
              <form action="<?= base_url() ?>admin/bookings/approve/<?= $b['id_pemesanan'] ?>" method="post" style="margin:0;">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-cs-success" style="font-size:.72rem;padding:.25rem .6rem;"
                  onclick="return confirm('Confirm this payment?')"><i class="bi bi-check me-1"></i>Paid</button>
              </form>
              <button type="button" class="btn btn-cs-danger" style="font-size:.72rem;padding:.25rem .6rem;"
                data-bs-toggle="modal" data-bs-target="#rejectModal" data-id="<?= $b['id_pemesanan'] ?>">
                <i class="bi bi-x me-1"></i>Reject
              </button>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Reject modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <form action="" method="post" id="rejectForm">
      <?= csrf_field() ?>
      <div class="modal-content" style="border-radius:14px;border:none;">
        <div class="modal-header" style="border-bottom:1px solid rgba(0,0,0,.08);">
          <h5 class="modal-title" style="font-family:'Playfair Display',serif;font-size:1.1rem;">Reject Payment</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label style="font-size:.82rem;font-weight:700;color:var(--muted);display:block;margin-bottom:.4rem;">Rejection note:</label>
          <textarea name="catatan" rows="3" class="form-control" style="border-radius:10px;border:1.5px solid rgba(0,0,0,.12);">Payment proof is invalid or unreadable.</textarea>
        </div>
        <div class="modal-footer" style="border-top:1px solid rgba(0,0,0,.08);">
          <button type="button" class="btn btn-cs-outline" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-cs-danger">Reject</button>
        </div>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const rejectModal = document.getElementById('rejectModal');
rejectModal.addEventListener('show.bs.modal', e => {
  const id = e.relatedTarget.dataset.id;
  document.getElementById('rejectForm').action = `/admin/bookings/reject/${id}`;
});
</script>
<?= $this->endSection() ?>
