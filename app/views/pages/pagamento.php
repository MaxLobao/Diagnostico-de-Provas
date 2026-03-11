<?php
$title = 'Pagamento';
require __DIR__.'/../partials/header.php';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$pdo = db();

// precisa ter um usuário pendente em sessão
$userId = (int)($_SESSION['pending_payment_user_id'] ?? 0);
if (!$userId) {
  flash_set('warning', 'Nenhum cadastro pendente de pagamento.');
  redirect(url('auth', ['tab'=>'register']));
}

$st = $pdo->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
$st->execute([$userId]);
$user = $st->fetch(PDO::FETCH_ASSOC);

if (!$user) {
  flash_set('warning', 'Usuário não encontrado.');
  redirect(url('auth', ['tab'=>'register']));
}

// Se já pagou, segue
if (($user['payment_status'] ?? 'pending') === 'paid') {
  $_SESSION['user_id'] = (int)$user['id'];
  unset($_SESSION['pending_payment_user_id']);
  redirect(url('dashboard'));
}

// POST: simular pagamento
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  if ($action === 'pagar_pix') {
    $now = date('c');
    $st = $pdo->prepare("UPDATE users SET payment_status='paid', payment_method='pix', paid_at=? WHERE id=?");
    $st->execute([$now, $userId]);

    $_SESSION['user_id'] = $userId;
    unset($_SESSION['pending_payment_user_id']);

    flash_set('success', 'Pagamento confirmado (modo protótipo).');
    redirect(url('dashboard'));
  }

  if ($action === 'pagar_cartao') {
    $now = date('c');
    $st = $pdo->prepare("UPDATE users SET payment_status='paid', payment_method='card', paid_at=? WHERE id=?");
    $st->execute([$now, $userId]);

    $_SESSION['user_id'] = $userId;
    unset($_SESSION['pending_payment_user_id']);

    flash_set('success', 'Pagamento confirmado (modo protótipo).');
    redirect(url('dashboard'));
  }
}
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-7">
      <div class="card border-0 shadow-sm rounded-5 overflow-hidden">
        <div class="card-header bg-white p-4">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <img src="/assets/img/logo.png" width="70" height="50" class="rounded-2" alt="logo">
              <div>
                <div class="fw-semibold">Finalizar cadastro</div>
                <div class="small text-secondary">Escolha Pix ou Cartão para ativar sua conta</div>
              </div>
            </div>
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
              Plano Pro (protótipo)
            </span>
          </div>
        </div>

        <div class="card-body p-4 p-md-5">
          <div class="mb-4">
            <div class="small text-secondary">Conta</div>
            <div class="fw-semibold"><?= e($user['name'] ?? '') ?></div>
            <div class="text-secondary small"><?= e($user['email'] ?? '') ?></div>
          </div>

          <ul class="nav nav-pills nav-fill mb-4" id="payTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="pix-tab" data-bs-toggle="pill" data-bs-target="#pix" type="button" role="tab">
                <span class="material-icons align-middle me-1" style="font-size:18px;">qr_code_2</span>
                Pix
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="card-tab" data-bs-toggle="pill" data-bs-target="#card" type="button" role="tab">
                <span class="material-icons align-middle me-1" style="font-size:18px;">credit_card</span>
                Cartão
              </button>
            </li>
          </ul>

          <div class="tab-content">
            <!-- PIX -->
            <div class="tab-pane fade show active" id="pix" role="tabpanel">
              <div class="p-4 rounded-4 border bg-light">
                <div class="fw-semibold mb-2">Pague via Pix</div>
                <div class="text-secondary small mb-3">
                  (Protótipo) Aqui você exibirá QR Code + “copia e cola” gerados pelo Asaas depois.
                </div>

                <div class="bg-white border rounded-4 p-3 mb-3">
                  <div class="small text-secondary mb-1">Pix Copia e Cola (exemplo)</div>
                  <div class="font-monospace small" style="word-break: break-all;">
                    00020126580014BR.GOV.BCB.PIX0136SEU-PIX-COPIA-COLA-ASAAS-OU-STRIPE5204000053039865802BR5920DIAGNOSTICO DE PROVAS6009ARACAJU62070503***6304ABCD
                  </div>
                </div>

                <form method="post" class="d-grid gap-2">
                  <input type="hidden" name="action" value="pagar_pix">
                  <button class="btn btn-primary btn-lg rounded-pill" type="submit">
                    <span class="material-icons align-middle me-1">check_circle</span>
                    Já paguei no Pix (confirmar)
                  </button>
                  <a class="btn btn-outline-secondary rounded-pill" href="<?= e(url('auth',['tab'=>'login'])) ?>">
                    Voltar
                  </a>
                </form>
              </div>
            </div>

            <!-- CARTÃO -->
            <div class="tab-pane fade" id="card" role="tabpanel">
              <div class="p-4 rounded-4 border bg-light">
                <div class="fw-semibold mb-2">Pague com Cartão</div>
                <div class="text-secondary small mb-3">
                  Importante: não é recomendado você capturar cartão “na mão” em PHP.
                  O certo é redirecionar para checkout (Asaas/Stripe) e receber confirmação por webhook.
                  (Aqui está no modo protótipo/simulado.)
                </div>

                <form method="post" class="d-grid gap-2">
                  <input type="hidden" name="action" value="pagar_cartao">
                  <button class="btn btn-primary btn-lg rounded-pill" type="submit">
                    <span class="material-icons align-middle me-1">lock</span>
                    Confirmar pagamento no cartão (simulado)
                  </button>
                  <a class="btn btn-outline-secondary rounded-pill" href="<?= e(url('auth',['tab'=>'login'])) ?>">
                    Voltar
                  </a>
                </form>
              </div>
            </div>
          </div>

          <hr class="my-4">

          <div class="small text-secondary">
            Próximo passo “real”: integrar Asaas e trocar estes botões por:
            <b>Gerar cobrança Pix</b> e <b>Criar checkout/cartão</b>.
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
