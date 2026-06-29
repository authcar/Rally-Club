<?php
/** @var array|null $item */
$nama   = old('nama_item',  $item['nama_item']  ?? '');
$harga  = old('harga_sewa', $item['harga_sewa'] ?? '');
$stok   = old('stok',       $item['stok']        ?? 1);
$satuan = old('satuan',     $item['satuan']      ?? 'unit');
$active = (int) ($item['is_active'] ?? 1);
$inputStyle = 'border:1.5px solid rgba(0,0,0,.14);border-radius:10px;padding:.55rem .8rem;width:100%;font-size:.92rem;';
?>
<div class="mb-3">
  <label style="font-size:.82rem;font-weight:700;color:var(--ink-lt);display:block;margin-bottom:.3rem;">Item Name</label>
  <input type="text" name="nama_item" value="<?= esc($nama) ?>" required maxlength="100"
         placeholder="e.g. Racket Rental, Ball Rental, Coach Rental" style="<?= $inputStyle ?>"/>
</div>

<div class="row g-2">
  <div class="col-6">
    <label style="font-size:.82rem;font-weight:700;color:var(--ink-lt);display:block;margin-bottom:.3rem;">Rental Price (Rp)</label>
    <input type="number" name="harga_sewa" value="<?= esc($harga) ?>" required min="0" step="1000" style="<?= $inputStyle ?>"/>
  </div>
  <div class="col-3">
    <label style="font-size:.82rem;font-weight:700;color:var(--ink-lt);display:block;margin-bottom:.3rem;">Stock</label>
    <input type="number" name="stok" value="<?= esc($stok) ?>" required min="0" style="<?= $inputStyle ?>"/>
  </div>
  <div class="col-3">
    <label style="font-size:.82rem;font-weight:700;color:var(--ink-lt);display:block;margin-bottom:.3rem;">Unit</label>
    <input type="text" name="satuan" value="<?= esc($satuan) ?>" maxlength="20" placeholder="unit / hour" style="<?= $inputStyle ?>"/>
  </div>
</div>

<div class="mt-3 form-check">
  <input type="checkbox" class="form-check-input" name="is_active" value="1" id="active<?= $item['id_tambahan'] ?? 'New' ?>" <?= $active ? 'checked' : '' ?>/>
  <label class="form-check-label" for="active<?= $item['id_tambahan'] ?? 'New' ?>" style="font-size:.88rem;">Active (visible on booking page)</label>
</div>
