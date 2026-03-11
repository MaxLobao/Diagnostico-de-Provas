<?php
declare(strict_types=1);

function templates(): array {
  return [
    'enem' => [
      'label' => 'ENEM (180 questões)',
      'areas' => [
        ['label' => 'Linguagens', 'from' => 1, 'to' => 45],
        ['label' => 'Ciências Humanas', 'from' => 46, 'to' => 90],
        ['label' => 'Ciências da Natureza', 'from' => 91, 'to' => 135],
        ['label' => 'Matemática', 'from' => 136, 'to' => 180],
      ],
      'total' => 180,
      'dias' => 2
    ],
    'fuvest' => [
      'label' => 'FUVEST (90 questões no protótipo)',
      'areas' => [
        ['label' => 'Prova', 'from' => 1, 'to' => 90],
      ],
      'total' => 90,
      'dias' => 1
    ],
    'unicamp' => [
      'label' => 'UNICAMP (72 questões no protótipo)',
      'areas' => [
        ['label' => 'Prova', 'from' => 1, 'to' => 72],
      ],
      'total' => 72,
      'dias' => 1
    ],
  ];
}

/**
 * ===== Helpers: schema introspection (SQLite) =====
 */
function db_table_columns(string $table): array {
  static $cache = [];
  if (isset($cache[$table])) return $cache[$table];

  $pdo = db();
  $cols = [];
  try {
    $stmt = $pdo->query("PRAGMA table_info(".$table.")");
    $rows = $stmt ? $stmt->fetchAll() : [];
    foreach ($rows as $r) {
      if (!empty($r['name'])) $cols[] = (string)$r['name'];
    }
  } catch (\Throwable $e) {
    // se falhar, assume vazio
  }
  $cache[$table] = $cols;
  return $cols;
}

function db_has_column(string $table, string $col): bool {
  return in_array($col, db_table_columns($table), true);
}

/**
 * ===== Tarefas/terapias estudadas (checkbox) =====
 */
function ensure_study_tasks_table(): void {
  $pdo = db();
  $pdo->exec("
    CREATE TABLE IF NOT EXISTS study_tasks (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      user_id INTEGER NOT NULL,
      simulado_id INTEGER NOT NULL,
      discipline TEXT,
      subject TEXT,
      is_done INTEGER NOT NULL DEFAULT 0,
      created_at TEXT,
      updated_at TEXT,
      UNIQUE(user_id, simulado_id, discipline, subject)
    )
  ");
}

function study_task_set_done(int $userId, int $simuladoId, string $discipline, string $subject, bool $done): void {
  ensure_study_tasks_table();
  $pdo = db();
  $now = now_iso();

  $stmt = $pdo->prepare("
    INSERT INTO study_tasks (user_id, simulado_id, discipline, subject, is_done, created_at, updated_at)
    VALUES (?, ?, ?, ?, ?, ?, ?)
    ON CONFLICT(user_id, simulado_id, discipline, subject)
    DO UPDATE SET is_done=excluded.is_done, updated_at=excluded.updated_at
  ");
  $stmt->execute([$userId, $simuladoId, $discipline, $subject, $done ? 1 : 0, $now, $now]);
}

function study_tasks_map(int $userId, int $simuladoId): array {
  ensure_study_tasks_table();
  $pdo = db();
  $stmt = $pdo->prepare("SELECT discipline, subject, is_done FROM study_tasks WHERE user_id=? AND simulado_id=?");
  $stmt->execute([$userId, $simuladoId]);
  $rows = $stmt->fetchAll() ?: [];

  $map = [];
  foreach ($rows as $r) {
    $k = trim((string)($r['discipline'] ?? '')).'||'.trim((string)($r['subject'] ?? ''));
    $map[$k] = ((int)($r['is_done'] ?? 0) === 1);
  }
  return $map;
}

/**
 * ===== Custom: Divisão por Disciplinas =====
 */
function parse_discipline_ranges(array $data, int $total): array {
  $disciplines = $data['disciplines'] ?? [];
  $starts      = $data['disc_start'] ?? [];
  $ends        = $data['disc_end'] ?? [];

  $ranges = [];
  $n = max(count($disciplines), count($starts), count($ends));

  for ($i = 0; $i < $n; $i++) {
    $d = trim((string)($disciplines[$i] ?? ''));
    $s = (int)($starts[$i] ?? 0);
    $e = (int)($ends[$i] ?? 0);

    if ($d === '' && $s === 0 && $e === 0) continue;

    if ($d === '')  throw new RuntimeException('Selecione a disciplina em todas as linhas preenchidas.');
    if ($s < 1 || $e < 1) throw new RuntimeException('Início e fim devem ser >= 1.');
    if ($s > $e) throw new RuntimeException("Intervalo inválido em {$d}: início maior que fim.");
    if ($e > $total) throw new RuntimeException("Intervalo de {$d} ultrapassa o total de questões ({$total}).");

    $ranges[] = ['discipline' => $d, 'from' => $s, 'to' => $e];
  }

  usort($ranges, fn($a,$b) => $a['from'] <=> $b['from']);

  for ($i=1; $i<count($ranges); $i++){
    if ($ranges[$i]['from'] <= $ranges[$i-1]['to']) {
      throw new RuntimeException('Há sobreposição entre intervalos de disciplinas. Ajuste início/fim.');
    }
  }

  return $ranges;
}

function discipline_for_q(array $ranges, int $qNumber): ?string {
  foreach ($ranges as $r) {
    if ($qNumber >= (int)$r['from'] && $qNumber <= (int)$r['to']) return (string)$r['discipline'];
  }
  return null;
}

function simulado_create(int $userId, array $data): array {
  $pdo = db();

  $name = trim($data['name'] ?? '');
  $applied_date = trim($data['applied_date'] ?? '');
  $group_name = trim($data['group_name'] ?? '');
  $template_type = trim($data['template_type'] ?? 'enem');

  if ($name === '') {
    return ['ok'=>false,'msg'=>'Preencha o nome do simulado.'];
  }

  if ($applied_date === '') {
    $applied_date = date('Y-m-d');
  }

  if ($group_name === '') {
    $group_name = 'Geral';
  }

  $templates = templates();
  if ($template_type !== 'custom' && !isset($templates[$template_type])) {
    $template_type = 'enem';
  }

  $total = 0;
  $areas = [];
  $disciplineRanges = [];

  $config = [
    'mode' => $template_type,
    'custom' => [
      'total_questions' => (int)($data['custom_total_questions'] ?? 0),
      'dias' => (int)($data['custom_dias'] ?? 1),
      'areas_json' => trim($data['custom_areas_json'] ?? ''),
      'assuntos' => trim($data['custom_assuntos'] ?? ''),
      'discipline_ranges' => [],
      'disciplines' => [],
      'areas_disciplines' => [], // ✅ mapa label -> [disciplinas]
    ]
  ];

  if ($template_type === 'custom') {
    $total = max(1, (int)($data['custom_total_questions'] ?? 20));

    $areasJson = trim($data['custom_areas_json'] ?? '');
    $areas = [];

    if ($areasJson !== '') {
      $decoded = json_decode($areasJson, true);
      if (is_array($decoded)) {
        $cursor = 1;
        foreach ($decoded as $row) {
          $label = trim((string)($row['label'] ?? 'Área'));
          $qty = (int)($row['qty'] ?? 0);
          if ($qty <= 0) continue;

          $from = $cursor;
          $to = $cursor + $qty - 1;

          $areas[] = ['label'=>$label, 'from'=>$from, 'to'=>$to];
          $cursor = $to + 1;

          // ✅ disciplinas permitidas da área (para filtrar no caderno)
          $dlist = [];
          if (!empty($row['disciplines']) && is_array($row['disciplines'])) {
            $dlist = array_values(array_filter(array_map('trim', $row['disciplines'])));
          }
          if ($label !== '') $config['custom']['areas_disciplines'][$label] = $dlist;
        }
      }

      if (empty($areas)) {
        $areas = [['label'=>'Prova', 'from'=>1, 'to'=>$total]];
      } else {
        $total = (int)end($areas)['to'];
      }

    } else {
      try {
        $disciplineRanges = parse_discipline_ranges($data, $total);
      } catch (RuntimeException $ex) {
        return ['ok'=>false, 'msg'=>$ex->getMessage()];
      }

      $config['custom']['discipline_ranges'] = $disciplineRanges;
      $config['custom']['disciplines'] = array_values(array_unique(array_map(fn($r) => $r['discipline'], $disciplineRanges)));

      if (!empty($disciplineRanges)) {
        foreach ($disciplineRanges as $r) {
          $areas[] = [
            'label' => (string)$r['discipline'],
            'from'  => (int)$r['from'],
            'to'    => (int)$r['to']
          ];
        }

        $covered = array_fill(1, $total, false);
        foreach ($disciplineRanges as $r) {
          for ($i=(int)$r['from']; $i<=(int)$r['to']; $i++) $covered[$i] = true;
        }
        if (in_array(false, $covered, true)) {
          $areas[] = ['label'=>'Prova', 'from'=>1, 'to'=>$total];
        }
      } else {
        $areas = [['label'=>'Prova', 'from'=>1, 'to'=>$total]];
      }
    }

  } else {
    $total = (int)$templates[$template_type]['total'];
    $areas = $templates[$template_type]['areas'];
  }

  $stmt = $pdo->prepare("INSERT INTO simulados
    (user_id,name,applied_date,group_name,status,template_type,config_json,total_questions,created_at)
    VALUES (?,?,?,?,?,?,?,?,?)");
  $stmt->execute([
    $userId,
    $name,
    $applied_date,
    $group_name,
    'pendente',
    $template_type,
    json_encode($config, JSON_UNESCAPED_UNICODE),
    $total,
    now_iso()
  ]);
  $simuladoId = (int)$pdo->lastInsertId();

  $qStmt = $pdo->prepare("INSERT INTO questions (simulado_id,q_number,area_label,status,discipline,reason,updated_at)
    VALUES (?,?,?,?,?,?,?)");

  foreach ($areas as $area) {
    for ($i = (int)$area['from']; $i <= (int)$area['to']; $i++) {
      $autoDisc = (!empty($disciplineRanges)) ? discipline_for_q($disciplineRanges, $i) : null;

      $qStmt->execute([
        $simuladoId,
        $i,
        $area['label'],
        'consciente',
        $autoDisc,
        null,
        now_iso()
      ]);
    }
  }

  return ['ok'=>true,'id'=>$simuladoId,'msg'=>'Simulado criado.'];
}

function simulados_for_user(int $userId): array {
  $pdo = db();
  $stmt = $pdo->prepare("SELECT * FROM simulados WHERE user_id = ? ORDER BY created_at DESC");
  $stmt->execute([$userId]);
  return $stmt->fetchAll();
}

function simulado_get(int $userId, int $simuladoId): ?array {
  $pdo = db();
  $stmt = $pdo->prepare("SELECT * FROM simulados WHERE id = ? AND user_id = ?");
  $stmt->execute([$simuladoId, $userId]);
  $row = $stmt->fetch();
  return $row ?: null;
}

function questions_for_simulado(int $simuladoId): array {
  $pdo = db();
  $stmt = $pdo->prepare("SELECT * FROM questions WHERE simulado_id = ? ORDER BY q_number ASC");
  $stmt->execute([$simuladoId]);
  return $stmt->fetchAll();
}

/**
 * ✅ Corrige: não quebrar se columns "assunto" / "note" não existirem
 */
function question_update(int $userId, int $simuladoId, int $qId, array $data): array {
  $pdo = db();
  $s = simulado_get($userId, $simuladoId);
  if (!$s) return ['ok'=>false,'msg'=>'Simulado não encontrado.'];

  $stmt = $pdo->prepare("SELECT * FROM questions WHERE id=? AND simulado_id=?");
  $stmt->execute([$qId, $simuladoId]);
  $q = $stmt->fetch();
  if (!$q) return ['ok'=>false,'msg'=>'Questão não encontrada.'];

  $status = $data['status'] ?? 'consciente';
  if (!in_array($status, ['consciente','erro','chute'], true)) $status = 'consciente';

  $reason  = trim((string)($data['reason'] ?? ''));
  $note    = isset($data['note']) ? trim((string)$data['note']) : null;

  $assunto = null;
  if (isset($data['assunto'])) $assunto = trim((string)$data['assunto']);
  if ($assunto === '') $assunto = null;

  $incomingDisc = trim((string)($data['discipline'] ?? ''));
  $fixedDisc = trim((string)($q['discipline'] ?? ''));

  if ($status === 'consciente') {
    $discipline = ($fixedDisc !== '') ? $fixedDisc : null;
    $reason = null;
    $assunto = null;
    $note = null;
  } else {
    if ($reason === '') $reason = 'Não informado';

    if ($fixedDisc !== '') {
      $discipline = $fixedDisc;
    } else {
      $discipline = ($incomingDisc !== '') ? $incomingDisc : 'Não informado';
    }

    if ($assunto === null) $assunto = 'Não informado';
  }

  // monta UPDATE só com colunas existentes
  $set = [];
  $params = [];

  $set[] = "status=?";
  $params[] = $status;

  $set[] = "discipline=?";
  $params[] = $discipline;

  // assunto pode ser "assunto" OU "subject"
  if (db_has_column('questions', 'assunto')) {
    $set[] = "assunto=?";
    $params[] = $assunto;
  } elseif (db_has_column('questions', 'subject')) {
    $set[] = "subject=?";
    $params[] = $assunto;
  }

  $set[] = "reason=?";
  $params[] = $reason;

  if (db_has_column('questions', 'note')) {
    $set[] = "note=?";
    $params[] = $note;
  }

  $set[] = "updated_at=?";
  $params[] = now_iso();

  $params[] = $qId;

  $sql = "UPDATE questions SET ".implode(', ', $set)." WHERE id=?";
  $u = $pdo->prepare($sql);
  $u->execute($params);

  $pdo->prepare("UPDATE simulados SET status='concluido' WHERE id=?")->execute([$simuladoId]);

  return ['ok'=>true,'msg'=>'Atualizado.'];
}

function simulado_delete(int $userId, int $simuladoId): array {
  $pdo = db();
  $s = simulado_get($userId, $simuladoId);
  if (!$s) return ['ok'=>false,'msg'=>'Simulado não encontrado.'];

  $pdo->prepare("DELETE FROM questions WHERE simulado_id=?")->execute([$simuladoId]);
  $pdo->prepare("DELETE FROM simulados WHERE id=?")->execute([$simuladoId]);

  return ['ok'=>true,'msg'=>'Simulado excluído.'];
}

function stats_overview(int $userId): array {

  $pdo = db();

  // total de simulados
  $qSim = $pdo->prepare("
    SELECT COUNT(*) 
    FROM simulados 
    WHERE user_id = ?
  ");
  $qSim->execute([$userId]);
  $simulados = (int)$qSim->fetchColumn();


  // estatísticas das questões
  $q = $pdo->prepare("
    SELECT
      SUM(CASE WHEN q.status = 'consciente' THEN 1 ELSE 0 END) AS conscientes,
      SUM(CASE WHEN q.status = 'erro' THEN 1 ELSE 0 END) AS erros,
      SUM(CASE WHEN q.status = 'chute' THEN 1 ELSE 0 END) AS chutes,
      COUNT(*) AS total
    FROM questions q
    JOIN simulados s ON s.id = q.simulado_id
    WHERE s.user_id = ?
  ");

  $q->execute([$userId]);

  $row = $q->fetch(PDO::FETCH_ASSOC) ?: [
    'conscientes' => 0,
    'erros' => 0,
    'chutes' => 0,
    'total' => 0
  ];

  $conscientes = (int)$row['conscientes'];
  $erros       = (int)$row['erros'];
  $chutes      = (int)$row['chutes'];
  $questoes    = (int)$row['total'];

  $media = $questoes > 0
      ? round(($conscientes / $questoes) * 100, 1)
      : 0;

  return [

    // KPIs do diagnóstico
    'simulados' => $simulados,
    'questoes' => $questoes,
    'acertos_conscientes' => $conscientes,
    'erros' => $erros,
    'chutes' => $chutes,

    // dados extras (se quiser usar depois)
    'media_geral' => $media

  ];
}

function radar_prioridades(int $userId, int $limit = 8): array {
  $pdo = db();
  $stmt = $pdo->prepare("
    SELECT
      COALESCE(discipline,'Não informado') AS discipline,
      SUM(CASE WHEN q.status='erro' THEN 1 ELSE 0 END) AS erros,
      SUM(CASE WHEN q.status='chute' THEN 1 ELSE 0 END) AS chutes
    FROM questions q
    JOIN simulados s ON s.id=q.simulado_id
    WHERE s.user_id=? AND q.status IN ('erro','chute')
    GROUP BY discipline
    ORDER BY (erros + chutes) DESC
    LIMIT {$limit}
  ");
  $stmt->execute([$userId]);
  return $stmt->fetchAll();
}

function evolution_by_group(int $userId): array {
  $pdo = db();
  $stmt = $pdo->prepare("
    SELECT
      COALESCE(s.group_name, 'Geral') AS group_name,
      COUNT(DISTINCT s.id) AS simulados,
      SUM(CASE WHEN q.status='consciente' THEN 1 ELSE 0 END) AS acertos,
      COUNT(q.id) AS total_questions
    FROM simulados s
    LEFT JOIN questions q ON q.simulado_id = s.id
    WHERE s.user_id = ?
    GROUP BY COALESCE(s.group_name, 'Geral')
    ORDER BY COALESCE(s.group_name, 'Geral') ASC
  ");
  $stmt->execute([$userId]);
  $rows = $stmt->fetchAll();

  foreach ($rows as &$r) {
    $total = (int)($r['total_questions'] ?? 0);
    $acertos = (int)($r['acertos'] ?? 0);
    $r['media'] = $total > 0 ? round(($acertos / $total) * 100, 1) : 0.0;
    $r['conscientes'] = $acertos;
    $r['total'] = $total;
  }
  unset($r);

  return $rows;
}

function dashboard_timeseries(int $userId): array {
  $pdo = db();

  $stmt = $pdo->prepare("
    SELECT
      s.id AS simulado_id,
      s.group_name,
      s.applied_date,
      s.name AS simulado_name,
      COUNT(q.id) AS total,
      SUM(CASE WHEN q.status='consciente' THEN 1 ELSE 0 END) AS correct
    FROM simulados s
    LEFT JOIN questions q ON q.simulado_id = s.id
    WHERE s.user_id = ?
    GROUP BY s.id
    ORDER BY s.applied_date ASC, s.id ASC
  ");
  $stmt->execute([$userId]);
  $rows = $stmt->fetchAll();

  foreach ($rows as &$r) {
    $r['simulado_id'] = (int)$r['simulado_id'];
    $r['total'] = (int)$r['total'];
    $r['correct'] = (int)$r['correct'];
  }
  unset($r);

  return $rows;
}
