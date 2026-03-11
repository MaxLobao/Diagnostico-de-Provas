<?php
$active = '';
$title  = 'Caderno do simulado';
require __DIR__.'/../partials/header.php';
require __DIR__.'/../partials/navbar.php';

$u = current_user();
$simId = (int)($_GET['id'] ?? 0);

$sim = simulado_get((int)$u['id'], $simId);
if (!$sim) {
  flash_set('warning', 'Simulado não encontrado.');
  redirect(url('simulados'));
}

$ALL_DISCIPLINES = [
  'Português','Matemática','Física','Química','Biologia','História','Geografia','Inglês',
  'Literatura','Filosofia','Sociologia','Artes','Educação Física','Tecnologias da Informação'
];

$allowedDisciplines = $ALL_DISCIPLINES;
$config = [];
try {
  $config = json_decode((string)($sim['config_json'] ?? ''), true) ?: [];
} catch (\Throwable $e) { $config = []; }

if (!empty($config['disciplines']) && is_array($config['disciplines'])) {
  $tmp = array_values(array_filter(array_map('trim', $config['disciplines'])));
  if (count($tmp)) $allowedDisciplines = $tmp;
} elseif (!empty($config['custom']['disciplines']) && is_array($config['custom']['disciplines'])) {
  $tmp = array_values(array_filter(array_map('trim', $config['custom']['disciplines'])));
  if (count($tmp)) $allowedDisciplines = $tmp;
}

$MOTIVOS_ERRO = [
  'Não sabia', 'Esqueci a resposta', 'Confundi com conteúdo parecido', 'Interpretei errado',
  'Errei cálculo', 'Faltou atenção', 'Gestão de tempo ruim', 'Outro'
];

$MOTIVOS_CHUTE = [
  'Chute total', 'Eliminação parcial', 'Intuição', 'Padrão de prova', 'Outro'
];

$SUBJECTS_BY_DISC = [
  'Português' => ['Interpretação de texto', 'Gramática', 'Ortografia', 'Pontuação', 'Concordância', 'Regência', 'Geral'],
  'Matemática' => ['Aritmética', 'Álgebra', 'Funções', 'Geometria', 'Probabilidade', 'Estatística', 'Geral'],
  'Física' => ['Mecânica', 'Termologia', 'Ondulatória', 'Óptica', 'Eletricidade', 'Geral'],
  'Química' => ['Química Geral', 'Orgânica', 'Inorgânica', 'Físico-Química', 'Estequiometria', 'Geral'],
  'Biologia' => ['Citologia', 'Genética', 'Ecologia', 'Fisiologia', 'Evolução', 'Geral'],
  'História' => ['Brasil Colônia', 'Império', 'República', 'História Geral', 'Geral'],
  'Geografia' => ['Geopolítica', 'Clima', 'Relevo', 'Urbanização', 'Economia', 'Geral'],
  'Inglês' => ['Interpretação', 'Vocabulário', 'Gramática', 'Geral'],
  'Filosofia' => ['Ética', 'Política', 'Conhecimento', 'Geral'],
  'Sociologia' => ['Cultura', 'Política', 'Estratificação', 'Geral'],
  'Literatura' => ['Escolas literárias', 'Gêneros', 'Obras', 'Geral'],
  'Artes' => ['Arte Moderna', 'Movimentos', 'Linguagens', 'Geral'],
  'Educação Física' => ['Saúde', 'Corpo', 'Esporte', 'Geral'],
  'Tecnologias da Informação' => ['Redes', 'Segurança', 'Lógica', 'Geral'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  if ($action === 'save_caderno') {
    $raw = (string)($_POST['answers_json'] ?? '');
    $answers = json_decode($raw, true);

    if (!is_array($answers)) {
      flash_set('warning', 'Dados inválidos do caderno.');
      redirect(url('caderno', ['id' => $simId]));
    }

    foreach ($answers as $row) {
      $status = $row['status'] ?? 'consciente';
      if (!in_array($status, ['consciente','erro','chute'], true)) {
        flash_set('warning', 'Status inválido em alguma questão.');
        redirect(url('caderno', ['id' => $simId]));
      }
      if ($status !== 'consciente') {
        // disciplina pode vir fixa (já preenchida no estado)
        if (empty($row['discipline']) || empty($row['subject']) || empty($row['reason'])) {
          flash_set('warning', 'Preencha Disciplina, Assunto e Motivo para questões marcadas como erro/chute.');
          redirect(url('caderno', ['id' => $simId]));
        }
      }
    }

    $okAll = true;
    $msg = 'Caderno salvo!';

    foreach ($answers as $row) {
      $qId = (int)($row['q_id'] ?? 0);

      $payload = [
        'status'     => $row['status'] ?? 'consciente',
        'discipline' => $row['discipline'] ?? null,
        'assunto'    => $row['subject'] ?? null,
        'reason'     => $row['reason'] ?? null,
        'note'       => $row['note'] ?? null,
      ];

      $r = question_update((int)$u['id'], $simId, $qId, $payload);
      if (empty($r['ok'])) {
        $okAll = false;
        $msg = $r['msg'] ?? 'Falha ao salvar uma ou mais questões.';
        break;
      }
    }

    flash_set($okAll ? 'success' : 'warning', $msg);
    redirect(url('diagnostico_individual', ['id' => $simId]));

  }
}

$questions = questions_for_simulado($simId);

$areas = [];
foreach ($questions as $q) {
  $areas[$q['area_label']][] = $q;
}

$total = count($questions);
$consc = 0; $err = 0; $chute = 0;
foreach ($questions as $q) {
  $st = $q['status'] ?? 'consciente';
  if ($st === 'consciente') $consc++;
  if ($st === 'erro') $err++;
  if ($st === 'chute') $chute++;
}

$initialAnswers = [];
foreach ($questions as $q) {
  $initialAnswers[] = [
    'q_id'       => (int)$q['id'],
    'q_number'   => (int)$q['q_number'],
    'area_label' => (string)$q['area_label'],
    'status'     => (string)($q['status'] ?? 'consciente'),
    'discipline' => (string)($q['discipline'] ?? ''),
    'subject'    => (string)($q['assunto'] ?? $q['subject'] ?? ''),
    'reason'     => (string)($q['reason'] ?? ''),
    'note'       => (string)($q['note'] ?? ''),
  ];
}
?>
<div class="container py-4">
  <div class="row g-3">
    <div class="col-12">
      <div class="card border-0 shadow-sm rounded-5">
        <div class="card-body p-4">

          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
              <div class="text-secondary small">Caderno do simulado</div>
              <h4 class="fw-bold mb-0"><?= e($sim['name']) ?></h4>
              <div class="text-secondary small">Grupo: <?= e($sim['group_name']) ?> · Data: <?= e($sim['applied_date']) ?></div>
            </div>

            <div class="d-flex gap-2">
              <a class="btn btn-light rounded-pill" href="<?= e(url('simulados')) ?>">
                <span class="material-icons align-middle fs-6 me-1">arrow_back</span>
                Voltar
              </a>

              <form method="post" id="saveCadernoForm" class="m-0">
                <input type="hidden" name="action" value="save_caderno">
                <input type="hidden" name="answers_json" id="answers_json" value="">
                <button type="submit" class="btn btn-primary rounded-pill" id="btnSaveCaderno">
                  <span class="material-icons align-middle fs-6 me-1">save</span>
                  Salvar e ver diagnóstico
                </button>
              </form>
            </div>
          </div>

          <div class="row g-3 mt-2">
            <div class="col-12 col-lg-8">
              <div class="accordion" id="areasAccordion">
                <?php $areaIndex = 0; ?>
                <?php foreach ($areas as $label => $qs): $areaIndex++; ?>
                  <div class="accordion-item rounded-4 overflow-hidden mb-2 border-0 shadow-sm">
                    <h2 class="accordion-header" id="heading<?= $areaIndex ?>">
                      <button class="accordion-button <?= $areaIndex===1?'':'collapsed' ?> fw-semibold"
                              type="button"
                              data-bs-toggle="collapse"
                              data-bs-target="#collapse<?= $areaIndex ?>"
                              aria-expanded="<?= $areaIndex===1?'true':'false' ?>"
                              aria-controls="collapse<?= $areaIndex ?>">
                        <?= e($label) ?> · <?= e((string)count($qs)) ?> questões
                      </button>
                    </h2>

                    <div id="collapse<?= $areaIndex ?>"
                         class="accordion-collapse collapse <?= $areaIndex===1?'show':'' ?>"
                         aria-labelledby="heading<?= $areaIndex ?>"
                         data-bs-parent="#areasAccordion">
                      <div class="accordion-body">

                        <div class="row g-2">
                          <?php foreach ($qs as $q): ?>
                            <?php
                              $qid = (int)$q['id'];
                              $qnum = (int)$q['q_number'];
                              $status = (string)($q['status'] ?? 'consciente');
                              $collapseId = "qCollapse{$qid}";
                              $fixedDisc = trim((string)($q['discipline'] ?? ''));
                              $hasFixedDisc = ($fixedDisc !== '');
                            ?>
                            <div class="col-12 col-md-6">
                              <div class="q-card rounded-4 border p-3 bg-white
                                <?= $status==='erro'?'q-err':($status==='chute'?'q-chute':'q-ok') ?>"
                                data-qid="<?= $qid ?>"
                                data-fixed-disc="<?= e($fixedDisc) ?>"
                              >
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                  <div class="fw-semibold">Questão <?= $qnum ?></div>
                                  <span class="badge q-badge rounded-pill border bg-light text-dark">Acertou</span>
                                </div>

                                <?php if ($hasFixedDisc): ?>
                                  <div class="small text-secondary mt-1">
                                    Disciplina: <b><?= e($fixedDisc) ?></b>
                                  </div>
                                <?php endif; ?>

                                <div class="d-flex gap-2 mt-2">
                                  <button type="button"
                                          class="btn btn-sm rounded-pill flex-fill q-btn q-btn-erro btn-outline-danger"
                                          data-action="erro"
                                          data-target="#<?= $collapseId ?>">
                                    Erro
                                  </button>

                                  <button type="button"
                                          class="btn btn-sm rounded-pill flex-fill q-btn q-btn-chute btn-outline-primary"
                                          data-action="chute"
                                          data-target="#<?= $collapseId ?>">
                                    Acerto por chute
                                  </button>
                                </div>

                                <div id="<?= $collapseId ?>" class="collapse mt-2 q-collapse">
                                  <div class="bg-light rounded-4 p-3">
                                    <div class="row g-2">

                                      <?php if (!$hasFixedDisc): ?>
                                        <div class="col-12">
                                          <label class="form-label small mb-1">
                                            Disciplina <span class="text-danger">*</span>
                                          </label>
                                          <select class="form-select q-discipline" required>
                                            <option value="">Selecione...</option>
                                            <?php foreach ($allowedDisciplines as $d): ?>
                                              <option value="<?= e($d) ?>"><?= e($d) ?></option>
                                            <?php endforeach; ?>
                                          </select>
                                        </div>
                                      <?php else: ?>
                                        <input type="hidden" class="q-discipline-fixed" value="<?= e($fixedDisc) ?>">
                                      <?php endif; ?>

                                      <div class="col-12">
                                        <label class="form-label small mb-1">
                                          Assunto <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select q-subject" required>
                                          <option value="">Selecione a disciplina primeiro...</option>
                                        </select>
                                      </div>

                                      <div class="col-12">
                                        <label class="form-label small mb-1">
                                          Motivo <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select q-reason" required>
                                          <option value="">Selecione...</option>
                                        </select>
                                      </div>

                                      <div class="col-12">
                                        <label class="form-label small mb-1">Observação (opcional)</label>
                                        <textarea class="form-control q-note" rows="2" placeholder="Se quiser, detalhe aqui..."></textarea>
                                      </div>

                                    </div>

                                    <div class="small text-secondary mt-2">
                                      Se marcou errado/chute, clique novamente no mesmo botão para voltar para <b>Acertou</b>.
                                    </div>
                                  </div>
                                </div>

                              </div>
                            </div>
                          <?php endforeach; ?>
                        </div>

                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="col-12 col-lg-4">
              <div class="sticky-top" style="top:84px;">
                <div class="card border-0 bg-light rounded-4">
                  <div class="card-body">
                    <h6 class="fw-semibold mb-2">Progresso da análise</h6>

                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <div class="small text-secondary">Acertos conscientes</div>
                      <span class="badge bg-success rounded-pill" id="scoreBadge">
                        <?= e((string)$consc) ?>/<?= e((string)$total) ?>
                      </span>
                    </div>

                    <div class="progress rounded-pill mb-3" style="height:10px;">
                      <div class="progress-bar" role="progressbar" id="scoreBar"
                        style="width: <?= $total>0?($consc/$total*100):0 ?>%;"
                        aria-valuenow="<?= e((string)$consc) ?>"
                        aria-valuemin="0" aria-valuemax="<?= e((string)$total) ?>">
                      </div>
                    </div>

                    <div class="row g-2">
                      <div class="col-6">
                        <div class="mini-kpi bg-white rounded-4 p-3">
                          <div class="text-secondary small">Erros</div>
                          <div class="fw-bold" id="kpiErr"><?= e((string)$err) ?></div>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="mini-kpi bg-white rounded-4 p-3">
                          <div class="text-secondary small">Chutes</div>
                          <div class="fw-bold" id="kpiChute"><?= e((string)$chute) ?></div>
                        </div>
                      </div>
                    </div>

                    <hr class="my-3">

                    <div class="small text-secondary">
                      Marque <b>Erro</b> ou <b>Acerto por chute</b> apenas quando precisar analisar.
                      Isso reduz os acertos conscientes e alimenta o diagnóstico.
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <script>
            window.__CADERNO__ = <?= json_encode([
              'total' => $total,
              'allowedDisciplines' => $allowedDisciplines,
              'subjectsByDisc' => $SUBJECTS_BY_DISC,
              'motivosErro' => $MOTIVOS_ERRO,
              'motivosChute' => $MOTIVOS_CHUTE,
              'answers' => $initialAnswers,
            ], JSON_UNESCAPED_UNICODE) ?>;
          </script>

        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>

<script>
(() => {
  const C = window.__CADERNO__;
  if (!C) return;

  const answers = new Map();
  (C.answers || []).forEach(a => answers.set(String(a.q_id), { ...a }));

  const scoreBadge = document.getElementById('scoreBadge');
  const scoreBar   = document.getElementById('scoreBar');
  const kpiErr     = document.getElementById('kpiErr');
  const kpiChute   = document.getElementById('kpiChute');

  const form        = document.getElementById('saveCadernoForm');
  const answersInput= document.getElementById('answers_json');

  function computeScore() {
    let err = 0, chute = 0, consc = 0;
    answers.forEach(a => {
      if (a.status === 'erro') err++;
      else if (a.status === 'chute') chute++;
      else consc++;
    });
    return { total: Number(C.total || 0), consc, err, chute };
  }

  function renderScore() {
    const s = computeScore();
    if (scoreBadge) scoreBadge.textContent = `${s.consc}/${s.total}`;
    if (kpiErr) kpiErr.textContent = String(s.err);
    if (kpiChute) kpiChute.textContent = String(s.chute);
    if (scoreBar) {
      const pct = s.total > 0 ? (s.consc / s.total) * 100 : 0;
      scoreBar.style.width = `${pct}%`;
      scoreBar.setAttribute('aria-valuenow', String(s.consc));
      scoreBar.setAttribute('aria-valuemax', String(s.total));
    }
  }

  function setCardVisual(cardEl, status) {
    cardEl.classList.remove('q-ok','q-err','q-chute');
    const badge   = cardEl.querySelector('.q-badge');
    const btnErro = cardEl.querySelector('.q-btn-erro');
    const btnChute= cardEl.querySelector('.q-btn-chute');

    btnErro?.classList.remove('btn-danger');
    btnErro?.classList.add('btn-outline-danger');

    btnChute?.classList.remove('btn-primary');
    btnChute?.classList.add('btn-outline-primary');

    if (status === 'erro') {
      cardEl.classList.add('q-err');
      if (badge) badge.textContent = 'Erro';
      btnErro?.classList.add('btn-danger');
      btnErro?.classList.remove('btn-outline-danger');
    } else if (status === 'chute') {
      cardEl.classList.add('q-chute');
      if (badge) badge.textContent = 'Chute';
      btnChute?.classList.add('btn-primary');
      btnChute?.classList.remove('btn-outline-primary');
    } else {
      cardEl.classList.add('q-ok');
      if (badge) badge.textContent = 'Acertou';
    }
  }

  function openCollapse(cardEl, open) {
    const collapseEl = cardEl.querySelector('.q-collapse');
    if (!collapseEl) return;
    const inst = bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle:false });
    if (open) inst.show(); else inst.hide();
  }

  // ✅ NOVO: preencher disciplinas por área
  function fillDisciplinesForArea(selectEl, areaLabel) {
    const map = C.disciplinesByArea || {};
    const list = (map && Array.isArray(map[areaLabel]) && map[areaLabel].length)
      ? map[areaLabel]
      : (C.allowedDisciplines || []);

    selectEl.innerHTML = '';
    const opt0 = document.createElement('option');
    opt0.value = '';
    opt0.textContent = 'Selecione...';
    selectEl.appendChild(opt0);

    list.forEach(d => {
      const o = document.createElement('option');
      o.value = d;
      o.textContent = d;
      selectEl.appendChild(o);
    });
  }

  function fillSubjects(selectEl, discipline) {
    const map = C.subjectsByDisc || {};
    const list = map[discipline] || ['Geral'];

    selectEl.innerHTML = '';
    const opt0 = document.createElement('option');
    opt0.value = '';
    opt0.textContent = 'Selecione...';
    selectEl.appendChild(opt0);

    list.forEach(s => {
      const o = document.createElement('option');
      o.value = s;
      o.textContent = s;
      selectEl.appendChild(o);
    });
  }

  function fillMotivos(selectEl, status) {
    const list = status === 'chute'
      ? (C.motivosChute || [])
      : (C.motivosErro || []);

    selectEl.innerHTML = '';
    const opt0 = document.createElement('option');
    opt0.value = '';
    opt0.textContent = 'Selecione...';
    selectEl.appendChild(opt0);

    list.forEach(m => {
      const o = document.createElement('option');
      o.value = m;
      o.textContent = m;
      selectEl.appendChild(o);
    });
  }

  function resetSubjectSelect(selectEl) {
    selectEl.innerHTML = '<option value="">Selecione a disciplina primeiro...</option>';
  }

  function resetReasonSelect(selectEl) {
    selectEl.innerHTML = '<option value="">Selecione...</option>';
  }

  function getFixedDiscipline(cardEl) {
    const d = (cardEl.getAttribute('data-fixed-disc') || '').trim();
    return d || '';
  }

  // init
  document.querySelectorAll('.q-card[data-qid]').forEach(cardEl => {
    const qid = String(cardEl.getAttribute('data-qid') || '');
    const fixedDisc = getFixedDiscipline(cardEl);

    const a = answers.get(qid) || { q_id:Number(qid), status:'consciente', discipline:'', subject:'', reason:'', note:'', area_label:'' };
    if (fixedDisc) a.discipline = fixedDisc;
    answers.set(qid, { ...a });

    setCardVisual(cardEl, a.status);

    const selDisc  = cardEl.querySelector('.q-discipline');
    const selSubj  = cardEl.querySelector('.q-subject');
    const selReason= cardEl.querySelector('.q-reason');
    const note     = cardEl.querySelector('.q-note');

    // ✅ disciplina por área
    if (selDisc) {
      const areaLabel = a.area_label || '';
      fillDisciplinesForArea(selDisc, areaLabel);

      // se disciplina salva não existir mais no filtro da área, zera
      const valid = Array.from(selDisc.options).some(o => o.value === (a.discipline || ''));
      if (!valid) a.discipline = '';

      selDisc.value = a.discipline || '';
    }

    // assuntos
    if (selSubj) {
      const disc = fixedDisc || (selDisc ? selDisc.value : '');
      if (disc) {
        fillSubjects(selSubj, disc);
        selSubj.value = a.subject || '';
      } else {
        resetSubjectSelect(selSubj);
      }
    }

    // motivo
    if (selReason) {
      if (a.status === 'erro' || a.status === 'chute') {
        fillMotivos(selReason, a.status);
        selReason.value = a.reason || '';
      } else {
        resetReasonSelect(selReason);
      }
    }

    if (note) note.value = a.note || '';

    openCollapse(cardEl, (a.status === 'erro' || a.status === 'chute'));
  });

  renderScore();

  // click erro/chute toggle
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.q-btn');
    if (!btn) return;

    const cardEl = btn.closest('.q-card[data-qid]');
    if (!cardEl) return;

    const qid = String(cardEl.getAttribute('data-qid') || '');
    const action = String(btn.getAttribute('data-action') || '');
    if (action !== 'erro' && action !== 'chute') return;

    const fixedDisc = getFixedDiscipline(cardEl);
    const cur = answers.get(qid) || { q_id:Number(qid), status:'consciente', discipline:'', subject:'', reason:'', note:'', area_label:'' };

    if (fixedDisc) cur.discipline = fixedDisc;

    const nextStatus = (cur.status === action) ? 'consciente' : action;
    cur.status = nextStatus;

    const selDisc = cardEl.querySelector('.q-discipline');
    const selSubj = cardEl.querySelector('.q-subject');
    const selReason = cardEl.querySelector('.q-reason');
    const note = cardEl.querySelector('.q-note');

    if (nextStatus === 'consciente') {
      cur.subject = '';
      cur.reason = '';
      cur.note = '';

      if (selDisc) {
        // mantém filtro por área
        fillDisciplinesForArea(selDisc, cur.area_label || '');
        selDisc.value = fixedDisc ? fixedDisc : '';
        cur.discipline = fixedDisc ? fixedDisc : '';
      }

      if (selSubj) {
        const disc = fixedDisc || (selDisc ? selDisc.value : '');
        if (disc) fillSubjects(selSubj, disc);
        else resetSubjectSelect(selSubj);
        selSubj.value = '';
      }

      if (selReason) resetReasonSelect(selReason);
      if (note) note.value = '';

      openCollapse(cardEl, false);
    } else {
      openCollapse(cardEl, true);

      // garante disciplina no estado
      if (selDisc) {
        fillDisciplinesForArea(selDisc, cur.area_label || '');

        // se fixa, força
        if (fixedDisc) {
          cur.discipline = fixedDisc;
          selDisc.value = fixedDisc;
          selDisc.disabled = true;
        } else {
          selDisc.disabled = false;
          // se disciplina salva não é válida para a área, zera
          const valid = Array.from(selDisc.options).some(o => o.value === (cur.discipline || ''));
          if (!valid) cur.discipline = '';
          selDisc.value = cur.discipline || '';
        }
      }

      // popula assuntos
      if (selSubj) {
        const d = fixedDisc || cur.discipline || (selDisc ? selDisc.value : '');
        if (d) {
          fillSubjects(selSubj, d);
          selSubj.value = cur.subject || '';
        } else {
          resetSubjectSelect(selSubj);
        }
      }

      // motivo
      cur.reason = '';
      if (selReason) {
        fillMotivos(selReason, cur.status);
        selReason.value = '';
      }
    }

    answers.set(qid, cur);
    setCardVisual(cardEl, nextStatus);
    renderScore();
  });

  // change disciplina
  document.addEventListener('change', (e) => {
    const selDisc = e.target.closest('.q-discipline');
    if (!selDisc) return;

    const cardEl = selDisc.closest('.q-card[data-qid]');
    if (!cardEl) return;

    const qid = String(cardEl.getAttribute('data-qid') || '');
    const cur = answers.get(qid);
    if (!cur) return;

    const fixedDisc = getFixedDiscipline(cardEl);
    if (fixedDisc) {
      selDisc.value = fixedDisc;
      cur.discipline = fixedDisc;
      answers.set(qid, cur);
      return;
    }

    cur.discipline = selDisc.value || '';
    cur.subject = '';
    answers.set(qid, cur);

    const selSubj = cardEl.querySelector('.q-subject');
    if (selSubj) {
      if (cur.discipline) fillSubjects(selSubj, cur.discipline);
      else resetSubjectSelect(selSubj);
      selSubj.value = '';
    }
  });

  // change assunto/motivo
  document.addEventListener('change', (e) => {
    const cardEl = e.target.closest('.q-card[data-qid]');
    if (!cardEl) return;

    const qid = String(cardEl.getAttribute('data-qid') || '');
    const cur = answers.get(qid);
    if (!cur) return;

    if (e.target.classList.contains('q-subject')) cur.subject = e.target.value || '';
    if (e.target.classList.contains('q-reason'))  cur.reason  = e.target.value || '';

    const fixedDisc = getFixedDiscipline(cardEl);
    if (fixedDisc) cur.discipline = fixedDisc;

    answers.set(qid, cur);
  });

  // input note
  document.addEventListener('input', (e) => {
    const note = e.target.closest('.q-note');
    if (!note) return;

    const cardEl = note.closest('.q-card[data-qid]');
    if (!cardEl) return;

    const qid = String(cardEl.getAttribute('data-qid') || '');
    const cur = answers.get(qid);
    if (!cur) return;

    cur.note = note.value || '';

    const fixedDisc = getFixedDiscipline(cardEl);
    if (fixedDisc) cur.discipline = fixedDisc;

    answers.set(qid, cur);
  });

  // submit final
  if (form) {
    form.addEventListener('submit', (e) => {
      for (const a of answers.values()) {
        if (a.status === 'erro' || a.status === 'chute') {
          if (!a.discipline || !a.subject || !a.reason) {
            e.preventDefault();
            alert('Preencha Assunto e Motivo nas questões marcadas como Erro/Chute. (Disciplina segue as opções da área.)');
            return;
          }
        }
      }
      if (answersInput) {
        answersInput.value = JSON.stringify(Array.from(answers.values()));
      }
    });
  }
})();
</script>

