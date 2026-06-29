<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="cs-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <p class="section-label mb-0" style="font-size:.7rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--tosca-d);">Management</p>
      <h2 style="font-size:1.5rem;margin:0;">Add-on Rentals</h2>
      <p style="font-size:.85rem;color:var(--muted);margin:.2rem 0 0;">Racket, ball, coach rental, ballboy, etc.</p>
    </div>
    <button type="button" class="btn btn-cs-primary" data-bs-toggle="modal" data-bs-target="#addModal">
      <i class="bi bi-plus me-1"></i>Add Item
    </button>
  </div>

  <?php if (session()->has('errors')): ?>
  <div class="alert-cs-error mb-3">
    <?php foreach (session('errors') as $e): ?><div><i class="bi bi-dot"></i><?= esc($e) ?></div><?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="cs-card" style="overflow-x:auto;">
    <table class="cs-table">
      <thead>
        <tr><th>Item</th><th>Rental Price</th><th>Stock</th><th>Unit</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($tambahan)): ?>
        <tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--muted);">No add-on items yet. Add a racket, ball, or coach.</td></tr>
        <?php else: ?>
        <?php foreach ($tambahan as $t): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:.7rem;">
              <div style="width:40px;height:40px;border-radius:8px;background:rgba(126,200,200,.18);display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:var(--tosca-dk);"><i class="bi bi-box-seam"></i></div>
              <span style="font-weight:700;font-size:.9rem;"><?= esc($t['nama_item']) ?></span>
            </div>
          </td>
          <td style="font-weight:700;">Rp <?= number_format($t['harga_sewa'],0,',','.') ?></td>
          <td><?= (int) $t['stok'] ?></td>
          <td style="color:var(--muted);"><?= esc($t['satuan']) ?></td>
          <td>
            <?php if ($t['is_active']): ?>
            <span class="badge-aktif"><i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Active</span>
            <?php else: ?>
            <span class="badge-maint">Nonaktif</span>
            <?php endif; ?>
          </td>
          <td>
            <div class="d-flex gap-1 flex-wrap">
              <button type="button" class="btn btn-cs-outline" style="font-size:.75rem;padding:.28rem .7rem;" data-bs-toggle="modal" data-bs-target="#editModal<?= $t['id_tambahan'] ?>">Edit</button>
              <form action="<?= base_url() ?>admin/tambahan/delete/<?= $t['id_tambahan'] ?>" method="post" style="margin:0;" onsubmit="return confirm('Delete this item?')">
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

<!-- Add modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;border:none;">
      <form action="<?= base_url() ?>admin/tambahan/store" method="post">
        <?= csrf_field() ?>
        <div class="modal-header" style="border-bottom:1px solid rgba(0,0,0,.07);">
          <h5 class="modal-title" style="font-size:1.1rem;">Add Rental Item</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?= $this->include('admin/tambahan/_fields', ['item' => null]) ?>
        </div>
        <div class="modal-footer" style="border-top:1px solid rgba(0,0,0,.07);">
          <button type="button" class="btn btn-cs-outline" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-cs-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit modals -->
<?php foreach ($tambahan as $t): ?>
<div class="modal fade" id="editModal<?= $t['id_tambahan'] ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;border:none;">
      <form action="<?= base_url() ?>admin/tambahan/update/<?= $t['id_tambahan'] ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-header" style="border-bottom:1px solid rgba(0,0,0,.07);">
          <h5 class="modal-title" style="font-size:1.1rem;">Edit — <?= esc($t['nama_item']) ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?= $this->include('admin/tambahan/_fields', ['item' => $t]) ?>
        </div>
        <div class="modal-footer" style="border-top:1px solid rgba(0,0,0,.07);">
          <button type="button" class="btn btn-cs-outline" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-cs-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endforeach; ?>
<?= $this->endSection() ?>
