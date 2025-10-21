<?php
session_start();

// If already logged in, redirect immediately
if (isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$host = "localhost";
$dbname = "jp_carshow_db"; // make sure this DB exists
$username = "root";
$password = "";

// Connect to DB
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password_input = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif (strlen($password_input) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $name, $hashed_password);
            $stmt->fetch();

            if (password_verify($password_input, $hashed_password)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;

                header("Location: index.html");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No account found with that email.";
        }
        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login | Jp's Car Showcase</title>

  <!-- Google font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg-1: #0b0b0c;
      --bg-2: #101113;
      --card: rgba(255,255,255,0.03);
      --glass: rgba(255,255,255,0.04);
      --gold:#D4AF37;
      --muted: rgba(255,255,255,0.6);
      --accent-glow: 0 6px 30px rgba(212,175,55,0.12);
    }

    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: radial-gradient(1200px 600px at 10% 10%, rgba(212,175,55,0.03), transparent 5%),
                  linear-gradient(180deg, var(--bg-1), var(--bg-2));
      color: #fff;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px;
    }

    /* Subtle moving light for luxury feel */
    .ambient-spot{
      position:fixed;
      pointer-events:none;
      inset:0;
      background:
        radial-gradient(600px 200px at 10% 15%, rgba(212,175,55,0.03), transparent 10%),
        radial-gradient(600px 200px at 90% 85%, rgba(255,255,255,0.02), transparent 10%);
      mix-blend-mode:overlay;
      z-index:0;
      animation: floaty 12s ease-in-out infinite;
    }
    @keyframes floaty{
      0%{transform:translateY(0)}
      50%{transform:translateY(-8px)}
      100%{transform:translateY(0)}
    }

    /* Container */
    .wrap{
      position:relative;
      z-index:1;
      width:100%;
      max-width:980px;
      display:grid;
      grid-template-columns: 1fr 440px;
      gap:32px;
      align-items:center;
      padding:28px;
    }

    /* Left hero area */
    .hero{
      padding:28px;
      border-radius:20px;
      background: linear-gradient(180deg, rgba(255,255,255,0.01), rgba(255,255,255,0.00));
      border: 1px solid rgba(255,255,255,0.03);
      box-shadow: var(--accent-glow);
      min-height:420px;
      display:flex;
      flex-direction:column;
      justify-content:center;
      gap:18px;
    }
    .brand{
      display:flex;
      align-items:center;
      gap:14px;
    }
    .brand .logo{
      width:72px;height:72px;border-radius:12px;
      background:linear-gradient(135deg, rgba(212,175,55,0.14), rgba(212,175,55,0.06));
      display:flex;align-items:center;justify-content:center;border:1px solid rgba(212,175,55,0.12);
      box-shadow: 0 4px 18px rgba(0,0,0,0.6), 0 6px 40px rgba(212,175,55,0.03) inset;
    }
    .brand h1{margin:0;font-size:22px;letter-spacing:0.4px}
    .brand p{margin:0;color:var(--muted);font-size:14px}

    .hero .headline{
      font-size:34px;
      line-height:1.02;
      margin-top:6px;
      color:#fff;
      text-shadow: 0 6px 30px rgba(0,0,0,0.7);
    }
    .hero .sub{
      color:var(--muted);
      max-width:520px;
      font-size:15px;
    }

    /* Login card */
    .card{
      padding:26px;
      border-radius:18px;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.015));
      border: 1px solid rgba(255,255,255,0.04);
      backdrop-filter: blur(8px) saturate(120%);
      box-shadow: 0 10px 30px rgba(0,0,0,0.6);
      min-width:320px;
    }
    .card h2{margin:0 0 12px 0;font-size:20px}
    .muted{color:var(--muted);font-size:13px;margin-bottom:8px}

    .field{
      display:flex;
      flex-direction:column;
      gap:6px;
      margin-bottom:14px;
      position:relative;
    }

    .field label{
      font-size:13px;color:var(--muted);
      display:block;
      margin-left:6px;
    }

    .input{
      background:transparent;
      border:1px solid rgba(255,255,255,0.06);
      padding:12px 14px;
      border-radius:10px;
      color:#fff;
      outline:none;
      font-size:15px;
      transition:all 180ms ease;
      box-shadow: inset 0 -6px 30px rgba(0,0,0,0.6);
    }
    .input:focus{
      border-color: rgba(212,175,55,0.9);
      box-shadow: 0 6px 30px rgba(212,175,55,0.06), inset 0 -6px 30px rgba(0,0,0,0.6);
      transform:translateY(-2px);
    }

    .pw-row{
      display:flex;
      gap:8px;
      align-items:center;
    }

    .pw-toggle{
      background:transparent;border:none;color:var(--muted);cursor:pointer;padding:8px;border-radius:8px;
      display:inline-flex;align-items:center;gap:8px;font-size:13px;
    }
    .pw-toggle:active{transform:scale(0.98)}

    .btn-login{
      appearance:none;
      width:100%;
      padding:12px 14px;
      border-radius:12px;
      border: none;
      cursor:pointer;
      font-weight:600;
      font-size:15px;
      background: linear-gradient(90deg, rgba(212,175,55,1), rgba(171,134,32,0.9));
      color: #0b0b0c;
      box-shadow: 0 10px 30px rgba(212,175,55,0.12);
      transition:transform 160ms ease, box-shadow 160ms ease, opacity 160ms ease;
    }
    .btn-login:hover{transform:translateY(-3px)}
    .small-link{display:block;text-align:center;margin-top:12px;color:var(--muted);font-size:14px;text-decoration:none}
    .small-link:hover{color:var(--gold)}

    .row-between{display:flex;justify-content:space-between;align-items:center;gap:12px}
    .checkbox{
      display:flex;align-items:center;gap:8px;color:var(--muted);font-size:14px;
    }

    /* Error banner */
    .error{
      background: linear-gradient(180deg, rgba(255,0,0,0.06), rgba(255,0,0,0.03));
      color:#ffdede;
      border:1px solid rgba(255,0,0,0.08);
      padding:10px 12px;border-radius:10px;margin-bottom:12px;font-size:14px;
    }

    /* small footer */
    .card-footer{margin-top:10px;color:var(--muted);font-size:13px;text-align:center}

    /* Responsive */
    @media (max-width:980px){
      .wrap{grid-template-columns:1fr;max-width:760px}
      .hero{order:2}
      .card{order:1}
    }
  </style>
</head>
<body>
  <div class="ambient-spot" aria-hidden="true"></div>

  <div class="wrap" role="main" aria-labelledby="signin-heading">
    <div class="hero" aria-hidden="false">
      <div class="brand">
        <div class="logo" aria-hidden="true">
          <!-- simple car-ish svg -->
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 12c0-1.657 1.343-3 3-3h12c1.657 0 3 1.343 3 3v3h-1.5a1.5 1.5 0 0 1-3 0H6.5A1.5 1.5 0 0 1 3.5 18H2v-6z" fill="#D4AF37" opacity="0.95"/>
          </svg>
        </div>
        <div>
          <h1>Jp's Car Showcase</h1>
          <p>Luxury vehicle gallery & spotlight</p>
        </div>
      </div>

      <div class="headline">Welcome back — find your next dream car.</div>
      <div class="sub">Sign in to manage showcases, uploads, and view exclusive vehicle details. Secure login with modern encryption and password hashing.</div>
    </div>

    <div class="card" role="form" aria-labelledby="signin-heading">
      <h2 id="signin-heading">Sign in to your account</h2>
      <div class="muted">Enter your account details below</div>

      <!-- server-side error display -->
      <?php if (!empty($error)): ?>
        <div class="error" id="serverError"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form id="loginForm" action="user_login.php" method="POST" novalidate>
        <div class="field">
          <label for="email">Email address</label>
          <input class="input" id="email" name="email" type="email" placeholder="you@example.com" required autocomplete="email">
        </div>

        <div class="field">
          <div class="row-between" style="align-items:flex-end">
            <label for="password">Password</label>
            <button type="button" class="pw-toggle" id="rememberBtn" title="Use saved email">Load saved</button>
          </div>

          <div class="pw-row">
            <input class="input" id="password" name="password" type="password" placeholder="••••••••" required minlength="6" autocomplete="current-password" style="flex:1">
            <button type="button" id="togglePw" class="pw-toggle" aria-label="Show password">
              <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.2"></circle>
              </svg>
            </button>
          </div>
        </div>

        <div class="row-between" style="margin-bottom:12px">
          <label class="checkbox"><input id="remember" type="checkbox" style="transform:scale(1.05)"/> Remember me</label>
          <a href="forgot.php" class="small-link" style="text-decoration:none;color:var(--muted)">Forgot password?</a>
        </div>

        <button class="btn-login" type="submit">Sign in</button>

        <a class="small-link" href="signup.php">Don't have an account? Create one</a>

        <div class="card-footer">By signing in you agree to our terms. Securely hashed passwords are used on signup.</div>
      </form>
    </div>
  </div>

  <script>
    // — Interactive behaviors: show/hide pw, remember email, client validation
    (function(){
      const form = document.getElementById('loginForm');
      const pw = document.getElementById('password');
      const toggle = document.getElementById('togglePw');
      const eyeIcon = document.getElementById('eyeIcon');
      const email = document.getElementById('email');
      const remember = document.getElementById('remember');
      const rememberBtn = document.getElementById('rememberBtn');

      // Load saved email from localStorage
      if (localStorage.getItem('jc_email')) {
        email.value = localStorage.getItem('jc_email');
        remember.checked = true;
      }

      // Toggle password visibility
      toggle.addEventListener('click', () => {
        if (pw.type === 'password') {
          pw.type = 'text';
          toggle.setAttribute('aria-label', 'Hide password');
          eyeIcon.innerHTML = '<path d="M3 3l18 18" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"></path>';
        } else {
          pw.type = 'password';
          toggle.setAttribute('aria-label', 'Show password');
          eyeIcon.innerHTML = '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.2"></circle>';
        }
      });

      // Load saved email on button click
      rememberBtn.addEventListener('click', () => {
        const saved = localStorage.getItem('jc_email');
        if (saved) {
          email.value = saved;
          remember.checked = true;
        } else {
          alert('No saved email found.');
        }
      });

      // Client-side validation + remember email handling
      form.addEventListener('submit', (e) => {
        // Clear previous server error banner (if any)
        const serverError = document.getElementById('serverError');
        if (serverError) serverError.style.display = 'none';

        // Basic client validation mirror
        const em = email.value.trim();
        const pwv = pw.value;

        if (!em || !/^\S+@\S+\.\S+$/.test(em)) {
          e.preventDefault();
          email.focus();
          showTempMessage('Please enter a valid email address.');
          return false;
        }
        if (!pwv || pwv.length < 6) {
          e.preventDefault();
          pw.focus();
          showTempMessage('Password must be at least 6 characters.');
          return false;
        }

        // Remember option - localStorage
        if (remember.checked) {
          try { localStorage.setItem('jc_email', em); } catch(e) {/* ignore */}
        } else {
          localStorage.removeItem('jc_email');
        }

        // allow normal submit to server-side PHP
      });

      // small toast for quick client messages
      function showTempMessage(msg){
        const div = document.createElement('div');
        div.textContent = msg;
        div.style.cssText = 'position:fixed;left:50%;transform:translateX(-50%);bottom:28px;background:rgba(0,0,0,0.6);color:#fff;padding:10px 14px;border-radius:10px;font-size:14px;z-index:9999';
        document.body.appendChild(div);
        setTimeout(()=>{ div.style.opacity='0'; div.addEventListener('transitionend', ()=>div.remove()); }, 2000);
      }

      // Accessibility: press Enter in inputs submits
      [email, pw].forEach(el => el.addEventListener('keydown', (ev) => {
        if (ev.key === 'Enter') {
          ev.preventDefault();
          form.dispatchEvent(new Event('submit', {cancelable:true}));
        }
      }));
    })();
  </script>
</body>
</html>
