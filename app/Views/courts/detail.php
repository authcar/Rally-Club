<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
  .court-hero { height: 280px; object-fit: cover; width: 100%; border-radius: 16px; }
  .court-hero-placeholder { height: 280px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 5rem; }
  .slot-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 8px; }
  .slot-btn {
    padding: .5rem .3rem; border-radius: 10px; font-size: .85rem; font-weight: 700;
    text-align: center; cursor: pointer; border: 2px solid transparent;
    transition: all .15s; user-select: none;
  }
  .slot-btn.available  { background: #A8C190; border-color: #7A9E65; color: #1a3a1a; }
  .slot-btn.available:hover { background: #7A9E65; color: #fff; }
  .slot-btn.selected   { background: #EEE8C4; border-color: #D4C97A; color: var(--ink); box-shadow: 0 0 0 2px rgba(212,201,122,.5); }
  .slot-btn.booked     { background: #f5c5c5; border-color: #d08080; color: #8b2020; cursor: not-allowed; }
  .slot-btn.maintenance { background: #eee; border-color: #ccc; color: #999; cursor: not-allowed; }
  .slot-btn.malam { position: relative; }
  .slot-btn.malam::after { content: '\f45d'; font-family: 'bootstrap-icons'; font-size: .6rem; position: absolute; top: 2px; right: 3px; }
  .tambahan-card { background: var(--cream); border: 1.5px solid rgba(0,0,0,.1); border-radius: 10px; padding: .8rem 1rem; cursor: pointer; transition: border-color .2s; }
  .tambahan-card:has(input:checked) { border-color: var(--tosca-dk); background: rgba(126,200,200,.1); }
  .price-summary { background: var(--yellow); border-radius: 14px; padding: 1.2rem 1.4rem; }
  .price-row { display: flex; justify-content: space-between; font-size: .9rem; padding: .3rem 0; }
  .price-total { display: flex; justify-content: space-between; font-size: 1.1rem; font-weight: 700; padding-top: .6rem; margin-top: .4rem; border-top: 1.5px solid rgba(0,0,0,.12); font-family: 'Playfair Display', serif; }
  .reserve-sticky {
    background: var(--card-bg); border: 1px solid rgba(0,0,0,.08);
    border-radius: 18px; padding: 1rem 1.1rem;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container my-5">
  <a href="<?= base_url() ?>courts" style="color:var(--tosca-dk);text-decoration:none;font-size:.88rem;"><i class="bi bi-arrow-left me-1"></i>Back to courts</a>

  <div class="row mt-3 g-4">
    <!-- LEFT: Court info -->
    <div class="col-lg-5">
      <!-- Court image -->
      <?php if ($court['foto']): ?>
      <img src="<?= base_url() ?>uploads/courts/<?= esc($court['foto']) ?>" class="court-hero" alt="<?= esc($court['nama_lapangan']) ?>"/>
      <?php else: ?>
      <div class="court-hero-placeholder" style="background:<?= $court['jenis']==='indoor' ? 'linear-gradient(135deg,var(--tosca),var(--tosca-dk))' : 'linear-gradient(135deg,var(--matcha),var(--tosca-d))' ?>;color:#fff;">
        <i class="bi bi-grid-3x3" style="font-size:5rem;"></i>
      </div>
      <?php endif; ?>

      <h1 class="mt-3" style="font-size:1.7rem;"><?= esc($court['nama_lapangan']) ?></h1>

      <div class="d-flex gap-2 mb-3 flex-wrap">
        <span style="background:<?= $court['jenis']==='indoor' ? 'var(--tosca)' : 'var(--matcha)' ?>;color:<?= $court['jenis']==='indoor' ? 'var(--tosca-dk)' : '#2e4a1e' ?>;border-radius:20px;padding:3px 12px;font-size:.8rem;font-weight:700;">
          <?= $court['jenis']==='indoor' ? '<i class="bi bi-house-door me-1"></i>Indoor' : '<i class="bi bi-sun me-1"></i>Outdoor' ?>
        </span>
        <span style="background:var(--yellow);color:var(--ink);border-radius:20px;padding:3px 12px;font-size:.8rem;font-weight:700;">
          <i class="bi bi-sun me-1"></i>Day Rp <?= number_format($court['harga_siang'],0,',','.') ?>/hr
        </span>
        <span style="background:var(--tosca);color:#fff;border-radius:20px;padding:3px 12px;font-size:.8rem;font-weight:700;">
          <i class="bi bi-moon-stars me-1"></i>Night Rp <?= number_format($court['harga_malam'],0,',','.') ?>/hr
        </span>
      </div>

      <p style="color:var(--muted);font-size:.92rem;line-height:1.7;"><?= esc($court['deskripsi'] ?? '') ?></p>

      <?php if ($court['fasilitas']): ?>
      <div class="mt-3">
        <p class="section-label mb-2">Facilities</p>
        <?php foreach (explode(',', $court['fasilitas']) as $f): ?>
        <span style="display:inline-block;background:rgba(126,200,200,.15);color:var(--tosca-dk);border-radius:12px;padding:3px 10px;font-size:.78rem;margin:2px;">
          <i class="bi bi-check-circle me-1"></i><?= esc(trim($f)) ?>
        </span>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <!-- Pricing note -->
      <div style="margin-top:1.5rem;background:rgba(126,200,200,.1);border:1px solid var(--tosca);border-radius:12px;padding:1rem 1.2rem;font-size:.84rem;color:var(--tosca-dk);">
        <i class="bi bi-info-circle me-1"></i>
        <strong>Night</strong> pricing applies for slots from <strong>18:00 – 22:00</strong> (court lights on).
      </div>
    </div>

    <!-- RIGHT: Booking form -->
    <div class="col-lg-7">
      <?php if ($court['status'] !== 'aktif'): ?>
      <div style="background:#fbeaea;border:1px solid #d08080;border-radius:14px;padding:2rem;text-align:center;">
        <div style="font-size:3rem;"><i class="bi bi-gear-fill" style="color:#d08080;"></i></div>
        <h3 style="color:#8b2020;margin:.5rem 0;">Court Under Maintenance</h3>
        <p style="color:#a05050;">Sorry, this court is currently unavailable. Please try another court.</p>
        <a href="<?= base_url() ?>courts" class="btn btn-cs-primary mt-2">View Other Courts</a>
      </div>
      <?php else: ?>

      <?php if (! session()->get('user_id')): ?>
      <div style="background:var(--yellow);border-radius:14px;padding:1.5rem;margin-bottom:1.5rem;">
        <i class="bi bi-lock me-2"></i>
        <a href="<?= base_url() ?>login" style="color:var(--ink-lt);font-weight:700;">Login</a>
        or <a href="<?= base_url() ?>register" style="color:var(--ink-lt);font-weight:700;">Register</a> to make a booking.
      </div>
      <?php endif; ?>

      <form action="<?= base_url() ?>booking/store" method="post" id="bookingForm">
        <?= csrf_field() ?>
        <input type="hidden" name="id_lapangan" value="<?= $court['id_lapangan'] ?>"/>

        <!-- Date picker -->
        <div class="mb-4">
          <label class="section-label d-block mb-2"><i class="bi bi-calendar3 me-1"></i>Select Play Date</label>
          <input type="date" name="tanggal_main" id="tanggalInput"
            class="form-control" min="<?= $today ?>"
            value="<?= $today ?>"
            style="border:1.5px solid rgba(0,0,0,.12);border-radius:10px;padding:.6rem .9rem;background:var(--cream);font-size:.95rem;max-width:220px;"/>
        </div>

        <!-- Slot grid -->
        <div class="mb-4">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="section-label"><i class="bi bi-clock me-1"></i>Select Time Slot (06:00–22:00)</label>
            <span id="selectedCount" style="font-size:.82rem;color:var(--tosca-dk);font-weight:700;"></span>
          </div>

          <!-- Legend -->
          <div class="d-flex gap-3 flex-wrap mb-3" style="font-size:.75rem;">
            <span><span style="display:inline-block;width:14px;height:14px;border-radius:4px;background:#A8C190;border:1.5px solid #7A9E65;margin-right:4px;vertical-align:middle;"></span>Available</span>
            <span><span style="display:inline-block;width:14px;height:14px;border-radius:4px;background:#f5c5c5;border:1.5px solid #d08080;margin-right:4px;vertical-align:middle;"></span>Booked</span>
            <span><span style="display:inline-block;width:14px;height:14px;border-radius:4px;background:#EEE8C4;border:2px solid #D4C97A;margin-right:4px;vertical-align:middle;"></span>Selected</span>
            <span><span style="display:inline-block;width:14px;height:14px;border-radius:4px;background:#eee;border:1.5px solid #ccc;margin-right:4px;vertical-align:middle;"></span>Maintenance</span>
          </div>

          <div class="slot-grid" id="slotGrid">
            <!-- Generated by JS -->
          </div>
          <div id="slotsHidden"></div>
        </div>

        <!-- Tambahan -->
        <?php if (! empty($tambahan)): ?>
        <div class="mb-4">
          <label class="section-label d-block mb-2"><i class="bi bi-bag-plus me-1"></i>Optional Add-ons</label>
          <div class="row g-2">
            <?php foreach ($tambahan as $item): ?>
            <div class="col-sm-6">
              <div class="tambahan-card d-flex align-items-center justify-content-between gap-2"
                   data-harga="<?= $item['harga_sewa'] ?>" data-id="<?= $item['id_tambahan'] ?>" data-max="<?= (int)$item['stok'] ?>">
                <div>
                  <div style="font-size:.9rem;font-weight:700;color:var(--ink);"><?= esc($item['nama_item']) ?></div>
                  <div style="font-size:.78rem;color:var(--muted);">Rp <?= number_format($item['harga_sewa'],0,',','.') ?> / <?= esc($item['satuan']) ?></div>
                </div>
                <div class="d-flex align-items-center gap-1" style="flex-shrink:0;">
                  <button type="button" class="qty-btn qty-minus"
                    style="width:28px;height:28px;border-radius:50%;border:1.5px solid var(--tosca-dk);background:#fff;color:var(--tosca-dk);font-size:1rem;line-height:1;cursor:pointer;font-weight:700;">−</button>
                  <span class="qty-val" style="min-width:22px;text-align:center;font-weight:700;font-size:.95rem;">0</span>
                  <button type="button" class="qty-btn qty-plus"
                    style="width:28px;height:28px;border-radius:50%;border:none;background:var(--tosca-dk);color:#fff;font-size:1rem;line-height:1;cursor:pointer;font-weight:700;">+</button>
                </div>
                <input type="hidden" name="tambahan_qty[<?= $item['id_tambahan'] ?>]" value="0" class="tambahan-qty-input"/>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Price summary + sticky reserve bar -->
        <div class="reserve-sticky mb-2">
          <div class="price-summary mb-3">
            <div class="price-row"><span>Selected slots:</span><span id="summarySlots" style="color:var(--tosca-dk);font-weight:700;">—</span></div>
            <div class="price-row"><span>Slot cost:</span><span id="summarySlotTotal">Rp 0</span></div>
            <div class="price-row"><span>Add-ons:</span><span id="summaryTambahan">Rp 0</span></div>
            <div class="price-total">
              <span>Total Payment</span>
              <span id="summaryTotal" style="color:var(--tosca-dk);">Rp 0</span>
            </div>
          </div>

          <!-- Submit -->
          <?php if (session()->get('user_id')): ?>
          <button type="submit" class="btn btn-cs-primary w-100" id="submitBtn" disabled
            style="border-radius:25px;padding:.7rem;font-size:1rem;">
            <i class="bi bi-calendar-check me-2"></i>Book Now
          </button>
          <?php else: ?>
          <a href="<?= base_url() ?>login" class="btn btn-cs-primary w-100" style="border-radius:25px;padding:.7rem;font-size:1rem;text-align:center;">
            Login to Book
          </a>
          <?php endif; ?>
        </div>
      </form>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const COURT_ID    = <?= $court['id_lapangan'] ?>;
const HARGA_SIANG = <?= $court['harga_siang'] ?>;
const HARGA_MALAM = <?= $court['harga_malam'] ?>;

const HOURS = ['06','07','08','09','10','11','12','13','14','15','16','17','18','19','20','21','22'];

let bookedSlots      = [];
let maintenanceSlots = [];
let selectedSlots    = [];

async function loadSlots(tanggal) {
  const res  = await fetch(`<?= base_url('courts/slots') ?>/${COURT_ID}?tanggal=${tanggal}`);
  const data = await res.json();
  bookedSlots      = (data.booked      || []).map(s => s.substring(0,5));
  maintenanceSlots = (data.maintenance || []).map(s => s.substring(0,5));
  selectedSlots    = [];
  renderGrid();
}

function renderGrid() {
  const grid = document.getElementById('slotGrid');
  grid.innerHTML = '';

  HOURS.forEach(h => {
    const slot = h + ':00';
    const isMalam   = parseInt(h) >= 18;
    const isBooked  = bookedSlots.includes(slot);
    const isMaint   = maintenanceSlots.includes(slot);
    const isSelected = selectedSlots.includes(slot);

    const btn = document.createElement('div');
    btn.className = 'slot-btn';
    if (isMalam) btn.classList.add('malam');

    if (isBooked)   { btn.classList.add('booked');      btn.title = 'Already booked'; }
    else if (isMaint) { btn.classList.add('maintenance'); btn.title = 'Maintenance'; }
    else if (isSelected) { btn.classList.add('selected'); }
    else { btn.classList.add('available'); }

    btn.textContent = slot;

    if (! isBooked && ! isMaint) {
      btn.addEventListener('click', () => toggleSlot(slot, btn, isMalam));
    }

    grid.appendChild(btn);
  });

  updateSummary();
}

function toggleSlot(slot, btn, isMalam) {
  const idx = selectedSlots.indexOf(slot);
  if (idx >= 0) {
    selectedSlots.splice(idx, 1);
    btn.classList.replace('selected', 'available');
  } else {
    selectedSlots.push(slot);
    btn.classList.replace('available', 'selected');
  }
  updateSummary();
}

function formatRp(n) {
  return 'Rp ' + n.toLocaleString('id-ID');
}

function updateSummary() {
  // Hidden inputs
  const hiddenDiv = document.getElementById('slotsHidden');
  hiddenDiv.innerHTML = '';
  let slotTotal = 0;

  selectedSlots.forEach(slot => {
    const h     = parseInt(slot.split(':')[0]);
    const harga = h >= 18 ? HARGA_MALAM : HARGA_SIANG;
    slotTotal  += harga;
    const inp   = document.createElement('input');
    inp.type = 'hidden'; inp.name = 'slots[]'; inp.value = slot;
    hiddenDiv.appendChild(inp);
  });

  // Tambahan total
  let tambahanTotal = 0;
  document.querySelectorAll('.tambahan-card').forEach(card => {
    const qty   = parseInt(card.querySelector('.qty-val').textContent) || 0;
    const harga = parseInt(card.dataset.harga) || 0;
    tambahanTotal += qty * harga;
  });

  const total = slotTotal + tambahanTotal;
  const count = selectedSlots.length;

  document.getElementById('summarySlots').textContent    = count ? selectedSlots.join(', ') : '—';
  document.getElementById('summarySlotTotal').textContent = formatRp(slotTotal);
  document.getElementById('summaryTambahan').textContent  = formatRp(tambahanTotal);
  document.getElementById('summaryTotal').textContent     = formatRp(total);
  document.getElementById('selectedCount').textContent    = count ? count + ' slot(s) selected' : '';

  const submitBtn = document.getElementById('submitBtn');
  if (submitBtn) submitBtn.disabled = count === 0;
}

// Date change
document.getElementById('tanggalInput')?.addEventListener('change', e => {
  selectedSlots = [];
  loadSlots(e.target.value);
});

// Quantity buttons
document.querySelectorAll('.tambahan-card').forEach(card => {
  const minusBtn = card.querySelector('.qty-minus');
  const plusBtn  = card.querySelector('.qty-plus');
  const valSpan  = card.querySelector('.qty-val');
  const hiddenInput = card.querySelector('.tambahan-qty-input');
  const max = parseInt(card.dataset.max) || 99;

  plusBtn.addEventListener('click', () => {
    let qty = parseInt(valSpan.textContent) || 0;
    if (qty < max) {
      qty++;
      valSpan.textContent = qty;
      hiddenInput.value   = qty;
      card.style.borderColor = qty > 0 ? 'var(--tosca-dk)' : '';
      card.style.background  = qty > 0 ? 'rgba(126,200,200,.08)' : '';
      updateSummary();
    }
  });

  minusBtn.addEventListener('click', () => {
    let qty = parseInt(valSpan.textContent) || 0;
    if (qty > 0) {
      qty--;
      valSpan.textContent = qty;
      hiddenInput.value   = qty;
      card.style.borderColor = qty > 0 ? 'var(--tosca-dk)' : '';
      card.style.background  = qty > 0 ? 'rgba(126,200,200,.08)' : '';
      updateSummary();
    }
  });
});

// Init
loadSlots(document.getElementById('tanggalInput')?.value || '<?= $today ?>');
</script>
<?= $this->endSection() ?>
