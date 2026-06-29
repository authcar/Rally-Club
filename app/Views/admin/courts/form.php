<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="cs-content">
  <a href="<?= base_url() ?>admin/courts" style="color:var(--tosca-dk);text-decoration:none;font-size:.88rem;"><i class="bi bi-arrow-left me-1"></i>Back to Courts</a>

  <div class="cs-card mt-3 p-4" style="max-width:640px;">
    <h2 style="font-size:1.4rem;margin-bottom:1.5rem;"><?= $court ? 'Edit Court' : 'Add New Court' ?></h2>

    <?php if (session()->has('errors')): ?>
    <div class="alert-cs-error mb-3">
      <?php foreach (session('errors') as $e): ?><div><i class="bi bi-x-circle me-1"></i><?= esc($e) ?></div><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form action="<?= esc($action) ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div class="mb-3">
        <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Court Name</label>
        <input type="text" name="nama_lapangan" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);"
          value="<?= esc(old('nama_lapangan', $court['nama_lapangan'] ?? '')) ?>" required placeholder="Court A — Emerald Indoor"/>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-sm-6">
          <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Type</label>
          <select name="jenis" class="form-select" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);">
            <option value="indoor"  <?= (old('jenis', $court['jenis'] ?? ''))==='indoor'  ? 'selected' : '' ?>>Indoor</option>
            <option value="outdoor" <?= (old('jenis', $court['jenis'] ?? ''))==='outdoor' ? 'selected' : '' ?>>Outdoor</option>
          </select>
        </div>
        <div class="col-sm-3">
          <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Day Price (Rp)</label>
          <input type="number" name="harga_siang" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);"
            value="<?= esc(old('harga_siang', $court['harga_siang'] ?? '')) ?>" placeholder="85000" required/>
        </div>
        <div class="col-sm-3">
          <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Night Price (Rp)</label>
          <input type="number" name="harga_malam" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);"
            value="<?= esc(old('harga_malam', $court['harga_malam'] ?? '')) ?>" placeholder="120000" required/>
        </div>
      </div>

      <div class="mb-3">
        <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Description</label>
        <textarea name="deskripsi" rows="3" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);"
          placeholder="Court description..."><?= esc(old('deskripsi', $court['deskripsi'] ?? '')) ?></textarea>
      </div>

      <div class="mb-3">
        <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Facilities <small style="font-weight:400;text-transform:none;">(comma-separated: AC,WiFi,Locker)</small></label>
        <input type="text" name="fasilitas" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);"
          value="<?= esc(old('fasilitas', $court['fasilitas'] ?? '')) ?>" placeholder="AC,Changing Room,WiFi"/>
      </div>

      <div class="mb-4">
        <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Court Photo</label>
        <?php if (! empty($court['foto'])): ?>
        <img src="<?= base_url() ?>uploads/courts/<?= esc($court['foto']) ?>" style="height:80px;border-radius:8px;margin-bottom:.5rem;display:block;" alt=""/>
        <?php endif; ?>
        <input type="file" name="foto" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);" accept="image/*"/>
        <small style="color:var(--muted);">JPG/PNG, max 2MB. Leave empty to keep the current photo.</small>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-cs-primary" style="border-radius:20px;padding:.5rem 1.5rem;">
          <i class="bi bi-check-lg me-1"></i><?= $court ? 'Save Changes' : 'Add Court' ?>
        </button>
        <a href="<?= base_url() ?>admin/courts" class="btn btn-cs-outline" style="border-radius:20px;padding:.5rem 1.2rem;">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
