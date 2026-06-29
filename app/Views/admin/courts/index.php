<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="cs-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <p class="section-label mb-0">Management</p>
      <h2 style="font-size:1.5rem;margin:0;">Courts List</h2>
    </div>
    <a href="<?= base_url() ?>admin/courts/create" class="btn btn-cs-primary"><i class="bi bi-plus me-1"></i>Add Court</a>
  </div>

  <div class="cs-card" style="overflow-x:auto;">
    <table class="cs-table">
      <thead>
        <tr><th>Court</th><th>Type</th><th>Day Price</th><th>Night Price</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($courts)): ?>
        <tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--muted);">No courts yet. <a href="<?= base_url() ?>admin/courts/create" style="color:var(--tosca-dk);">Add one now</a></td></tr>
        <?php else: ?>
        <?php foreach ($courts as $c): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:.8rem;">
              <?php if ($c['foto']): ?>
              <img src="<?= base_url() ?>uploads/courts/<?= esc($c['foto']) ?>" style="width:44px;height:44px;border-radius:8px;object-fit:cover;" alt=""/>
              <?php else: ?>
              <div style="width:44px;height:44px;border-radius:8px;background:linear-gradient(135deg,var(--tosca),var(--matcha-d));display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:#fff;"><i class="bi bi-grid-3x3"></i></div>
              <?php endif; ?>
              <div>
                <div style="font-weight:700;font-size:.9rem;"><?= esc($c['nama_lapangan']) ?></div>
                <div style="font-size:.75rem;color:var(--muted);"><?= esc(substr($c['deskripsi']??'',0,45)) ?>…</div>
              </div>
            </div>
          </td>
          <td><span style="font-size:.82rem;background:<?= $c['jenis']==='indoor' ? 'rgba(126,200,200,.2)' : 'rgba(168,193,144,.2)' ?>;color:<?= $c['jenis']==='indoor' ? 'var(--tosca-dk)' : 'var(--matcha-d)' ?>;border-radius:10px;padding:3px 10px;font-weight:700;"><?= ucfirst($c['jenis']) ?></span></td>
          <td style="font-weight:700;">Rp <?= number_format($c['harga_siang'],0,',','.') ?></td>
          <td style="font-weight:700;">Rp <?= number_format($c['harga_malam'],0,',','.') ?></td>
          <td>
            <span style="font-size:.8rem;font-weight:700;border-radius:12px;padding:3px 10px;
              background:<?= $c['status']==='aktif' ? '#eaf5e9' : '#f5f5f5' ?>;
              color:<?= $c['status']==='aktif' ? '#2d6a2d' : '#555' ?>;
              border:1px solid <?= $c['status']==='aktif' ? 'var(--matcha-d)' : '#ccc' ?>;">
              <?= $c['status'] === 'aktif' ? '<i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Active' : '<i class="bi bi-gear me-1"></i>Maintenance' ?>
            </span>
          </td>
          <td>
            <div class="d-flex gap-1 flex-wrap">
              <a href="<?= base_url() ?>admin/courts/edit/<?= $c['id_lapangan'] ?>" class="btn btn-cs-outline" style="font-size:.75rem;padding:.28rem .7rem;">Edit</a>
              <form action="<?= base_url() ?>admin/courts/toggle/<?= $c['id_lapangan'] ?>" method="post" style="margin:0;">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-cs-primary" style="font-size:.75rem;padding:.28rem .7rem;background:<?= $c['status']==='aktif' ? '#c8860a' : 'var(--matcha-d)' ?>;">
                  <?= $c['status']==='aktif' ? 'Set Maintenance' : 'Activate' ?>
                </button>
              </form>
              <form action="<?= base_url() ?>admin/courts/delete/<?= $c['id_lapangan'] ?>" method="post" style="margin:0;" onsubmit="return confirm('Delete this court?')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-cs-danger" style="font-size:.75rem;padding:.28rem .7rem;">Delete</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
