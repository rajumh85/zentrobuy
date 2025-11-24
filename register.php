<?php
session_start();
require 'db.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name'] ?? '');
    $last  = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass1 = $_POST['password'] ?? '';
    $pass2 = $_POST['password_confirm'] ?? '';
    $usage = trim($_POST['usage_preference'] ?? '');

    if ($first === '') $errors[] = "First name is required.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if (strlen($pass1) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if ($pass1 !== $pass2) {
        $errors[] = "Passwords do not match.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "This email is already registered.";
        } else {
            $hash = password_hash($pass1, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (first_name, last_name, email, password_hash, usage_preference)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$first, $last, $email, $hash, $usage]);

            $success = "Account created successfully! You can now login.";
            // clear form fields
            $_POST = [];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>ZentroBuy – Create Account</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:system-ui,-apple-system,BlinkMacSystemFont,"Poppins",sans-serif;}
    body{
      min-height:100vh;
      background:radial-gradient(circle at top,#ffe9b3 0,#161623 45%,#050509 100%);
      color:#f9fafb;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:20px;
      overflow-x:hidden;
    }
    .blob{position:fixed;border-radius:999px;filter:blur(70px);opacity:.6;z-index:-1;pointer-events:none;mix-blend-mode:screen;}
    .blob-1{width:260px;height:260px;background:#facc15;top:-60px;left:-30px;animation:float 10s infinite alternate ease-in-out;}
    .blob-2{width:260px;height:260px;background:#f97316;bottom:-80px;right:-40px;animation:float 12s infinite alternate ease-in-out;}
    @keyframes float{0%{transform:translate(0,0) scale(1);}100%{transform:translate(25px,-30px) scale(1.1);}}
    @keyframes cardIn{from{opacity:0;transform:translateY(20px) scale(.98);}to{opacity:1;transform:translateY(0) scale(1);}}
    .wrapper{width:100%;max-width:480px;animation:cardIn .7s ease-out;}
    .brand-header{display:flex;align-items:center;gap:10px;margin-bottom:14px;justify-content:center;}
    .brand-pill{width:30px;height:30px;border-radius:999px;background:radial-gradient(circle at 30% 30%,#facc15,#f97316);display:flex;align-items:center;justify-content:center;font-weight:800;color:#111827;box-shadow:0 0 18px rgba(250,204,21,.8);}
    .brand-text{font-weight:800;letter-spacing:.14em;font-size:1.2rem;}
    .card{background:linear-gradient(145deg,rgba(15,23,42,.97),rgba(30,64,175,.9));border-radius:26px;padding:22px 22px 16px;box-shadow:0 26px 60px rgba(0,0,0,.7),0 0 0 1px rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);backdrop-filter:blur(18px);}
    .card-header{margin-bottom:14px;}
    .card-title{font-size:1.3rem;font-weight:600;margin-bottom:4px;}
    .card-subtitle{font-size:.85rem;color:#cbd5f5;opacity:.9;}
    .form-row{display:flex;gap:10px;}
    .form-group{margin-bottom:12px;flex:1;}
    label{font-size:.8rem;display:block;margin-bottom:4px;color:#e5e7eb;}
    .input,select{width:100%;padding:10px 12px;border-radius:999px;border:1px solid rgba(148,163,184,.5);background:rgba(15,23,42,.9);color:#f9fafb;font-size:.9rem;outline:none;transition:all .2s ease;}
    .input:focus,select:focus{border-color:rgba(250,204,21,.9);box-shadow:0 0 0 1px rgba(250,204,21,.6),0 0 18px rgba(250,204,21,.3);}
    .btn-primary{width:100%;padding:10px 14px;border-radius:999px;border:none;cursor:pointer;background:linear-gradient(135deg,#fde047,#f97316);color:#111827;font-weight:600;font-size:.95rem;box-shadow:0 10px 20px rgba(248,181,33,.45),0 0 0 1px rgba(180,83,9,.5);transition:transform .15s ease,box-shadow .15s ease,filter .15s ease;margin-bottom:8px;}
    .btn-primary:hover{transform:translateY(-1px);filter:brightness(1.05);box-shadow:0 14px 30px rgba(248,181,33,.55),0 0 0 1px rgba(180,83,9,.7);}
    .btn-primary:active{transform:translateY(1px);box-shadow:0 4px 12px rgba(248,181,33,.4),0 0 0 1px rgba(180,83,9,.4);}
    .small-links{text-align:center;font-size:.78rem;color:#9ca3af;margin-bottom:8px;}
    .small-links a{color:#e5e7eb;text-decoration:none;}
    .small-links a:hover{text-decoration:underline;}
    .errors{background:rgba(239,68,68,.1);border:1px solid rgba(248,113,113,.8);color:#fecaca;padding:8px 10px;border-radius:12px;font-size:.8rem;margin-bottom:8px;}
    .success{background:rgba(22,163,74,.1);border:1px solid rgba(74,222,128,.7);color:#bbf7d0;padding:8px 10px;border-radius:12px;font-size:.8rem;margin-bottom:8px;}
    .contact-strip{margin-top:10px;border-top:1px solid rgba(148,163,184,.4);padding-top:8px;font-size:.78rem;color:#d1d5db;}
    .contact-line{display:flex;align-items:center;gap:6px;margin-bottom:4px;}
    .contact-line span.icon{width:18px;text-align:center;}
    .contact-line a{color:#e5e7eb;text-decoration:none;}
    .contact-line a:hover{text-decoration:underline;}
  </style>
</head>
<body>
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>

  <div class="wrapper">
    <div class="brand-header">
      <div class="brand-pill">Z</div>
      <div class="brand-text">ZENTROBUY</div>
    </div>

    <div class="card">
      <div class="card-header">
        <div class="card-title">Create your account</div>
        <div class="card-subtitle">Join ZentroBuy and launch your shopping from one unified dashboard.</div>
      </div>

      <?php if ($errors): ?>
        <div class="errors">
          <?php foreach ($errors as $e): ?>
            <div>• <?= htmlspecialchars($e) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="form-row">
          <div class="form-group">
            <label for="firstName">First name</label>
            <input id="firstName" name="first_name" type="text" class="input"
                   value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" />
          </div>
          <div class="form-group">
            <label for="lastName">Last name</label>
            <input id="lastName" name="last_name" type="text" class="input"
                   value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" />
          </div>
        </div>

        <div class="form-group">
          <label for="regEmail">Email address</label>
          <input id="regEmail" name="email" type="email" class="input"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
        </div>

        <div class="form-group">
          <label for="regPassword">Password</label>
          <input id="regPassword" name="password" type="password" class="input" />
        </div>

        <div class="form-group">
          <label for="regPassword2">Confirm password</label>
          <input id="regPassword2" name="password_confirm" type="password" class="input" />
        </div>

        <div class="form-group">
          <label for="usage">How do you shop most?</label>
          <select id="usage" name="usage_preference">
            <option value="">Select</option>
            <option <?= (($_POST['usage_preference']??'')==='Casual deals & offers')?'selected':''; ?>>
              Casual deals & offers
            </option>
            <option <?= (($_POST['usage_preference']??'')==='Electronics & gadgets')?'selected':''; ?>>
              Electronics & gadgets
            </option>
            <option <?= (($_POST['usage_preference']??'')==='Fashion & lifestyle')?'selected':''; ?>>
              Fashion & lifestyle
            </option>
            <option <?= (($_POST['usage_preference']??'')==='Home, kitchen & appliances')?'selected':''; ?>>
              Home, kitchen & appliances
            </option>
            <option <?= (($_POST['usage_preference']??'')==='Everything, I shop a lot')?'selected':''; ?>>
              Everything, I shop a lot
            </option>
          </select>
        </div>

        <button type="submit" class="btn-primary">Create account</button>
      </form>

      <div class="small-links">
        Already have an account? <a href="login.php">Login here</a>
      </div>
      <div class="small-links">
        <a href="index.php">← Back to main launcher</a>
      </div>

      <div class="contact-strip">
        <div class="contact-line">
          <span class="icon">📧</span>
          <span>Email: <a href="mailto:support@zentrobuy.example">support@zentrobuyforyou69@gmail.com</a></span>
        </div>
        <div class="contact-line">
          <span class="icon">📞</span>
          <span>Phone: +91-9113963499</span>
        </div>
        <div class="contact-line">
          <span class="icon">📸</span>
          <span>Instagram: <a href="#">@zentrobuy</a></span>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
