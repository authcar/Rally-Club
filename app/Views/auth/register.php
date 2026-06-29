<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
  .auth-wrap { min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
  .auth-card { background: #fff; border-radius: 20px; box-shadow: 0 12px 48px rgba(0,0,0,.09); width: 100%; max-width: 460px; overflow: hidden; }
  .auth-header { background: linear-gradient(135deg, var(--tosca-dk), var(--matcha-d)); padding: 2.2rem 2rem; text-align: center; }
  .auth-header h2 { color: #fff; font-size: 1.7rem; margin: 0; }
  .auth-header p  { color: rgba(255,255,255,.75); font-size: .88rem; margin: .3rem 0 0; }
  .auth-body { padding: 2rem; }
  .form-label-cs { font-size: .8rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: var(--muted); margin-bottom: .3rem; }
  .form-control-cs { border: 1.5px solid rgba(0,0,0,.12); border-radius: 10px; padding: .6rem .9rem; font-size: .9rem; background: var(--cream); transition: border-color .2s; }
  .form-control-cs:focus { border-color: var(--tosca-d); outline: none; box-shadow: 0 0 0 3px rgba(126,200,200,.2); background: #fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-header">
      <div style="font-size:2rem;margin-bottom:.5rem;"><i class="bi bi-trophy-fill" style="color:var(--yellow-d);"></i></div>
      <h2>Create Account</h2>
      <p>Join Rally Club and start booking courts</p>
    </div>
    <div class="auth-body">

      <?php if (session()->has('errors')): ?>
      <div class="alert-cs-error mb-3">
        <?php foreach (session('errors') as $e): ?>
        <div><i class="bi bi-x-circle me-1"></i><?= esc($e) ?></div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <form action="<?= base_url() ?>register" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label-cs">Full Name</label>
          <input type="text" name="nama" class="form-control form-control-cs" value="<?= old('nama') ?>" placeholder="Your name" required/>
        </div>
        <div class="mb-3">
          <label class="form-label-cs">Email</label>
          <input type="email" name="email" class="form-control form-control-cs" value="<?= old('email') ?>" placeholder="your@email.com" required/>
        </div>
        <div class="mb-3">
          <label class="form-label-cs">Phone Number</label>
          <input type="text" name="no_telp" class="form-control form-control-cs" value="<?= old('no_telp') ?>" placeholder="08xx-xxxx-xxxx"/>
        </div>
        <div class="mb-3">
          <label class="form-label-cs">Password</label>
          <input type="password" name="password" class="form-control form-control-cs" placeholder="At least 6 characters" required/>
        </div>
        <div class="mb-4">
          <label class="form-label-cs">Confirm Password</label>
          <input type="password" name="konfirmasi_password" class="form-control form-control-cs" placeholder="Repeat password" required/>
        </div>
        <button type="submit" class="btn btn-cs-primary w-100" style="border-radius:25px;padding:.65rem;">Create Account</button>
      </form>

      <div class="text-center mt-3">
        <p style="font-size:.88rem;color:var(--muted);">Already have an account? <a href="<?= base_url() ?>login" style="color:var(--tosca-dk);font-weight:700;">Sign in here</a></p>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
