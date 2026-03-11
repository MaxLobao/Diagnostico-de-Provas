<?php
$title = 'Login / Cadastro';
require __DIR__.'/../partials/header.php';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$tab = $_GET['tab'] ?? 'login';

/**
 * Ajuste estes helpers conforme seu projeto:
 * - db() deve retornar PDO (SQLite ou Postgres futuramente)
 * - redirect() e url() já existem no seu projeto
 * - flash_set() já existe no seu projeto
 */

function ensure_users_payment_columns(PDO $pdo): void {
  // Para SQLite: checa colunas e cria se não existirem
  // (modo protótipo, sem migrations formais)
  $cols = [];
  $stmt = $pdo->query("PRAGMA table_info(users)");
  if ($stmt) $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);

  $names = array_map(fn($c) => $c['name'], $cols);

  $need = [
    'payment_status' => "ALTER TABLE users ADD COLUMN payment_status TEXT DEFAULT 'pending'",
    'plan'           => "ALTER TABLE users ADD COLUMN plan TEXT DEFAULT 'pro'",
    'payment_method' => "ALTER TABLE users ADD COLUMN payment_method TEXT DEFAULT NULL",
    'paid_at'        => "ALTER TABLE users ADD COLUMN paid_at TEXT DEFAULT NULL",
  ];

  foreach ($need as $col => $sql) {
    if (!in_array($col, $names, true)) {
      try { $pdo->exec($sql); } catch (\Throwable $e) { /* ignore */ }
    }
  }
}

function user_find_by_email(PDO $pdo, string $email): ?array {
  $st = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
  $st->execute([$email]);
  $r = $st->fetch(PDO::FETCH_ASSOC);
  return $r ?: null;
}

function user_create_pending(PDO $pdo, string $name, string $email, string $password): int {
  // senha: protótipo -> password_hash (ok)
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $now = date('c');

  $st = $pdo->prepare("
    INSERT INTO users (name, email, password, created_at, payment_status, plan)
    VALUES (?, ?, ?, ?, 'pending', 'pro')
  ");
  $st->execute([$name, $email, $hash, $now]);
  return (int)$pdo->lastInsertId();
}

function user_mark_paid(PDO $pdo, int $userId, string $method): void {
  $now = date('c');
  $st = $pdo->prepare("
    UPDATE users
    SET payment_status='paid', payment_method=?, paid_at=?
    WHERE id=?
  ");
  $st->execute([$method, $now, $userId]);
}

function user_login(PDO $pdo, string $email, string $password): ?array {
  $u = user_find_by_email($pdo, $email);
  if (!$u) return null;
  if (empty($u['password']) || !password_verify($password, $u['password'])) return null;
  return $u;
}

// =====================
// POST actions
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  if ($action === 'register') {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($name === '' || $email === '' || strlen($password) < 6) {
      flash_set('warning', 'Preencha nome, email válido e senha (mín. 6).');
      redirect(url('auth', ['tab'=>'register']));
    }

    $pdo = db();
    ensure_users_payment_columns($pdo);

    if (user_find_by_email($pdo, $email)) {
      flash_set('warning', 'Esse e-mail já está cadastrado. Faça login.');
      redirect(url('auth', ['tab'=>'login']));
    }

    $userId = user_create_pending($pdo, $name, $email, $password);

    // Marca sessão de "pendente de pagamento"
    $_SESSION['pending_payment_user_id'] = $userId;

    // Vai para tela de pagamento
    redirect(url('pagamento'));
  }

  if ($action === 'login') {
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $pdo = db();
    ensure_users_payment_columns($pdo);

    $u = user_login($pdo, $email, $password);
    if (!$u) {
      flash_set('warning', 'Email ou senha inválidos.');
      redirect(url('auth', ['tab'=>'login']));
    }

    // Se ainda não pagou, manda pra pagamento
    if (($u['payment_status'] ?? 'pending') !== 'paid') {
      $_SESSION['pending_payment_user_id'] = (int)$u['id'];
      flash_set('warning', 'Finalize o pagamento para continuar.');
      redirect(url('pagamento'));
    }

    // login ok
    $_SESSION['user_id'] = (int)$u['id'];
    flash_set('success', 'Bem-vindo!');
    redirect(url('dashboard'));
  }
}
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-6">
      <div class="card border-0 shadow-sm rounded-5 overflow-hidden">
        <div class="card-header bg-white text-black p-4">
          <div class="d-flex align-items-center gap-2">
            <img src="/assets/img/logo.png" width="70" height="50" class="rounded-2" alt="logo">
            <div>
              <div class="fw-semibold">Diagnóstico de Provas</div>
              <div class="small text-black-50">Entre ou crie sua conta</div>
            </div>
          </div>
        </div>

        <div class="card-body p-4 p-md-5">
          <ul class="nav nav-pills nav-fill mb-4">
            <li class="nav-item">
              <a class="nav-link <?= $tab==='login'?'active':'' ?>" href="<?= e(url('auth',['tab'=>'login'])) ?>">Login</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $tab==='register'?'active':'' ?>" href="<?= e(url('auth',['tab'=>'register'])) ?>">Cadastro</a>
            </li>
          </ul>

          <?php if ($tab === 'register'): ?>
            <form method="post" action="<?= e(url('auth',['tab'=>'register'])) ?>" class="needs-validation" novalidate>
              <input type="hidden" name="action" value="register">

              <div class="mb-3">
                <label class="form-label">Nome</label>
                <input required name="name" class="form-control" placeholder="Seu nome">
                <div class="invalid-feedback">Informe seu nome.</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input required type="email" name="email" class="form-control" placeholder="seuemail@exemplo.com">
                <div class="invalid-feedback">Informe um email válido.</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Senha</label>
                <input required type="password" name="password" minlength="6" class="form-control" placeholder="Mín. 6 caracteres">
                <div class="invalid-feedback">Senha mínima de 6 caracteres.</div>
              </div>

              <div class="d-grid gap-2">
                <button class="btn btn-primary btn-lg rounded-pill" type="submit">
                  <span class="material-icons align-middle me-1">person_add</span>
                  Criar conta e ir para pagamento
                </button>
              </div>

              <div class="mt-3 small text-secondary">
                Você vai escolher Pix ou Cartão na próxima etapa.
              </div>
            </form>
          <?php else: ?>
            <form method="post" action="<?= e(url('auth')) ?>" class="needs-validation" novalidate>
              <input type="hidden" name="action" value="login">

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input required type="email" name="email" class="form-control" placeholder="aluno@teste.com">
                <div class="invalid-feedback">Informe um email válido.</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Senha</label>
                <input required type="password" name="password" class="form-control" placeholder="123456">
                <div class="invalid-feedback">Informe sua senha.</div>
              </div>

              <div class="d-grid gap-2">
                <button class="btn btn-primary rounded-pill" type="submit">
                  <span class="material-icons align-middle me-1">login</span>
                  Entrar
                </button>
                <a class="btn btn-outline-secondary rounded-pill" href="<?= e(url('landing')) ?>">Voltar</a>
              </div>
            </form>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
(() => {
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', e => {
      if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>

<?php require __DIR__.'/../partials/footer.php'; ?>
