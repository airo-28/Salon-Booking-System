<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin | Gwen's Salon</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500&display=swap"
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
      --plum-dark: #5a2a45;
      /* deep rose background */
      --plum-mid: #a04f78;
      /* medium pink */
      --plum-light: #d989b5;
      /* soft pink accent */

      --gold: #f4b6d2;
      /* blush pink */
      --gold-light: #ffd6e7;
      /* light pink */

      --cream: #fff6fa;
      /* pale pink-white */
      --blush: #ffe6f0;

      --text-on-dark: rgba(255, 246, 250, 0.9);
      --text-muted: rgba(255, 246, 250, 0.55);
    }

    html,
    body {
      height: 100%;
    }

    body {
      font-family: 'Jost', sans-serif;
      font-weight: 300;
      background-color: var(--plum-dark);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      overflow: hidden;
      position: relative;
    }

    /* ── Ambient petal shapes ── */
    .bg-petal {
      position: fixed;
      border-radius: 50% 10% 50% 10%;
      opacity: 0.06;
      pointer-events: none;
    }

    .bg-petal:nth-child(1) {
      width: 420px;
      height: 420px;
      background: var(--plum-light);
      top: -120px;
      right: -100px;
      transform: rotate(25deg);
    }

    .bg-petal:nth-child(2) {
      width: 300px;
      height: 300px;
      background: var(--gold);
      bottom: -80px;
      left: -80px;
      transform: rotate(-15deg);
    }

    .bg-petal:nth-child(3) {
      width: 200px;
      height: 200px;
      background: var(--plum-light);
      bottom: 80px;
      right: 40px;
      border-radius: 50%;
      opacity: 0.05;
    }

    /* ── Gold divider line ── */
    .gold-rule {
      width: 48px;
      height: 1px;
      background: var(--gold);
      margin: 0 auto;
      opacity: 0.7;
    }

    /* ── Card ── */
    .card {
      position: relative;
      z-index: 10;
      width: 100%;
      max-width: 400px;
      margin: 1rem;
      padding: 48px 44px 44px;
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(201, 168, 76, 0.22);
      border-radius: 4px;
      backdrop-filter: blur(20px);
    }

    /* ── Corner accents ── */
    .card::before,
    .card::after {
      content: '';
      position: absolute;
      width: 18px;
      height: 18px;
      border-color: var(--gold);
      border-style: solid;
      opacity: 0.5;
    }

    .card::before {
      top: 12px;
      left: 12px;
      border-width: 1px 0 0 1px;
    }

    .card::after {
      bottom: 12px;
      right: 12px;
      border-width: 0 1px 1px 0;
    }

    /* ── Header ── */
    .card-header {
      text-align: center;
      margin-bottom: 36px;
    }

    .scissors-icon {
      display: inline-block;
      font-size: 22px;
      color: var(--gold);
      margin-bottom: 14px;
      letter-spacing: 6px;
      opacity: 0.85;
    }

    .salon-name {
      font-family: 'Cormorant Garamond', serif;
      font-size: 13px;
      font-weight: 500;
      letter-spacing: 0.28em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 10px;
      opacity: 0.85;
    }

    .card-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: 38px;
      font-weight: 400;
      font-style: italic;
      color: var(--cream);
      line-height: 1.15;
      margin-bottom: 16px;
    }

    /* ── Form ── */
    .field {
      margin-bottom: 22px;
    }

    .field label {
      display: block;
      font-size: 10px;
      font-weight: 500;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--gold);
      opacity: 0.75;
      margin-bottom: 8px;
    }

    .field input {
      width: 100%;
      background: rgba(255, 255, 255, 0.05);
      border: none;
      border-bottom: 1px solid rgba(201, 168, 76, 0.3);
      padding: 10px 0;
      font-family: 'Jost', sans-serif;
      font-size: 15px;
      font-weight: 300;
      color: var(--cream);
      outline: none;
      transition: border-color 0.25s;
      border-radius: 0;
    }

    .field input::placeholder {
      color: var(--text-muted);
      font-weight: 300;
    }

    .field input:focus {
      border-bottom-color: var(--gold);
    }

    .field input:-webkit-autofill {
      -webkit-box-shadow: 0 0 0 100px #2e0e2b inset;
      -webkit-text-fill-color: var(--cream);
      caret-color: var(--cream);
    }

    /* ── Button ── */
    .btn-wrap {
      margin-top: 32px;
    }

    .btn-login {
      display: block;
      width: 100%;
      padding: 13px;
      background: transparent;
      border: 1px solid rgba(201, 168, 76, 0.55);
      font-family: 'Jost', sans-serif;
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.22em;
      text-transform: uppercase;
      color: var(--gold);
      cursor: pointer;
      border-radius: 2px;
      transition: background 0.2s, color 0.2s, border-color 0.2s;
    }

    .btn-login:hover {
      background: rgba(201, 168, 76, 0.12);
      border-color: var(--gold);
    }

    .btn-login:active {
      transform: scale(0.99);
    }

    /* ── Footer note ── */
    .card-footer {
      margin-top: 28px;
      text-align: center;
      font-size: 11px;
      color: var(--text-muted);
      letter-spacing: 0.05em;
    }

    /* ── Modal ── */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.55);
      z-index: 100;
      align-items: center;
      justify-content: center;
    }

    .modal-overlay.show {
      display: flex;
    }

    .modal-box {
      background: #2a0d27;
      border: 1px solid rgba(201, 168, 76, 0.25);
      border-radius: 4px;
      padding: 36px 32px;
      max-width: 340px;
      width: 90%;
      text-align: center;
    }

    .modal-box .modal-icon {
      font-size: 28px;
      margin-bottom: 14px;
    }

    .modal-box h3 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 22px;
      font-style: italic;
      color: var(--cream);
      margin-bottom: 10px;
    }

    .modal-box p {
      font-size: 13px;
      color: var(--text-on-dark);
      line-height: 1.6;
      margin-bottom: 24px;
    }

    .modal-close {
      background: transparent;
      border: 1px solid rgba(201, 168, 76, 0.4);
      color: var(--gold);
      font-family: 'Jost', sans-serif;
      font-size: 10px;
      font-weight: 500;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      padding: 10px 28px;
      cursor: pointer;
      border-radius: 2px;
      transition: background 0.2s;
    }

    .modal-close:hover {
      background: rgba(201, 168, 76, 0.1);
    }
  </style>
</head>

<body>

  <div class="bg-petal"></div>
  <div class="bg-petal"></div>
  <div class="bg-petal"></div>

  <div class="card">

    <div class="card-header">
      <div class="scissors-icon" aria-hidden="true">✦ ✂ ✦</div>
      <p class="salon-name">Gwen's Salon</p>
      <h1 class="card-title">Admin Portal</h1>
      <div class="gold-rule"></div>
    </div>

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

    <p class="card-footer">Authorized personnel only</p>

  </div>

  <!-- Error Modal -->
  <div class="modal-overlay" id="errorModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-box">
      <div class="modal-icon" aria-hidden="true">✦</div>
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