<?php
// register.php
require_once 'db_init.php';

session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($username) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $db = getDB();
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $db->prepare("INSERT INTO users (name, username, password) VALUES (:name, :username, :password)");
            $stmt->execute([':name' => $name, ':username' => $username, ':password' => $hashed]);
            $success = 'Account created! <a href="index.php">Login here</a>.';
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'Username already taken. Please choose another.';
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink: #1a1a2e;
            --cream: #f5f0e8;
            --gold: #c9a84c;
            --gold-light: #e8d5a3;
            --muted: #7a7468;
            --error: #c0392b;
            --success: #27ae60;
        }

        body {
            min-height: 100vh;
            background: var(--ink);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Jost', sans-serif;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(201,168,76,0.08) 0%, transparent 70%);
            top: -100px; right: -100px;
        }
        body::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(201,168,76,0.06) 0%, transparent 70%);
            bottom: -50px; left: -80px;
        }

        .card {
            background: var(--cream);
            width: 420px;
            padding: 52px 48px 48px;
            position: relative;
            z-index: 1;
            animation: rise 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .card::before {
            content: '';
            position: absolute;
            top: 8px; left: 8px;
            right: -8px; bottom: -8px;
            border: 1px solid rgba(201,168,76,0.3);
            z-index: -1;
        }

        .brand {
            text-align: center;
            margin-bottom: 36px;
        }

        .brand-symbol {
            width: 40px; height: 40px;
            border: 1.5px solid var(--gold);
            transform: rotate(45deg);
            margin: 0 auto 16px;
            position: relative;
        }
        .brand-symbol::after {
            content: '';
            position: absolute;
            top: 6px; left: 6px; right: 6px; bottom: 6px;
            border: 1px solid var(--gold-light);
        }

        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 300;
            color: var(--ink);
            letter-spacing: 0.04em;
        }

        .subtitle {
            font-size: 11px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--muted);
            margin-top: 4px;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 32px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--gold-light);
        }
        .divider-dot { width: 4px; height: 4px; background: var(--gold); transform: rotate(45deg); }

        .field { margin-bottom: 20px; }

        label {
            display: block;
            font-size: 10px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 7px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d5cfc4;
            background: #faf7f2;
            font-family: 'Jost', sans-serif;
            font-size: 14px;
            color: var(--ink);
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }
        input:focus {
            border-color: var(--gold);
            background: #fff;
        }

        .alert {
            padding: 12px 14px;
            font-size: 13px;
            margin-bottom: 20px;
            border-left: 3px solid;
        }
        .alert-error  { background: #fdf0ef; color: var(--error);   border-color: var(--error); }
        .alert-success{ background: #eefaf3; color: var(--success);  border-color: var(--success); }
        .alert-success a { color: var(--success); font-weight: 500; }

        .btn {
            width: 100%;
            padding: 14px;
            background: var(--ink);
            color: var(--cream);
            border: none;
            font-family: 'Jost', sans-serif;
            font-size: 11px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            margin-top: 8px;
        }
        .btn:hover  { background: #2d2d4a; }
        .btn:active { transform: scale(0.99); }

        .login-link {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: var(--muted);
        }
        .login-link a {
            color: var(--gold);
            text-decoration: none;
            letter-spacing: 0.05em;
        }
        .login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="card">
    <div class="brand">
        <div class="brand-symbol"></div>
        <h1>Create Account</h1>
        <p class="subtitle">Join us today</p>
    </div>
    <div class="divider"><div class="divider-dot"></div></div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST" action="">
        <div class="field">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
        </div>
        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn">Create Account</button>
    </form>
    <?php endif; ?>

    <p class="login-link">Already have an account? <a href="index.php">Sign in</a></p>
</div>
</body>
</html>
