<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="cs-content">
  <a href="<?= base_url() ?>admin/courts" style="color:var(--tosca-dk);text-decoration:none;font-size:.88rem;"><i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Lapangan</a>

  <div class="cs-card mt-3 p-4" style="max-width:640px;">
    <h2 style="font-size:1.4rem;margin-bottom:1.5rem;"><?= $court ? 'Edit Lapangan' : 'Tambah Lapangan Baru' ?></h2>

    <?php if (session()->has('errors')): ?>
    <div class="alert-cs-error mb-3">
      <?php foreach (session('errors') as $e): ?><div><i class="bi bi-x-circle me-1"></i><?= esc($e) ?></div><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form action="<?= esc($action) ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div class="mb-3">
        <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Nama Lapangan</label>
        <input type="text" name="nama_lapangan" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);"
          value="<?= esc(old('nama_lapangan', $court['nama_lapangan'] ?? '')) ?>" required placeholder="Court A — Emerald Indoor"/>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-sm-6">
          <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Jenis</label>
          <select name="jenis" class="form-select" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);">
            <option value="indoor"  <?= (old('jenis', $court['jenis'] ?? ''))==='indoor'  ? 'selected' : '' ?>>🏠 Indoor</option>
            <option value="outdoor" <?= (old('jenis', $court['jenis'] ?? ''))==='outdoor' ? 'selected' : '' ?>>☀️ Outdoor</option>
          </select>
        </div>
        <div class="col-sm-3">
          <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Harga Siang (Rp)</label>
          <input type="number" name="harga_siang" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);"
            value="<?= esc(old('harga_siang', $court['harga_siang'] ?? '')) ?>" placeholder="85000" required/>
        </div>
        <div class="col-sm-3">
          <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Harga Malam (Rp)</label>
          <input type="number" name="harga_malam" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);"
            value="<?= esc(old('harga_malam', $court['harga_malam'] ?? '')) ?>" placeholder="120000" required/>
        </div>
      </div>

      <div class="mb-3">
        <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);"
          placeholder="Deskripsi lapangan..."><?= esc(old('deskripsi', $court['deskripsi'] ?? '')) ?></textarea>
      </div>

      <div class="mb-3">
        <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Fasilitas <small style="font-weight:400;text-transform:none;">(pisah koma: AC,WiFi,Loker)</small></label>
        <input type="text" name="fasilitas" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);"
          value="<?= esc(old('fasilitas', $court['fasilitas'] ?? '')) ?>" placeholder="AC,Ruang Ganti,WiFi"/>
      </div>

      <div class="mb-4">
        <label style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.3rem;">Foto Lapangan</label>
        <?php if (! empty($court['foto'])): ?>
        <img src="<?= base_url() ?>uploads/courts/<?= esc($court['foto']) ?>" style="height:80px;border-radius:8px;margin-bottom:.5rem;display:block;" alt=""/>
        <?php endif; ?>
        <input type="file" name="foto" class="form-control" style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;background:var(--cream);" accept="image/*"/>
        <small style="color:var(--muted);">JPG/PNG, maks 2MB. Biarkan kosong jika tidak ingin mengubah foto.</small>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-cs-primary" style="border-radius:20px;padding:.5rem 1.5rem;">
          <i class="bi bi-check-lg me-1"></i><?= $court ? 'Simpan Perubahan' : 'Tambah Lapangan' ?>
        </button>
        <a href="<?= base_url() ?>admin/courts" class="btn btn-cs-outline" style="border-radius:20px;padding:.5rem 1.2rem;">Batal</a>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
