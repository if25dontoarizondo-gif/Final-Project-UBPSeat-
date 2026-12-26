<?php use Core\Session; ?>

<style>
  .auth-backdrop {
    --auth-panel: #e71a0f;
    --auth-red: #e71a0f;
    position: fixed;
    inset: 0;
    z-index: 50;
    overflow-y: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: #0f0f12;
  }

  body:has(.auth-backdrop) {
    overflow: hidden;
  }

  .auth-modal {
    position: relative;
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    width: 100%;
    max-width: 880px;
    min-height: 590px;
    margin: auto;
    background: #fff;
    color: #1b1b1f;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 30px 80px #000a;
  }

  .auth-form {
    padding: 46px 46px 32px;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .auth-logo {
    width: 56px;
    height: 56px;
    margin-bottom: 14px;
  }

  .auth-form h2 {
    font-size: 28px;
    line-height: 1.2;
    margin: 0 0 8px;
    color: #15151a;
  }

  .auth-sub {
    color: #5a5a64;
    font-size: 14.5px;
    line-height: 1.5;
    margin: 0 0 22px;
  }

  .auth-modal .field {
    display: block;
    margin: 0 0 16px;
    color: #1b1b1f;
    font-size: 13.5px;
    font-weight: 700;
  }

  .auth-modal .input-wrap {
    display: block;
    position: relative;
    margin-top: 6px;
  }

  .auth-modal .input-wrap .icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 20px;
    height: 20px;
    stroke: #6b6b75;
    fill: none;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
    pointer-events: none;
  }

  .auth-modal input {
    display: block;
    width: 100%;
    margin: 0;
    padding: 13px 44px;
    border: 1.5px solid #d4d4dc;
    background: #fff;
    color: #1b1b1f;
    border-radius: 12px;
    font: inherit;
    font-weight: 500;
    font-size: 15px;
  }

  .auth-modal input::placeholder {
    color: #9a9aa5;
    font-weight: 400;
  }

  .auth-modal input:focus {
    outline: none;
    border-color: var(--auth-red);
    box-shadow: 0 0 0 3px #e71a0f26;
  }

  .auth-modal .hint {
    display: block;
    margin-top: 5px;
    font-size: 12px;
    font-weight: 400;
    color: #7a7a85;
  }

  .auth-modal .toggle {
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    width: 36px;
    height: 36px;
    border: none;
    background: transparent;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .auth-modal .toggle:hover {
    background: #f1f1f5;
  }

  .auth-modal .toggle svg {
    width: 20px;
    height: 20px;
    stroke: #6b6b75;
    fill: none;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
  }

  .btn-auth {
    display: block;
    width: 100%;
    margin-top: 6px;
    padding: 14px;
    border: none;
    border-radius: 12px;
    background: var(--auth-red);
    color: #fff;
    font: inherit;
    font-weight: 800;
    font-size: 15px;
    cursor: pointer;
    text-align: center;
  }

  .btn-auth:hover {
    background: #c9150b;
  }

  .auth-sep {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 18px 0;
    color: #8a8a95;
    font-size: 12.5px;
  }

  .auth-sep::before,
  .auth-sep::after {
    content: "";
    flex: 1;
    height: 1px;
    background: #e1e1e8;
  }

  .btn-alt {
    display: block;
    padding: 13px;
    border: 1.5px solid #d4d4dc;
    border-radius: 12px;
    text-align: center;
    font-weight: 700;
    font-size: 14.5px;
    color: #1b1b1f;
    text-decoration: none;
  }

  .btn-alt:hover {
    background: #f6f6f9;
  }

  .auth-note {
    margin-top: 18px;
    font-size: 12px;
    color: #7a7a85;
    line-height: 1.5;
  }

  .auth-alert {
    padding: 11px 13px;
    border-radius: 10px;
    font-size: 13.5px;
    margin-bottom: 16px;
    border: 1px solid;
  }

  .auth-alert.error {
    background: #fdecea;
    border-color: #f3b3ae;
    color: #9b1c14;
  }

  .auth-alert.success {
    background: #e8f6ec;
    border-color: #a6d9b5;
    color: #176436;
  }

  .auth-art {
    position: relative;
    background: var(--auth-panel);
    display: flex;
    align-items: flex-end;
    padding: 30px;
    color: #fff;
  }

  .auth-art .art-svg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
  }

  .auth-art .caption {
    position: relative;
    z-index: 1;
  }

  .auth-art strong {
    display: block;
    font-size: 19px;
    margin-bottom: 4px;
  }

  .auth-art .caption span {
    font-size: 13.5px;
    opacity: 0.92;
    line-height: 1.45;
  }

  .auth-close {
    position: absolute;
    top: 16px;
    right: 16px;
    z-index: 2;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 2px 10px #0003;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .auth-close svg {
    width: 18px;
    height: 18px;
    stroke: #15151a;
    stroke-width: 2.2;
    stroke-linecap: round;
    fill: none;
  }

  .auth-close:hover {
    background: #f1f1f5;
  }

  .auth-close:focus-visible,
  .btn-auth:focus-visible,
  .btn-alt:focus-visible,
  .toggle:focus-visible {
    outline: 2px solid var(--auth-red);
    outline-offset: 2px;
  }

  @media (max-width: 780px) {
    .auth-modal {
      grid-template-columns: 1fr;
      min-height: 0;
      border-radius: 20px;
    }

    .auth-art {
      display: none;
    }

    .auth-form {
      padding: 34px 24px 26px;
    }

    .auth-close {
      box-shadow: none;
      border: 1.5px solid #e1e1e8;
    }
  }
</style>

<div class="auth-backdrop">
  <section class="auth-modal" role="dialog" aria-modal="true" aria-labelledby="auth-title">
    <a class="auth-close" href="index.php" aria-label="Tutup">
      <svg viewBox="0 0 24 24">
        <path d="M5 5l14 14M19 5L5 19" />
      </svg>
    </a>

    <div class="auth-form">
      <img class="auth-logo" src="image/logo.png" alt="Logo UBP Seat">
      <h2 id="auth-title">Daftar akun mahasiswa</h2>
      <p class="auth-sub">Buat akun dengan NIM agar bisa memesan kursi kelas.</p>

      <?php if (!empty($flash)): ?>
        <div class="auth-alert <?= e($flash['type']) ?>">
          <?= e($flash['msg']) ?>
        </div>
      <?php endif; ?>

      <form method="post" action="proses/register_proses.php">
        <input type="hidden" name="csrf" value="<?= e(Session::csrf()) ?>">

        <label class="field">
          Nama lengkap
          <span class="input-wrap">
            <svg class="icon" viewBox="0 0 24 24">
              <circle cx="12" cy="8" r="3.5" />
              <path d="M5 20c1-4 4-6 7-6s6 2 7 6" />
            </svg>
            <input
              type="text"
              name="nama"
              required
              minlength="3"
              maxlength="60"
              placeholder="Contoh: Budi Santoso"
              autocomplete="name"
              autofocus
            >
          </span>
        </label>

        <label class="field">
          NIM
          <span class="input-wrap">
            <svg class="icon" viewBox="0 0 24 24">
              <rect x="3" y="5" width="18" height="14" rx="2" />
              <circle cx="9" cy="11" r="2" />
              <path d="M6 16c.6-1.6 1.7-2.4 3-2.4s2.4.8 3 2.4M15 10h3M15 13h3" />
            </svg>
            <input
              type="text"
              name="nim"
              required
              inputmode="numeric"
              pattern="[0-9]{6,15}"
              title="NIM berupa angka 6-15 digit"
              placeholder="Contoh: 2010631170001"
              autocomplete="username"
            >
          </span>
          <span class="hint">Angka 6–15 digit.</span>
        </label>

        <label class="field">
          Password
          <span class="input-wrap">
            <svg class="icon" viewBox="0 0 24 24">
              <rect x="5" y="10" width="14" height="10" rx="2" />
              <path d="M8 10V8a4 4 0 0 1 8 0v2" />
            </svg>
            <input
              type="password"
              name="password"
              id="pw"
              required
              minlength="6"
              placeholder="Minimal 6 karakter"
              autocomplete="new-password"
            >
            <button type="button" class="toggle" id="togglePw" aria-label="Tampilkan password">
              <svg viewBox="0 0 24 24">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                <circle cx="12" cy="12" r="3" />
              </svg>
            </button>
          </span>
        </label>

        <button type="submit" class="btn-auth">Daftar</button>
      </form>

      <div class="auth-sep">
        <span>atau</span>
      </div>

      <a class="btn-alt" href="index.php?page=login">Sudah punya akun? Masuk</a>
    </div>

    <aside class="auth-art">
      <svg class="art-svg" viewBox="0 0 420 580" preserveAspectRatio="xMidYMid slice" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true">
        <circle cx="336.8" cy="232.2" r="24" fill="#ff4d6d" />
        <g transform="translate(324.8 220.2)" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="5" y="4" width="14" height="16" rx="1.5" />
          <path d="M9 8h2M13 8h2M9 12h2M13 12h2M10 20v-4h4v4" />
        </g>

        <circle cx="319.2" cy="183.3" r="27" fill="#ff9f1c" />
        <g transform="translate(307.2 171.3)" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="4" y="5" width="16" height="15" rx="2" />
          <path d="M4 10h16M9 3v4M15 3v4" />
        </g>

        <circle cx="283.7" cy="145.3" r="24" fill="#2ec4b6" />
        <g transform="translate(271.7 133.3)" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="8" />
          <path d="M12 7v5l3 2" />
        </g>

        <circle cx="236.0" cy="124.7" r="27" fill="#3a86ff" />
        <g transform="translate(224.0 112.7)" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M7 11V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v5" />
          <rect x="4" y="11" width="16" height="6" rx="2" />
          <path d="M7 17v3M17 17v3" />
        </g>

        <circle cx="184.0" cy="124.7" r="24" fill="#8338ec" />
        <g transform="translate(172.0 112.7)" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 9V7h18v2a3 3 0 0 0 0 6v2H3v-2a3 3 0 0 0 0-6z" />
        </g>

        <circle cx="136.3" cy="145.3" r="27" fill="#06d6a0" />
        <g transform="translate(124.3 133.3)" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="8" />
          <path d="M8.5 12.5l2.5 2.5 4.5-5" />
        </g>

        <circle cx="100.8" cy="183.3" r="24" fill="#ffbe0b" />
        <g transform="translate(88.8 171.3)" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="8" r="3.5" />
          <path d="M5 20c1-4 4-6 7-6s6 2 7 6" />
        </g>

        <circle cx="83.2" cy="232.2" r="27" fill="#ef476f" />
        <g transform="translate(71.2 220.2)" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="4" y="4" width="7" height="7" rx="1.5" />
          <rect x="13" y="4" width="7" height="7" rx="1.5" />
          <rect x="4" y="13" width="7" height="7" rx="1.5" />
          <rect x="13" y="13" width="7" height="7" rx="1.5" />
        </g>

        <circle cx="210" cy="250" r="72" fill="#fff" />
        <image href="/image/logo.png" xlink:href="/image/logo.png" x="148" y="188" width="124" height="124" />

        <path d="M48.0 112.0 L49.8 118.2 L56.0 120.0 L49.8 121.8 L48.0 128.0 L46.2 121.8 L40.0 120.0 L46.2 118.2 Z" fill="#fff" />
        <path d="M372.0 140.0 L374.2 147.8 L382.0 150.0 L374.2 152.2 L372.0 160.0 L369.8 152.2 L362.0 150.0 L369.8 147.8 Z" fill="#fff" />
        <path d="M70.0 294.0 L71.3 298.7 L76.0 300.0 L71.3 301.3 L70.0 306.0 L68.7 301.3 L64.0 300.0 L68.7 298.7 Z" fill="#fff" />
        <path d="M360.0 303.0 L361.5 308.5 L367.0 310.0 L361.5 311.5 L360.0 317.0 L358.5 311.5 L353.0 310.0 L358.5 308.5 Z" fill="#fff" />
        <path d="M300.0 64.0 L301.3 68.7 L306.0 70.0 L301.3 71.3 L300.0 76.0 L298.7 71.3 L294.0 70.0 L298.7 68.7 Z" fill="#fff" />
        <path d="M120.0 55.0 L121.1 58.9 L125.0 60.0 L121.1 61.1 L120.0 65.0 L118.9 61.1 L115.0 60.0 L118.9 58.9 Z" fill="#fff" />

        <rect x="101" y="388" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="131" y="388" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="169" y="388" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="199" y="388" width="22" height="20" rx="6" fill="#fff" opacity="0.95" />
        <rect x="229" y="388" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="267" y="388" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="297" y="388" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />

        <rect x="101" y="418" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="131" y="418" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="169" y="418" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="199" y="418" width="22" height="20" rx="6" fill="#fff" opacity="0.95" />
        <rect x="229" y="418" width="22" height="20" rx="6" fill="#fff" opacity="0.95" />
        <rect x="267" y="418" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="297" y="418" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />

        <rect x="101" y="448" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="169" y="448" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="199" y="448" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="229" y="448" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="267" y="448" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
        <rect x="297" y="448" width="22" height="20" rx="6" fill="#fff" opacity="0.22" />
      </svg>

      <div class="caption">
        <strong>Booking Kursi Lebih Mudah</strong>
        <span>Pilih kelas, jadwal, dan posisi duduk favoritmu secara real-time.</span>
      </div>
    </aside>
  </section>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('togglePw');
    const pwInput = document.getElementById('pw');

    if (toggleBtn && pwInput) {
      toggleBtn.addEventListener('click', function () {
        const isPassword = pwInput.type === 'password';
        pwInput.type = isPassword ? 'text' : 'password';

        toggleBtn.innerHTML = isPassword
          ? '<svg viewBox="0 0 24 24"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-6.5 0-10-7-10-7a18.4 18.4 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c6.5 0 10 7 10 7a18.5 18.5 0 0 1-2.16 3.19M1 1l22 22"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/></svg>'
          : '<svg viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';

        toggleBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
      });
    }
  });
</script>