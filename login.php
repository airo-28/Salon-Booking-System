<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin | Gwen's Salon</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500;1,600&family=Jost:wght@300;400;500;600&display=swap"
    rel="stylesheet">

  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --rose: #d6588f;
      --rose-deep: #b8467a;
      --rose-light: #f6c9da;
      --rose-pale: #fdeef4;
      --white: #ffffff;
      --ink: #34252e;
      --ink-soft: rgba(52, 37, 46, 0.55);
      --ink-faint: rgba(52, 37, 46, 0.32);
    }

    html,
    body {
      height: 100%;
    }

    body {
      font-family: 'Jost', sans-serif;
      font-weight: 300;
      background: var(--white);
      min-height: 100vh;
      display: flex;
      align-items: stretch;
      justify-content: center;
      color: var(--ink);
    }

    /* ── Shell ── */
    .shell {
      width: 100%;
      max-width: 960px;
      margin: auto;
      display: grid;
      grid-template-columns: 0.82fr 1fr;
      min-height: 600px;
      box-shadow: 0 30px 70px -30px rgba(184, 70, 122, 0.25);
      border-radius: 18px;
      overflow: hidden;
    }

    /* ── Brand panel ── */
    .brand-panel {
      position: relative;
      background: linear-gradient(165deg, var(--rose) 0%, var(--rose-deep) 100%);
      color: var(--white);
      padding: 56px 44px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      overflow: hidden;
    }

    .brand-panel .ring {
      position: absolute;
      border-radius: 50%;
      border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .brand-panel .ring.r1 {
      width: 320px;
      height: 320px;
      top: -120px;
      right: -110px;
    }

    .brand-panel .ring.r2 {
      width: 220px;
      height: 220px;
      bottom: -90px;
      left: -70px;
      border-color: rgba(255, 255, 255, 0.12);
    }

    .brand-top {
      position: relative;
      z-index: 2;
    }

    .brand-eyebrow {
      font-size: 10px;
      letter-spacing: 0.32em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.78);
      margin-bottom: 18px;
    }

    .brand-name {
      font-family: 'Cormorant Garamond', serif;
      font-style: italic;
      font-weight: 500;
      font-size: 52px;
      line-height: 1.05;
      letter-spacing: 0.01em;
    }

    .brand-name span {
      display: block;
      font-style: normal;
      font-weight: 400;
      font-size: 16px;
      letter-spacing: 0.34em;
      text-transform: uppercase;
      margin-top: 10px;
      color: rgba(255, 255, 255, 0.85);
    }

    .brand-sprig {
      position: relative;
      z-index: 2;
      width: 130px;
      opacity: 0.92;
    }

    .brand-foot {
      position: relative;
      z-index: 2;
      font-size: 12px;
      line-height: 1.7;
      color: rgba(255, 255, 255, 0.75);
      letter-spacing: 0.02em;
    }

    /* ── Form panel ── */
    .form-panel {
      background: var(--white);
      padding: 56px 48px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .form-panel-inner {
      max-width: 320px;
      width: 100%;
      margin: 0 auto;
    }

    .panel-eyebrow {
      font-size: 10px;
      letter-spacing: 0.26em;
      text-transform: uppercase;
      color: var(--rose-deep);
      margin-bottom: 10px;
    }

    .panel-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: 30px;
      font-weight: 500;
      color: var(--ink);
      margin-bottom: 8px;
    }

    .panel-sub {
      font-size: 13px;
      color: var(--ink-soft);
      margin-bottom: 34px;
      line-height: 1.5;
    }

    /* ── Fields ── */
    .field {
      margin-bottom: 22px;
    }

    .field label {
      display: block;
      font-size: 10px;
      font-weight: 500;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--ink-soft);
      margin-bottom: 8px;
    }

    .field input {
      width: 100%;
      background: var(--rose-pale);
      border: 1px solid transparent;
      border-bottom: 2px solid var(--rose-light);
      border-radius: 6px 6px 0 0;
      padding: 12px 14px;
      font-family: 'Jost', sans-serif;
      font-size: 15px;
      font-weight: 400;
      color: var(--ink);
      outline: none;
      transition: border-color 0.2s, background 0.2s;
    }

    .field input::placeholder {
      color: var(--ink-faint);
      font-weight: 300;
    }

    .field input:focus {
      border-bottom-color: var(--rose-deep);
      background: var(--white);
    }

    .field input:-webkit-autofill {
      -webkit-box-shadow: 0 0 0 100px var(--rose-pale) inset;
      -webkit-text-fill-color: var(--ink);
      caret-color: var(--ink);
    }

    /* ── Button ── */
    .btn-wrap {
      margin-top: 30px;
    }

    .btn-login {
      display: block;
      width: 100%;
      padding: 14px;
      background: var(--rose-deep);
      border: none;
      font-family: 'Jost', sans-serif;
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--white);
      cursor: pointer;
      border-radius: 7px;
      transition: background 0.2s, transform 0.1s;
    }

    .btn-login:hover {
      background: var(--rose);
    }

    .btn-login:active {
      transform: scale(0.99);
    }

    .btn-login:focus-visible,
    .field input:focus-visible {
      outline: 2px solid var(--rose-deep);
      outline-offset: 2px;
    }

    /* ── Footer note ── */
    .panel-footer {
      margin-top: 26px;
      text-align: center;
      font-size: 11px;
      color: var(--ink-faint);
      letter-spacing: 0.04em;
    }

    /* ── Modal ── */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(52, 37, 46, 0.45);
      z-index: 100;
      align-items: center;
      justify-content: center;
    }

    .modal-overlay.show {
      display: flex;
    }

    .modal-box {
      background: var(--white);
      border-radius: 14px;
      padding: 38px 32px;
      max-width: 340px;
      width: 90%;
      text-align: center;
      box-shadow: 0 30px 60px -20px rgba(52, 37, 46, 0.35);
    }

    .modal-box .modal-icon {
      width: 40px;
      height: 40px;
      margin: 0 auto 16px;
      border-radius: 50%;
      background: var(--rose-pale);
      color: var(--rose-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
    }

    .modal-box h3 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 22px;
      font-weight: 500;
      color: var(--ink);
      margin-bottom: 10px;
    }

    .modal-box p {
      font-size: 13px;
      color: var(--ink-soft);
      line-height: 1.6;
      margin-bottom: 26px;
    }

    .modal-close {
      background: var(--rose-deep);
      border: none;
      color: var(--white);
      font-family: 'Jost', sans-serif;
      font-size: 10px;
      font-weight: 500;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      padding: 11px 28px;
      cursor: pointer;
      border-radius: 7px;
      transition: background 0.2s;
    }

    .modal-close:hover {
      background: var(--rose);
    }

    /* ── Responsive ── */
    @media (max-width: 760px) {
      body {
        align-items: flex-start;
      }

      .shell {
        grid-template-columns: 1fr;
        border-radius: 0;
        min-height: 100vh;
        box-shadow: none;
      }

      .brand-panel {
        padding: 40px 32px 36px;
      }

      .brand-name {
        font-size: 40px;
      }

      .brand-sprig {
        display: none;
      }

      .form-panel {
        padding: 40px 28px 56px;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      * {
        transition: none !important;
      }
    }
  </style>
</head>

<body>

  <div class="shell">

    <!-- Brand panel -->
    <div class="brand-panel">
      <div class="ring r1" aria-hidden="true"></div>
      <div class="ring r2" aria-hidden="true"></div>

      <div class="brand-top">
        <p class="brand-eyebrow">Established &amp; trusted</p>
        <h1 class="brand-name">Gwen's<span>Salon</span></h1>
      </div>

      <svg class="brand-sprig" viewBox="0 0 130 160" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M65 150 C 65 110, 65 70, 65 18" stroke="white" stroke-opacity="0.85" stroke-width="1.4" stroke-linecap="round"/>
        <path d="M65 60 C 50 50, 38 40, 30 24" stroke="white" stroke-opacity="0.7" stroke-width="1.2" stroke-linecap="round" fill="none"/>
        <path d="M65 85 C 82 76, 95 64, 102 48" stroke="white" stroke-opacity="0.7" stroke-width="1.2" stroke-linecap="round" fill="none"/>
        <path d="M65 110 C 48 104, 34 96, 24 84" stroke="white" stroke-opacity="0.6" stroke-width="1.2" stroke-linecap="round" fill="none"/>
        <circle cx="65" cy="16" r="6" stroke="white" stroke-opacity="0.85" stroke-width="1.2"/>
        <circle cx="28" cy="22" r="4" stroke="white" stroke-opacity="0.6" stroke-width="1.1"/>
        <circle cx="104" cy="46" r="4" stroke="white" stroke-opacity="0.6" stroke-width="1.1"/>
      </svg>

      <p class="brand-foot">Private portal for stylists and front-desk staff.<br>Sign in with the credentials provided by management.</p>
    </div>

    <!-- Form panel -->
    <div class="form-panel">
      <div class="form-panel-inner">
        <p class="panel-eyebrow">Admin portal</p>
        <h2 class="panel-title">Welcome back</h2>
        <p class="panel-sub">Sign in to manage bookings, staff schedules, and client records.</p>

        <form action="process_login.php" method="POST">
          <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required
              autocomplete="username">
          </div>
          <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required
              autocomplete="current-password">
          </div>
          <div class="btn-wrap">
            <button type="submit" class="btn-login">Sign in</button>
          </div>
        </form>

        <p class="panel-footer">Authorized personnel only</p>
      </div>
    </div>

  </div>

  <!-- Error Modal -->
  <div class="modal-overlay" id="errorModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-box">
      <div class="modal-icon" aria-hidden="true">!</div>
      <h3 id="modalTitle">Something went wrong</h3>
      <p id="errorMessage">An unexpected error occurred.</p>
      <button class="modal-close"
        onclick="document.getElementById('errorModal').classList.remove('show')">Dismiss</button>
    </div>
  </div>

  <script>
    (function () {
      const urlParams = new URLSearchParams(window.location.search);
      const error = urlParams.get('error');

      if (error) {
        const messages = {
          emptyfields: 'Username and password are both required to continue.',
          invalidpassword: 'That password doesn\'t match our records. Please try again.',
          nouser: 'No admin account was found with that username.'
        };

        const msg = messages[error] || 'An unknown error occurred. Please try again.';
        document.getElementById('errorMessage').textContent = msg;
        document.getElementById('errorModal').classList.add('show');

        history.replaceState(null, null, window.location.pathname);
      }

      document.getElementById('errorModal').addEventListener('click', function (e) {
        if (e.target === this) this.classList.remove('show');
      });
    })();
  </script>

</body>

</html>