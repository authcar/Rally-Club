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
      <!-- Realistic tennis ball SVG -->
      <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" style="display:block;margin:0 auto 1rem;filter:drop-shadow(0 6px 14px rgba(0,0,0,.35));">
        <defs>
          <radialGradient id="ballGrad" cx="38%" cy="32%" r="65%">
            <stop offset="0%"   stop-color="#e8f74e"/>
            <stop offset="55%"  stop-color="#c5d820"/>
            <stop offset="100%" stop-color="#8fa010"/>
          </radialGradient>
          <clipPath id="ballClip"><circle cx="30" cy="30" r="28"/></clipPath>
        </defs>
        <!-- base sphere -->
        <circle cx="30" cy="30" r="28" fill="url(#ballGrad)"/>
        <!-- seam curves (white, clipped to ball) -->
        <g clip-path="url(#ballClip)" fill="none" stroke="#fff" stroke-width="2.8" stroke-linecap="round">
          <!-- left seam -->
          <path d="M14 10 C4 22, 4 38, 14 50"/>
          <path d="M14 10 C24 18, 24 42, 14 50"/>
          <!-- right seam -->
          <path d="M46 10 C56 22, 56 38, 46 50"/>
          <path d="M46 10 C36 18, 36 42, 46 50"/>
        </g>
        <!-- specular highlight -->
        <ellipse cx="22" cy="18" rx="7" ry="4" fill="rgba(255,255,255,.28)" transform="rotate(-30 22 18)"/>
      </svg>
      <h2>Welcome Back</h2>
      <p>Sign in to your Rally Club account</p>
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
          <input type="email" name="email" class="form-control form-control-cs" value="<?= old('email') ?>" placeholder="your@email.com" required/>
        </div>
        <div class="mb-4">
          <label class="form-label-cs">Password</label>
          <input type="password" name="password" class="form-control form-control-cs" placeholder="Enter your password" required/>
        </div>
        <button type="submit" class="btn btn-cs-primary w-100" style="border-radius:25px;padding:.65rem;">Sign In</button>
      </form>

      <div class="divider"><span>or</span></div>

      <div class="text-center">
        <p style="font-size:.88rem;color:var(--muted);">Don't have an account? <a href="<?= base_url() ?>register" style="color:var(--tosca-dk);font-weight:700;">Register now</a></p>
      </div>

      <div style="margin-top:1.2rem;background:var(--cream);border-radius:10px;padding:.8rem 1rem;font-size:.78rem;color:var(--muted);">
        <strong style="color:var(--ink-lt);">Demo:</strong><br>
        Admin → admin@courtserve.id / password<br>
        Player → dito@mail.com / password
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

