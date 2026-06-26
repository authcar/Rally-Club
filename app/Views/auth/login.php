<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
  .auth-wrap { min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
  .auth-card { background: #fff; border-radius: 20px; box-shadow: 0 12px 48px rgba(0,0,0,.09); width: 100%; max-width: 420px; overflow: hidden; }
  .auth-header { background: linear-gradient(135deg, var(--tosca-dk), var(--tosca)); padding: 2.5rem 2rem; text-align: center; }
  .auth-header h2 { color: #fff; font-size: 1.8rem; margin: 0; }
  .auth-header p  { color: rgba(255,255,255,.75); font-size: .88rem; margin: .4rem 0 0; }
  .auth-body { padding: 2rem; }
  .form-label-cs { font-size: .82rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: var(--muted); margin-bottom: .35rem; }
  .form-control-cs {
    border: 1.5px solid rgba(0,0,0,.12); border-radius: 10px;
    padding: .65rem .9rem; font-size: .92rem; background: var(--cream);
    transition: border-color .2s;
  }
  .form-control-cs:focus { border-color: var(--tosca-d); outline: none; box-shadow: 0 0 0 3px rgba(126,200,200,.2); background: #fff; }
  .divider { text-align: center; position: relative; margin: 1.2rem 0; }
  .divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: rgba(0,0,0,.1); }
  .divider span { background: #fff; padding: 0 .75rem; font-size: .8rem; color: var(--muted); position: relative; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-header">
      <!-- tennis ball deco -->
      <div style="width:52px;height:52px;border-radius:50%;background:radial-gradient(circle at 35% 35%,#d9e84a,#b5c728);margin:0 auto 1rem;box-shadow:0 6px 20px rgba(0,0,0,.25);"></div>
      <h2>Selamat Datang</h2>
      <p>Login ke akun CourtServe Anda</p>
    </div>
    <div class="auth-body">

      <?php if (session()->has('errors')): ?>
      <div class="alert-cs-error mb-3">
        <?php foreach (session('errors') as $e): ?>
        <div><i class="bi bi-x-circle me-1"></i><?= esc($e) ?></div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <?php if (session()->has('error')): ?>
      <div class="alert-cs-error mb-3"><i class="bi bi-exclamation-circle me-1"></i><?= session('error') ?></div>
      <?php endif; ?>
      <?php if (session()->has('success')): ?>
      <div class="alert-cs-success mb-3"><i class="bi bi-check-circle me-1"></i><?= session('success') ?></div>
      <?php endif; ?>

      <form action="<?= base_url() ?>login" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label-cs">Email</label>
          <input type="email" name="email" class="form-control form-control-cs" value="<?= old('email') ?>" placeholder="nama@email.com" required/>
        </div>
        <div class="mb-4">
          <label class="form-label-cs">Password</label>
          <input type="password" name="password" class="form-control form-control-cs" placeholder="••••••••" required/>
        </div>
        <button type="submit" class="btn btn-cs-primary w-100" style="border-radius:25px;padding:.65rem;">Masuk</button>
      </form>

      <div class="divider"><span>atau</span></div>

      <div class="text-center">
        <p style="font-size:.88rem;color:var(--muted);">Belum punya akun? <a href="<?= base_url() ?>register" style="color:var(--tosca-dk);font-weight:700;">Daftar sekarang</a></p>
      </div>

      <!-- Demo credentials hint -->
      <div style="margin-top:1.2rem;background:var(--cream);border-radius:10px;padding:.8rem 1rem;font-size:.78rem;color:var(--muted);">
        <strong style="color:var(--ink-lt);">Demo:</strong><br>
        Admin → admin@courtserve.id / password<br>
        Pemain → dito@mail.com / password
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
