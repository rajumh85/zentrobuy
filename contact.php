<?php
session_start();
require 'db.php';

$errors = [];
$success = '';
$prefill_name = '';
$prefill_email = '';
$user_id = $_SESSION['user_id'] ?? null;

if ($user_id) {
    $stmt = $pdo->prepare("SELECT first_name, last_name, email FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    if ($u = $stmt->fetch()) {
        $prefill_name  = trim($u['first_name'] . ' ' . $u['last_name']);
        $prefill_email = $u['email'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $subject   = trim($_POST['subject'] ?? '');
    $message   = trim($_POST['message'] ?? '');

    if ($full_name === '') $errors[] = "Name is required.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if ($message === '') $errors[] = "Message cannot be empty.";

    if (!$errors) {
        $stmt = $pdo->prepare("
            INSERT INTO contact_messages (user_id, full_name, email, phone, subject, message_body)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$user_id, $full_name, $email, $phone, $subject, $message]);

        $success = "Thank you! Your message has been sent.";
        $_POST = []; // clear form values
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>ZentroBuy – Contact Us</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:system-ui,-apple-system,BlinkMacSystemFont,"Poppins",sans-serif;}
    body{min-height:100vh;background:radial-gradient(circle at top,#ffe9b3 0,#161623 45%,#050509 100%);color:#f9fafb;display:flex;align-items:center;justify-content:center;padding:20px;overflow-x:hidden;}
    .blob{position:fixed;border-radius:999px;filter:blur(70px);opacity:.6;z-index:-1;pointer-events:none;mix-blend-mode:screen;}
    .blob-1{width:260px;height:260px;background:#facc15;top:-60px;left:-30px;animation:float 10s infinite alternate ease-in-out;}
    .blob-2{width:260px;height:260px;background:#f97316;bottom:-80px;right:-40px;animation:float 12s infinite alternate ease-in-out;}
    @keyframes float{0%{transform:translate(0,0) scale(1);}100%{transform:translate(25px,-30px) scale(1.1);}}
    @keyframes cardIn{from{opacity:0;transform:translateY(20px) scale(.98);}to{opacity:1;transform:translateY(0) scale(1);}}
    .container{width:100%;max-width:900px;display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,1fr);gap:16px;animation:cardIn .7s ease-out;}
    .card{background:linear-gradient(145deg,rgba(15,23,42,.97),rgba(30,64,175,.9));border-radius:26px;padding:20px 22px 16px;box-shadow:0 26px 60px rgba(0,0,0,.7),0 0 0 1px rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);backdrop-filter:blur(18px);}
    .brand-header{display:flex;align-items:center;gap:10px;margin-bottom:10px;}
    .brand-pill{width:30px;height:30px;border-radius:999px;background:radial-gradient(circle at 30% 30%,#facc15,#f97316);display:flex;align-items:center;justify-content:center;font-weight:800;color:#111827;box-shadow:0 0 18px rgba(250,204,21,.8);}
    .brand-text{font-weight:800;letter-spacing:.14em;font-size:1.1rem;}
    .title{font-size:1.3rem;font-weight:600;margin-bottom:4px;}
    .subtitle{font-size:.86rem;color:#cbd5f5;margin-bottom:14px;}
    .form-group{margin-bottom:10px;}
    label{font-size:.8rem;display:block;margin-bottom:4px;color:#e5e7eb;}
    .input,textarea{width:100%;padding:9px 11px;border-radius:14px;border:1px solid rgba(148,163,184,.5);background:rgba(15,23,42,.9);color:#f9fafb;font-size:.9rem;outline:none;transition:all .2s ease;resize:vertical;}
    textarea{min-height:90px;max-height:200px;}
    .input:focus,textarea:focus{border-color:rgba(250,204,21,.9);box-shadow:0 0 0 1px rgba(250,204,21,.6),0 0 18px rgba(250,204,21,.3);}
    .btn-primary{padding:9px 16px;border-radius:999px;border:none;cursor:pointer;background:linear-gradient(135deg,#fde047,#f97316);color:#111827;font-weight:600;font-size:.9rem;box-shadow:0 10px 20px rgba(248,181,33,.45),0 0 0 1px rgba(180,83,9,.5);transition:transform .15s ease,box-shadow .15s ease,filter .15s ease;margin-top:4px;}
    .btn-primary:hover{transform:translateY(-1px);filter:brightness(1.05);box-shadow:0 14px 30px rgba(248,181,33,.55),0 0 0 1px rgba(180,83,9,.7);}
    .links-row{margin-top:10px;font-size:.8rem;}
    .links-row a{color:#e5e7eb;text-decoration:none;margin-right:10px;}
    .links-row a:hover{text-decoration:underline;}
    .info-card-title{font-size:1rem;font-weight:600;margin-bottom:8px;}
    .info-section{margin-bottom:10px;}
    .info-line{display:flex;align-items:flex-start;gap:6px;margin-bottom:6px;font-size:.85rem;}
    .info-line span.icon{width:18px;text-align:center;margin-top:1px;}
    .info-line a{color:#e5e7eb;text-decoration:none;}
    .info-line a:hover{text-decoration:underline;}
    .social-row{display:flex;gap:8px;flex-wrap:wrap;margin-top:6px;}
    .social-pill{padding:4px 9px;border-radius:999px;border:1px solid rgba(148,163,184,.6);font-size:.78rem;display:flex;align-items:center;gap:4px;background:rgba(15,23,42,.8);}
    .small-note{font-size:.76rem;color:#9ca3af;margin-top:8px;}
    .errors{background:rgba(239,68,68,.1);border:1px solid rgba(248,113,113,.8);color:#fecaca;padding:8px 10px;border-radius:12px;font-size:.8rem;margin-bottom:8px;}
    .success{background:rgba(22,163,74,.1);border:1px solid rgba(74,222,128,.7);color:#bbf7d0;padding:8px 10px;border-radius:12px;font-size:.8rem;margin-bottom:8px;}
    @media (max-width:760px){.container{grid-template-columns:minmax(0,1fr);}}
  </style>
</head>
<body>
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>

  <div class="container">
    <div class="card">
      <div class="brand-header">
        <div class="brand-pill">Z</div>
        <div class="brand-text">ZENTROBUY</div>
      </div>
      <div class="title">Contact us</div>
      <div class="subtitle">
        Have feedback, a feature idea, or facing an issue? Send us a message and the ZentroBuy team will get back to you.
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
        <div class="form-group">
          <label for="name">Full name</label>
          <input id="name" name="full_name" type="text" class="input"
                 value="<?= htmlspecialchars($_POST['full_name'] ?? $prefill_name) ?>" />
        </div>
        <div class="form-group">
          <label for="email">Email address</label>
          <input id="email" name="email" type="email" class="input"
                 value="<?= htmlspecialchars($_POST['email'] ?? $prefill_email) ?>" />
        </div>
        <div class="form-group">
          <label for="phone">Phone (optional)</label>
          <input id="phone" name="phone" type="text" class="input"
                 value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" />
        </div>
        <div class="form-group">
          <label for="topic">Subject</label>
          <input id="topic" name="subject" type="text" class="input"
                 value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" />
        </div>
        <div class="form-group">
          <label for="message">Message</label>
          <textarea id="message" name="message"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn-primary">Send message</button>
      </form>

      <div class="links-row">
        <a href="index.php">← Back to main launcher</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      </div>
    </div>

    <div class="card">
      <div class="info-card-title">Contact details</div>

      <div class="info-section">
        <div class="info-line">
          <span class="icon">📧</span>
          <span>Email: <a href="mailto:support@zentrobuy.example">support@zentrobuyforyou69@gmail.com</a></span>
        </div>
        <div class="info-line">
          <span class="icon">📞</span>
          <span>Phone: +91-9113963499</span>
        </div>
        <div class="info-line">
          <span class="icon">📍</span>
          <span>Location: Bengaluru, India</span>
        </div>
      </div>

      <div class="info-section">
        <div class="info-line">
          <span class="icon">📸</span>
          <span>Instagram: <a href="#">@zentrobuy</a></span>
        </div>
        <div class="info-line">
          <span class="icon">🐦</span>
          <span>X (Twitter): <a href="#">@zentrobuy</a></span>
        </div>
        <div class="info-line">
          <span class="icon">🌐</span>
          <span>Website: <a href="index.php">zentrobuy.app</a></span>
        </div>
      </div>

      <div class="info-section">
        <div class="info-line">
          <span class="icon">💼</span>
          <span>Business enquiries: <a href="mailto:business@zentrobuy.example">business@zentrobuy.example</a></span>
        </div>
      </div>

      <div class="social-row">
        <div class="social-pill">📱 24x7 email support</div>
        <div class="social-pill">⚡ Fast bug responses</div>
        <div class="social-pill">💡 Open to feature ideas</div>
      </div>

      <div class="small-note">
        We usually respond within 1–2 business days. For critical issues, please mention “URGENT” in your subject line.
      </div>
    </div>
  </div>
</body>
</html>
