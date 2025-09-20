<?php
require_once __DIR__.'/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $u = trim($_POST['username'] ?? ''); $p = trim($_POST['password'] ?? '');
  if ($u===ADMIN_USER && $p===ADMIN_PASS){ $_SESSION['admin_logged_in']=true; $next=$_GET['next'] ?? 'admin.php'; header("Location: ".$next); exit; }
  else $error='Username atau password salah.';
}
?><!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Login Admin — UGM DSH</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-50 grid place-items-center">
<form method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 w-full max-w-sm">
<h1 class="text-xl font-bold mb-4">Login Admin</h1>
<?php if($error): ?><div class="mb-3 text-red-600 text-sm"><?php echo htmlspecialchars($error,ENT_QUOTES,'UTF-8'); ?></div><?php endif; ?>
<label class="text-sm font-medium">Username</label>
<input name="username" class="mt-1 w-full rounded-lg border px-3 py-2" required>
<label class="text-sm font-medium mt-3 block">Password</label>
<input type="password" name="password" class="mt-1 w-full rounded-lg border px-3 py-2" required>
<button class="mt-4 w-full px-4 py-2 rounded-lg bg-emerald-600 text-white font-semibold">Masuk</button>
</form></body></html>