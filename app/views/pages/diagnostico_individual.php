<?php
$active = 'diagnostico';
$title  = 'Diagnóstico do Simulado';
require __DIR__.'/../partials/header.php';
require __DIR__.'/../partials/navbar.php';

$u = current_user();
$simId = (int)($_GET['id'] ?? 0);

$sim = simulado_get((int)$u['id'], $simId);
if (!$sim) {
  flash_set('warning', 'Simulado não encontrado.');
  redirect(url('diagnostico'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  if ($action === 'toggle_task') {
    $disc = trim((string)($_POST['discipline'] ?? ''));
    $subj = trim((string)($_POST['subject'] ?? ''));
    $done = (int)($_POST['done'] ?? 0) === 1;

    if ($disc !== '' && $subj !== '') {
      study_task_set_done((int)$u['id'], $simId, $disc, $subj, $done);
    }
    redirect(url('diagnostico_individual', ['id' => $simId]));
  }
}

$questions = questions_for_simulado($simId);
$total = count($questions);

$consc = 0; $err = 0; $chute = 0;

foreach ($questions as $q) {
  $st = (string)($q['status'] ?? 'consciente');
  if ($st === 'consciente') $consc++;
  elseif ($st === 'erro') $err++;
  elseif ($st === 'chute') $chute++;
}

$pontuacao = $consc + $chute;
$taxa = $total > 0 ? round(($pontuacao / $total) * 100) : 0;

// pega assunto (pode ser assunto/subject/nenhum)
$hasAssunto = db_has_column('questions', 'assunto');
$hasSubject = db_has_column('questions', 'subject');

// agrupa “tarefas” por disciplina + assunto
$byDisc = [];
foreach ($questions as $q) {
  $st = (string)($q['status'] ?? 'consciente');
  if ($st !== 'erro' && $st !== 'chute') continue;

  $disc = trim((string)($q['discipline'] ?? 'Não informado'));
  if ($disc === '') $disc = 'Não informado';

  $subj = '';
  if ($hasAssunto) $subj = trim((string)($q['assunto'] ?? ''));
  elseif ($hasSubject) $subj = trim((string)($q['subject'] ?? ''));

  if ($subj === '') $subj = 'Não informado';

  $key = $disc.'||'.$subj;

  if (!isset($byDisc[$disc])) $byDisc[$disc] = [];
  if (!isset($byDisc[$disc][$key])) {
    $byDisc[$disc][$key] = [
      'discipline' => $disc,
      'subject' => $subj,
      'erros' => 0,
      'chutes' => 0,
      'qs' => [],
    ];
  }

  if ($st === 'erro') $byDisc[$disc][$key]['erros']++;
  if ($st === 'chute') $byDisc[$disc][$key]['chutes']++;

  $byDisc[$disc][$key]['qs'][] = (int)($q['q_number'] ?? 0);
}

// ordena disciplinas por “problemas” desc
uksort($byDisc, function($a, $b) use ($byDisc) {
  $sa = 0; foreach ($byDisc[$a] as $it) $sa += ($it['erros'] + $it['chutes']);
  $sb = 0; foreach ($byDisc[$b] as $it) $sb += ($it['erros'] + $it['chutes']);
  return $sb <=> $sa;
});

// mapa do que já foi marcado como “estudado”
$doneMap = study_tasks_map((int)$u['id'], $simId);

// função simples de prioridade
function prioridade_label(int $count): array {
  if ($count >= 8) return ['Urgente', 'danger'];
  if ($count >= 4) return ['Alta', 'warning'];
  return ['Normal', 'secondary'];
}
?>
<div class="container py-4">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
      <div class="text-secondary small">Diagnóstico individual</div>
      <h4 class="fw-bold mb-0"><?= e($sim['name']) ?></h4>
      <div class="text-secondary small">Grupo: <?= e($sim['group_name']) ?> · Data: <?= e($sim['applied_date']) ?></div>
    </div>

    <div class="d-flex gap-2">
      <a class="btn btn-light rounded-pill" href="<?= e(url('simulados')) ?>">
        <span class="material-icons align-middle fs-6 me-1">arrow_back</span>
        Voltar
      </a>

      <a class="btn btn-outline-primary rounded-pill" href="<?= e(url('diagnostico')) ?>">
        <span class="material-icons align-middle fs-6 me-1">insights</span>
        Ir para Diagnóstico Geral
      </a>
    </div>
  </div>

  <!-- KPIs -->
  <div class="card border-0 shadow-sm rounded-5 mb-3">
    <div class="card-body p-4">
      <div class="fw-semibold mb-1">Desempenho Geral do Simulado</div>
      <div class="text-secondary small mb-3">Resumo dos resultados obtidos</div>

      <div class="row g-2">
        <div class="col-6 col-lg">
          <div class="bg-light rounded-4 p-3 text-center">
            <div class="fw-bold text-success fs-4"><?= e((string)$consc) ?></div>
            <div class="small text-secondary">Acertos Conscientes</div>
          </div>
        </div>
        <div class="col-6 col-lg">
          <div class="bg-light rounded-4 p-3 text-center">
            <div class="fw-bold text-warning fs-4"><?= e((string)$chute) ?></div>
            <div class="small text-secondary">Acertos por Chute</div>
          </div>
        </div>
        <div class="col-6 col-lg">
          <div class="bg-light rounded-4 p-3 text-center">
            <div class="fw-bold text-danger fs-4"><?= e((string)$err) ?></div>
            <div class="small text-secondary">Erros</div>
          </div>
        </div>
        <div class="col-6 col-lg">
          <div class="bg-light rounded-4 p-3 text-center">
            <div class="fw-bold fs-4"><?= e((string)$pontuacao) ?></div>
            <div class="small text-secondary">Pontuação Total</div>
          </div>
        </div>
        <div class="col-12 col-lg">
          <div class="bg-light rounded-4 p-3 text-center">
            <div class="fw-bold text-success fs-4"><?= e((string)$taxa) ?>%</div>
            <div class="small text-secondary">Taxa de Acerto</div>
          </div>
        </div>
      </div>

      <hr class="my-3">

      <!-- nav “Terápias” -->
      <ul class="nav nav-pills bg-light rounded-4 p-2 gap-2" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active rounded-pill" id="tab-terapias" data-bs-toggle="tab" data-bs-target="#pane-terapias" type="button" role="tab">
            <span class="material-icons align-middle fs-6 me-1">school</span>
            Questões para estudar (Terápias)
          </button>
        </li>
      </ul>

      <div class="tab-content mt-3">
        <div class="tab-pane fade show active" id="pane-terapias" role="tabpanel" aria-labelledby="tab-terapias">

          <div class="fw-semibold mb-2">
            <span class="material-icons align-middle fs-6 me-1">description</span>
            Análise Detalhada por Disciplina
          </div>

          <?php if (empty($byDisc)): ?>
            <div class="alert alert-success rounded-4 mb-0">
              Nenhuma terapia pendente 🎉 (sem erros/chutes marcados nesse simulado).
            </div>
          <?php else: ?>

            <div class="accordion" id="diagAccordion">
              <?php $i=0; foreach ($byDisc as $disc => $items): $i++; ?>
                <?php
                  // totais por disciplina
                  $discErros = 0; $discChutes = 0; $assuntosAfetados = 0;
                  foreach ($items as $it) {
                    $discErros += $it['erros'];
                    $discChutes += $it['chutes'];
                    $assuntosAfetados++;
                  }
                  $discTotal = $discErros + $discChutes;
                  $discPct = $total > 0 ? round((($total - $discErros) / $total) * 100) : 0;
                ?>

                <div class="accordion-item border-0 shadow-sm rounded-4 overflow-hidden mb-2">
                  <h2 class="accordion-header" id="h<?= $i ?>">
                    <button class="accordion-button <?= $i===1?'':'collapsed' ?> fw-semibold" type="button"
                      data-bs-toggle="collapse" data-bs-target="#c<?= $i ?>" aria-expanded="<?= $i===1?'true':'false' ?>">
                      <div class="d-flex w-100 justify-content-between align-items-center gap-2">
                        <div>
                          <?= e($disc) ?>
                          <div class="small text-secondary">
                            <?= e((string)$discTotal) ?> ocorrências · <?= e((string)$assuntosAfetados) ?> assuntos afetados
                          </div>
                        </div>
                        <span class="badge bg-danger-subtle text-danger border rounded-pill">
                          <?= e((string)$discErros) ?> erros
                        </span>
                      </div>
                    </button>
                  </h2>

                  <div id="c<?= $i ?>" class="accordion-collapse collapse <?= $i===1?'show':'' ?>" data-bs-parent="#diagAccordion">
                    <div class="accordion-body">

                      <div class="row g-2 mb-3">
                        <div class="col-12 col-md-4">
                          <div class="bg-light rounded-4 p-3 text-center">
                            <div class="fw-bold text-danger"><?= e((string)$discErros) ?></div>
                            <div class="small text-secondary">Total de Erros</div>
                          </div>
                        </div>
                        <div class="col-12 col-md-4">
                          <div class="bg-light rounded-4 p-3 text-center">
                            <div class="fw-bold text-primary"><?= e((string)$assuntosAfetados) ?></div>
                            <div class="small text-secondary">Assuntos Afetados</div>
                          </div>
                        </div>
                        <div class="col-12 col-md-4">
                          <div class="bg-light rounded-4 p-3 text-center">
                            <div class="fw-bold text-success"><?= e((string)$discPct) ?>%</div>
                            <div class="small text-secondary">Taxa (referência geral)</div>
                          </div>
                        </div>
                      </div>

                      <div class="fw-semibold mb-2">
                        <span class="material-icons align-middle fs-6 me-1">task_alt</span>
                        Terapias Recomendadas (ordenadas por prioridade)
                      </div>

                      <?php
                        // ordena assuntos por erros+chutes desc
                        usort($items, function($a, $b){
                          return (($b['erros']+$b['chutes']) <=> ($a['erros']+$a['chutes']));
                        });
                      ?>

                      <div class="vstack gap-2">
                        <?php foreach ($items as $it): ?>
                          <?php
                            $count = $it['erros'] + $it['chutes'];
                            [$plabel, $pstyle] = prioridade_label($count);
                            $k = $it['discipline'].'||'.$it['subject'];
                            $done = !empty($doneMap[$k]);

                            $qnums = array_values(array_filter(array_unique($it['qs'])));
                            sort($qnums);
                            $qText = implode(', ', $qnums);
                          ?>

                          <div class="border rounded-4 p-3 <?= $done ? 'bg-success-subtle' : 'bg-light' ?>">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                              <div>
                                <div class="fw-semibold"><?= e($it['subject']) ?></div>
                                <div class="small text-secondary">Ocorrências: <?= e((string)$count) ?> · Questões: <?= e($qText) ?></div>
                              </div>
                              <span class="badge bg-<?= e($pstyle) ?> rounded-pill">
                                Prioridade <?= e($plabel) ?>
                              </span>
                            </div>

                            <div class="mt-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
                              <div class="small text-secondary">
                                Sugestão: revise teoria + faça 10–20 questões do assunto.
                              </div>

                              <form method="post" class="m-0">
                                <input type="hidden" name="action" value="toggle_task">
                                <input type="hidden" name="discipline" value="<?= e($it['discipline']) ?>">
                                <input type="hidden" name="subject" value="<?= e($it['subject']) ?>">
                                <input type="hidden" name="done" value="<?= $done ? '0' : '1' ?>">

                                <button type="submit" class="btn btn-sm rounded-pill <?= $done ? 'btn-outline-success' : 'btn-success' ?>">
                                  <span class="material-icons align-middle fs-6 me-1"><?= $done ? 'check_circle' : 'check' ?></span>
                                  <?= $done ? 'Desmarcar (estudei)' : 'Marcar como estudado' ?>
                                </button>
                              </form>
                            </div>
                          </div>

                        <?php endforeach; ?>
                      </div>

                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

          <?php endif; ?>

        </div>
      </div>

    </div>
  </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
