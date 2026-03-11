<?php
$templates = templates();
$disciplines = [
  'Português','Geografia','Física','Inglês','Educação Física',
  'Matemática','Filosofia','Química','Literatura','Língua Estrangeira',
  'História','Sociologia','Biologia','Artes','Tecnologias da Informação'
];
?>

<div class="modal fade" id="modalCreateSimulado" tabindex="-1" aria-labelledby="modalCreateSimuladoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered dp-modal-fixed">
    <form class="modal-content dp-modal border-0 shadow-lg" method="post" action="<?= e(url('simulados')) ?>" id="createSimuladoForm">
      <input type="hidden" name="action" value="create_simulado">

      <!-- ✅ fonte de verdade do modo -->
      <input type="hidden" name="template_mode" id="templateMode" value="official">

      <!-- Header -->
      <div class="modal-header dp-modal__header border-0">
        <button type="button" class="btn dp-icon-btn" data-bs-dismiss="modal" aria-label="Voltar">
          <span class="material-icons">arrow_back</span>
        </button>

        <div class="ms-2">
          <div class="dp-modal__title" id="modalCreateSimuladoLabel">Criar Novo Simulado</div>
          <div class="dp-modal__subtitle">Configure seu simulado para análise do Método Clínico</div>
        </div>

        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <!-- Body -->
      <div class="modal-body dp-modal__body">

        <!-- INFORMAÇÕES BÁSICAS -->
        <div class="dp-section card border-0 mb-3">
          <div class="card-body">
            <div class="dp-section__head">
              <div class="dp-section__icon">
                <span class="material-icons">inventory_2</span>
              </div>
              <div>
                <div class="dp-section__title">Informações Básicas</div>
                <div class="dp-section__desc">Defina o nome, data e grupo do seu simulado</div>
              </div>
            </div>

            <div class="row g-3 mt-2">
              <div class="col-12 col-lg-6">
                <label class="form-label">Nome do Simulado <span class="text-danger">*</span></label>
                <input required name="name" class="form-control dp-input" placeholder="Ex: Simulado ENEM 1 - Junho/2024">
              </div>

              <div class="col-12 col-lg-6">
                <label class="form-label">Data de Aplicação</label>
                <div class="input-group">
                  <span class="input-group-text bg-white">
                    <span class="material-icons">calendar_month</span>
                  </span>
                  <input type="date" name="applied_date" class="form-control dp-input" placeholder="Selecione a data">
                </div>
              </div>

              <div class="col-12">
                <label class="form-label">Grupo (opcional)</label>
                <div class="d-flex gap-2">
                  <select name="group_name" id="groupSelectModal" class="form-select dp-input">
                    <option value="">Selecione um grupo</option>
                    <option value="ENEM 2026">ENEM 2026</option>
                    <option value="FUVEST 2026">FUVEST 2026</option>
                  </select>

                  <button type="button" class="btn dp-plus-btn" id="btnAddGroup" title="Adicionar grupo">
                    <span class="material-icons">add</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- TIPO DE SIMULADO -->
        <div class="dp-section card border-0">
          <div class="card-body">
            <div class="dp-section__head">
              <div class="dp-section__icon">
                <span class="material-icons">tune</span>
              </div>
              <div>
                <div class="dp-section__title">Tipo de Simulado</div>
                <div class="dp-section__desc">Escolha entre um template oficial ou configure manualmente</div>
              </div>
            </div>

            <!-- Cards de escolha -->
            <div class="row g-3 mt-2">
              <div class="col-12 col-md-6">
                <button type="button" class="dp-choice active" data-mode="official" id="choiceOfficial" style="flex-direction: column;">
                  <div class="dp-choice__icon dp-choice__icon--blue">
                    <span class="material-icons">menu_book</span>
                  </div>
                  <div class="dp-choice__content" style="align-items: center;display: flex;flex-direction: column;">
                    <div class="dp-choice__title">Template Oficial</div>
                    <div class="dp-choice__desc">ENEM, Fuvest, Unicamp, etc.</div>
                  </div>
                </button>
              </div>

              <div class="col-12 col-md-6">
                <button type="button" class="dp-choice" data-mode="custom" id="choiceCustom" style="flex-direction: column;">
                  <div class="dp-choice__icon dp-choice__icon--green">
                    <span class="material-icons">settings</span>
                  </div>
                  <div class="dp-choice__content" style="align-items: center;display: flex;flex-direction: column;">
                    <div class="dp-choice__title">Personalizado</div>
                    <div class="dp-choice__desc">Configure manualmente questões e disciplinas</div>
                  </div>
                </button>
              </div>
            </div>

            <!-- OFFICIAL BOX -->
            <div id="officialBox" class="dp-subbox mt-3">
              <label class="form-label mb-2">Escolha o template</label>

              <!-- ✅ hidden real usado pelo backend -->
              <input type="hidden" name="template_type" id="templateTypeHidden" value="enem">

              <!-- select oficial só pra UI -->
              <select class="form-select dp-input" name="template_type_select" id="templateTypeSelect">
                <?php foreach ($templates as $key => $t): ?>
                  <option value="<?= e($key) ?>"><?= e($t['label']) ?></option>
                <?php endforeach; ?>
              </select>

              <div class="form-text mt-2">
                Dica: ajuste o ENEM para 180 no arquivo <code>app/simulado.php</code> (templates()).
              </div>
            </div>

            <!-- CUSTOM BOX -->
            <div id="customBox" class="dp-subbox mt-3 d-none">
              <div class="row g-3">
                <div class="col-12 col-lg-4">
                  <label class="form-label">Total de Questões <span class="text-danger">*</span></label>
                  <input type="number" min="1" name="custom_total_questions" id="customTotalQuestions" class="form-control dp-input" placeholder="Ex: 180" value="90">
                </div>

                <div class="col-12 col-lg-8">
                  <label class="form-label d-block">Opções</label>

                  <div class="dp-checkline">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="chkAreas" name="custom_dividir_areas" value="1">
                      <label class="form-check-label" for="chkAreas">Dividir por área do conhecimento</label>
                    </div>
                  </div>

                  <div class="dp-checkline">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="chkTwoDays" name="custom_dois_dias" value="1">
                      <label class="form-check-label" for="chkTwoDays">Simulado aplicado em dois dias</label>
                    </div>
                  </div>
                </div>

                <!-- ✅ Campo de numeração do dia 2 -->
                <div class="col-12 d-none" id="twoDaysStartWrap">
                  <label class="form-label small text-secondary mb-1">Numeração do segundo dia (início)</label>
                  <input type="number" min="1" name="custom_day2_start" class="form-control dp-input" placeholder="Ex: 91" value="91">
                </div>

                <!-- ✅ Seção Áreas -->
                <div class="col-12 d-none" id="areasWrap">
                  <div class="small text-uppercase text-secondary fw-semibold mb-2">Áreas do conhecimento</div>

                  <!-- Dia 1 (label só aparece se dois dias estiver marcado) -->
                  <div class="dp-area-day" id="day1Wrap">
                    <div class="small fw-semibold mb-2 d-none" id="day1Title">Dia 1</div>

                    <div class="dp-area-list vstack gap-2" id="day1Areas">
                      <div class="card border-0 bg-light rounded-4 p-3 dp-area-item">
                        <div class="row g-2 align-items-center">
                          <div class="col-12 col-md-8">
                            <input class="form-control dp-input" name="day1_area_name[]" placeholder="Nome da área">
                          </div>
                          <div class="col-12 col-md-4">
                            <input class="form-control dp-input" name="day1_area_questions[]" placeholder="Questões" type="number" min="0">
                          </div>
                        </div>

                        <div class="mt-2 small fw-semibold">Disciplinas desta área:</div>
                        <div class="row g-2 mt-1">
                          <?php foreach ($disciplines as $d): ?>
                            <div class="col-6 col-md-4">
                              <label class="form-check small">
                                <input class="form-check-input" type="checkbox" name="day1_area_disciplines[0][]" value="<?= e($d) ?>">
                                <span class="form-check-label"><?= e($d) ?></span>
                              </label>
                            </div>
                          <?php endforeach; ?>
                        </div>

                        <div class="d-flex justify-content-end mt-2">
                          <button type="button" class="btn btn-sm btn-outline-danger rounded-pill dp-remove-area" title="Remover área">
                            <span class="material-icons align-middle fs-6">delete</span>
                          </button>
                        </div>
                      </div>
                    </div>

                    <button type="button" class="btn dp-addline-btn mt-2" id="btnAddAreaDay1">
                      <span class="material-icons">add</span>
                      Adicionar Área
                    </button>
                  </div>

                  <!-- Dia 2 -->
                  <div class="dp-area-day mt-3 d-none" id="day2Wrap">
                    <div class="small fw-semibold mb-2">Dia 2</div>
                    <div class="dp-area-list vstack gap-2" id="day2Areas"></div>

                    <button type="button" class="btn dp-addline-btn mt-2" id="btnAddAreaDay2">
                      <span class="material-icons">add</span>
                      Adicionar Área
                    </button>
                  </div>
                </div>

                <!-- Divisão por Disciplinas (só aparece se nenhuma opção marcada) -->
                <div class="col-12" id="disciplinesWrap">
                  <div class="dp-divider-title">Divisão por Disciplinas</div>
                  <div class="small text-secondary mb-2">Defina as faixas automaticamente até o total.</div>

                  <div id="disciplineList" class="vstack gap-2">
                    <div class="dp-row">
                      <select class="form-select dp-input" name="disciplines[]">
                        <option value="">Disciplina</option>
                        <option>Matemática</option>
                        <option>Português</option>
                        <option>Física</option>
                        <option>Química</option>
                        <option>Biologia</option>
                        <option>História</option>
                        <option>Geografia</option>
                        <option>Inglês</option>
                        <option>Filosofia</option>
                        <option>Sociologia</option>
                      </select>

                      <input type="number" min="1" class="form-control dp-input" name="disc_start[]" placeholder="Início">
                      <input type="number" min="1" class="form-control dp-input" name="disc_end[]" placeholder="Fim">

                      <button type="button" class="btn dp-trash-btn" title="Remover linha" onclick="window.dpRemoveDisciplineRow(this)">
                        <span class="material-icons">delete</span>
                      </button>
                    </div>
                  </div>

                  <button type="button" class="btn dp-addline-btn mt-2" id="btnAddDiscipline">
                    <span class="material-icons">add</span>
                    Adicionar Disciplina
                  </button>

                  <input type="hidden" name="custom_areas_json" id="customAreasJson" value="">
                  <input type="hidden" name="custom_assuntos" id="customAssuntos" value="">
                </div>

              </div>
            </div>

          </div>
        </div>

      </div>

      <!-- Footer -->
      <div class="modal-footer dp-modal__footer border-0">
        <button type="button" class="btn dp-foot-btn" data-bs-dismiss="modal">Cancelar</button>

        <button type="button" class="btn dp-foot-btn">
          <span class="material-icons">description</span>
          Salvar Template
        </button>

        <button type="submit" class="btn dp-foot-primary">
          <span class="material-icons">check</span>
          Criar Simulado
        </button>
      </div>
    </form>
  </div>

  <!-- ✅ Toast fica DENTRO do modal (não “vaza” pra tela de simulados) -->
  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <<div id="disciplineToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">

      <div class="d-flex">
        <div class="toast-body">
          Coloque o fim em <b id="toastTotalValue"></b> ou adicione mais disciplinas para completar.
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  </div>
</div>

<script>
(() => {
  const modalEl = document.getElementById('modalCreateSimulado');
  if (!modalEl) return;

  const qs  = (s, r=modalEl) => r.querySelector(s);
  const qsa = (s, r=modalEl) => Array.from(r.querySelectorAll(s));

  // =========================
  // MODE: official / custom
  // =========================
  const modeInput      = qs('#templateMode');
  const officialBox    = qs('#officialBox');
  const customBox      = qs('#customBox');
  const choiceOfficial = qs('#choiceOfficial');
  const choiceCustom   = qs('#choiceCustom');

  const templateSelect = qs('#templateTypeSelect');   // UI
  const templateHidden = qs('#templateTypeHidden');   // backend

  function setTemplateType(val){
    if (templateHidden) templateHidden.value = val;
  }

  // =========================
  // CUSTOM: opções (áreas / 2 dias)
  // =========================
  const chkAreas         = qs('#chkAreas');
  const chkTwoDays       = qs('#chkTwoDays');

  const areasWrap        = qs('#areasWrap');
  const day1Wrap         = qs('#day1Wrap');
  const day1Title        = qs('#day1Title');
  const day2Wrap         = qs('#day2Wrap');
  const twoDaysStartWrap = qs('#twoDaysStartWrap');

  const day1Areas        = qs('#day1Areas');
  const day2Areas        = qs('#day2Areas');
  const btnAddAreaDay1   = qs('#btnAddAreaDay1');
  const btnAddAreaDay2   = qs('#btnAddAreaDay2');

  // =========================
  // DISCIPLINAS (quando não usar áreas)
  // =========================
  const customTotalInput = qs('#customTotalQuestions');
  const disciplinesWrap  = qs('#disciplinesWrap');
  const disciplineList   = qs('#disciplineList');
  const btnAddDiscipline = qs('#btnAddDiscipline');

  // hidden que o backend usa
  const customAreasJson  = qs('#customAreasJson');

  function getTotal(){
    const v = parseInt(customTotalInput?.value || '0', 10);
    return Number.isFinite(v) && v > 0 ? v : 1;
  }

  // =========================
  // TOAST
  // =========================
  function toastEl(){ return document.getElementById('disciplineToast'); }

  function hideToast(){
    const el = toastEl();
    if (!el) return;
    try { bootstrap.Toast.getOrCreateInstance(el).hide(); } catch(e){}
    el.classList.remove('show');
  }

  function showToast(msgHtml){
    const el = toastEl();
    if (!el) return;

    const body = el.querySelector('.toast-body');
    if (body) body.innerHTML = msgHtml;

    bootstrap.Toast.getOrCreateInstance(el, { delay: 4500 }).show();
  }

  // =========================
  // VISIBILIDADE: áreas / disciplinas
  // =========================
  function setDisabledInside(el, disabled){
    if (!el) return;
    el.querySelectorAll('input,select,textarea,button').forEach(x => {
      if (x.closest('.modal-header') || x.closest('.modal-footer')) return;
      x.disabled = !!disabled;
    });
  }

  function syncDiscVisibility(){
    if (!disciplinesWrap) return;

    const isCustom = (modeInput?.value === 'custom');
    const hideByOptions = !!(chkAreas?.checked || chkTwoDays?.checked);

    const showDisc = isCustom && !hideByOptions;

    disciplinesWrap.classList.toggle('d-none', !showDisc);
    setDisabledInside(disciplinesWrap, !showDisc);

    hideToast();
  }

  function syncCustomVisibility(){
    const isCustom = (modeInput?.value === 'custom');
    if (!isCustom) {
      areasWrap?.classList.add('d-none');
      day2Wrap?.classList.add('d-none');
      twoDaysStartWrap?.classList.add('d-none');
      if (day1Title) day1Title.classList.add('d-none');
      return;
    }

    const showAreas = !!chkAreas?.checked;
    const twoDays   = !!chkTwoDays?.checked;

    areasWrap?.classList.toggle('d-none', !showAreas);

    // ✅ REGRA: se marcou "áreas" + "2 dias", não mostra o campo de numeração do dia 2
    // (ele será implícito/automático pela divisão)
    const showDay2Start = (twoDays && !showAreas);
    twoDaysStartWrap?.classList.toggle('d-none', !showDay2Start);

    // dia 2 só se áreas + 2 dias
    day2Wrap?.classList.toggle('d-none', !(showAreas && twoDays));

    // “Dia 1” só aparece se 2 dias
    if (day1Title) day1Title.classList.toggle('d-none', !twoDays);

    if (showAreas) {
      if (twoDays) ensureDay2Structure(); // garante dia2
      autoFillAreas();                   // default split
      buildAreasJson();                  // mantém hidden coerente
    }

    syncDiscVisibility();
    hideToast();
  }

  function setMode(mode){
    if (!modeInput || !officialBox || !customBox) return;
    modeInput.value = mode;

    if (mode === 'custom'){
      choiceCustom?.classList.add('active');
      choiceOfficial?.classList.remove('active');

      customBox.classList.remove('d-none');
      officialBox.classList.add('d-none');

      setTemplateType('custom');
    } else {
      choiceOfficial?.classList.add('active');
      choiceCustom?.classList.remove('active');

      officialBox.classList.remove('d-none');
      customBox.classList.add('d-none');

      setTemplateType(templateSelect?.value || 'enem');
    }

    syncCustomVisibility();
    syncDiscVisibility();
    hideToast();
  }

  choiceOfficial?.addEventListener('click', () => setMode('official'));
  choiceCustom?.addEventListener('click', () => setMode('custom'));

  templateSelect?.addEventListener('change', () => {
    if (modeInput?.value === 'official') setTemplateType(templateSelect.value || 'enem');
  });

  chkAreas?.addEventListener('change', syncCustomVisibility);
  chkTwoDays?.addEventListener('change', syncCustomVisibility);

  customTotalInput?.addEventListener('input', () => {
    // ao mudar o total:
    if (modeInput?.value === 'custom' && chkAreas?.checked) {
      if (chkTwoDays?.checked) ensureDay2Structure();
      autoFillAreas();
      buildAreasJson();
    } else {
      refreshDisciplineRanges();
    }
    hideToast();
  });

  // =========================
  // ÁREAS: helpers
  // =========================
  function areaItems(listEl){
    return listEl ? Array.from(listEl.querySelectorAll('.dp-area-item')) : [];
  }

  function getAreaQtyInputsByDay(day){
    if (day === 1) return day1Areas ? Array.from(day1Areas.querySelectorAll('input[name="day1_area_questions[]"]')) : [];
    return day2Areas ? Array.from(day2Areas.querySelectorAll('input[name="day2_area_questions[]"]')) : [];
  }

  function distribute(total, inputs){
    if (!inputs.length) return;
    const base = Math.floor(total / inputs.length);
    let rest = total - (base * inputs.length);
    inputs.forEach((inp) => {
      const add = rest > 0 ? 1 : 0;
      inp.value = String(base + add);
      if (rest > 0) rest--;
    });
  }

  // Mantém soma TOTAL = total ao editar um input
  function balanceAll(editedEl){
    const total = getTotal();
    const twoDays = !!chkTwoDays?.checked;

    const inputs1 = getAreaQtyInputsByDay(1);
    const inputs2 = twoDays ? getAreaQtyInputsByDay(2) : [];

    const sum1 = inputs1.reduce((a,i)=>a+(parseInt(i.value||'0',10)||0),0);
    const sum2 = inputs2.reduce((a,i)=>a+(parseInt(i.value||'0',10)||0),0);
    const sum  = sum1 + sum2;

    const diff = total - sum; // >0 precisa adicionar em outro, <0 precisa remover de outro
    if (diff === 0) return;

    // tenta compensar no mesmo dia primeiro
    const inDay1 = inputs1.includes(editedEl);
    const poolSame  = inDay1 ? inputs1 : inputs2;
    const poolOther = inDay1 ? inputs2 : inputs1;

    function applyToPool(pool){
      if (!pool.length) return false;
      // escolhe "outro" input para compensar (último que não é editado)
      let other = null;
      for (let i = pool.length - 1; i >= 0; i--){
        if (pool[i] !== editedEl) { other = pool[i]; break; }
      }
      if (!other) return false;

      const cur = (parseInt(other.value||'0',10)||0);
      let next = cur + diff;
      if (next < 0) next = 0;
      other.value = String(next);
      return true;
    }

    if (poolSame.length > 1) {
      if (applyToPool(poolSame)) return;
    }
    if (applyToPool(poolOther)) return;
  }

  function ensureDay2Structure(){
    if (!day2Areas) return;
    if (areaItems(day2Areas).length > 0) return;

    const first = day1Areas?.querySelector('.dp-area-item');
    if (!first) return;

    const clone = first.cloneNode(true);

    // troca names day1_ -> day2_
    clone.querySelectorAll('[name^="day1_"]').forEach(el => {
      el.name = el.name.replace('day1_', 'day2_');
    });

    // limpa inputs
    clone.querySelectorAll('input[type="text"]').forEach(i => i.value = '');
    clone.querySelectorAll('input[type="number"]').forEach(i => i.value = '');
    clone.querySelectorAll('input[type="checkbox"]').forEach(i => i.checked = false);

    day2Areas.appendChild(clone);
  }

  function cloneAreaForDay(day){
    const fromList = (day === 1) ? day1Areas : day2Areas;
    const first = fromList?.querySelector('.dp-area-item');
    if (!first || !fromList) return;

    const clone = first.cloneNode(true);

    clone.querySelectorAll('input[type="text"]').forEach(i => i.value = '');
    clone.querySelectorAll('input[type="number"]').forEach(i => i.value = '');
    clone.querySelectorAll('input[type="checkbox"]').forEach(i => i.checked = false);

    fromList.appendChild(clone);

    autoFillAreas();
    buildAreasJson();
  }

  btnAddAreaDay1?.addEventListener('click', (e) => {
    e.preventDefault();
    cloneAreaForDay(1);
  });

  btnAddAreaDay2?.addEventListener('click', (e) => {
    e.preventDefault();
    // só adiciona se o dia2 existir/estiver habilitado
    if (modeInput?.value === 'custom' && chkAreas?.checked && chkTwoDays?.checked) {
      ensureDay2Structure();
      cloneAreaForDay(2);
    }
  });

  // remover área (delegação)
  modalEl.addEventListener('click', (e) => {
    const btn = e.target.closest('.dp-remove-area');
    if (!btn) return;
    e.preventDefault();

    const item = btn.closest('.dp-area-item');
    const list = item?.parentElement;
    if (!item || !list) return;

    if (list.id === 'day1Areas' && areaItems(list).length <= 1) return;

    item.remove();
    autoFillAreas();
    buildAreasJson();
  });

  function autoFillAreas(){
    if (!(modeInput?.value === 'custom' && chkAreas?.checked)) return;

    const total = getTotal();
    const twoDays = !!chkTwoDays?.checked;

    if (twoDays) ensureDay2Structure();

    const totalDay1 = twoDays ? Math.floor(total / 2) : total;
    const totalDay2 = twoDays ? (total - totalDay1) : 0;

    const inputsDay1 = getAreaQtyInputsByDay(1);
    const inputsDay2 = getAreaQtyInputsByDay(2);

    distribute(totalDay1, inputsDay1);
    if (twoDays) distribute(totalDay2, inputsDay2);

    hideToast();
  }

  // Quando o usuário editar qty, balanceia para manter soma = total
  modalEl.addEventListener('input', (e) => {
    if (!(modeInput?.value === 'custom' && chkAreas?.checked)) return;

    const t = e.target;
    if (!t) return;

    if (t.name === 'day1_area_questions[]' || t.name === 'day2_area_questions[]') {
      let v = parseInt(t.value || '0', 10);
      if (!Number.isFinite(v) || v < 0) v = 0;
      t.value = String(v);

      balanceAll(t);
      buildAreasJson();
      hideToast();
      return;
    }

    if (t.name === 'day1_area_name[]' || t.name === 'day2_area_name[]') {
      buildAreasJson();
      hideToast();
      return;
    }

    // disciplinas marcadas dentro da área
    if (t.type === 'checkbox' && t.name && (t.name.startsWith('day1_area_disciplines') || t.name.startsWith('day2_area_disciplines'))) {
      buildAreasJson();
      hideToast();
      return;
    }
  });

  function buildAreasJson(){
  if (!customAreasJson) return;

  if (!(modeInput?.value === 'custom' && chkAreas?.checked)) {
    customAreasJson.value = '';
    return;
  }

  const twoDays = !!chkTwoDays?.checked;

  function buildForDay(day){
    const list = (day === 1) ? day1Areas : day2Areas;
    if (!list) return [];

    return areaItems(list).map((item, idx) => {
      const nameInp = item.querySelector(`input[name="day${day}_area_name[]"]`);
      const qtyInp  = item.querySelector(`input[name="day${day}_area_questions[]"]`);

      const rawName = (nameInp?.value || '').trim();
      const label = rawName !== '' ? rawName : `Área ${day}.${idx+1}`;

      const qty = parseInt(qtyInp?.value || '0', 10);
      if (!Number.isFinite(qty) || qty <= 0) return null;

      // ✅ AQUI: o label que vai pro banco = o nome digitado (título do caderno)
      return { label, qty };
    }).filter(Boolean);
  }

  const rows = [
    ...buildForDay(1),
    ...(twoDays ? buildForDay(2) : [])
  ];

  customAreasJson.value = JSON.stringify(rows);
}


  // Validação para áreas: soma = total
  function validateAreasOnSubmit(){
    if (!(modeInput?.value === 'custom' && chkAreas?.checked)) return true;

    const total = getTotal();
    const sumDay1 = getAreaQtyInputsByDay(1).reduce((acc, i) => acc + (parseInt(i.value||'0',10)||0), 0);
    const sumDay2 = chkTwoDays?.checked
      ? getAreaQtyInputsByDay(2).reduce((acc, i) => acc + (parseInt(i.value||'0',10)||0), 0)
      : 0;

    const sum = sumDay1 + sumDay2;

    if (sum !== total) {
      showToast(`Coloque a soma das áreas em <b>${total}</b> ou ajuste as quantidades para completar.`);
      return false;
    }

    buildAreasJson();
    return true;
  }

  // =========================
  // DISCIPLINAS: ranges (quando visível)
  // =========================
  function rowsDisc(){
    if (!disciplineList) return [];
    return qsa('.dp-row', disciplineList);
  }

  function rowElsDisc(row){
    return {
      disc:  row.querySelector('select[name="disciplines[]"]'),
      start: row.querySelector('input[name="disc_start[]"]'),
      end:   row.querySelector('input[name="disc_end[]"]'),
    };
  }

  function refreshDisciplineRanges(){
    if (!disciplineList) return;
    if (!disciplinesWrap || disciplinesWrap.classList.contains('d-none')) return;

    const rs = rowsDisc();
    if (!rs.length) return;

    const total = getTotal();
    let cursor = 1;

    rs.forEach((r, idx) => {
      const { start, end } = rowElsDisc(r);
      if (!start || !end) return;

      start.value = String(cursor);

      let endVal = parseInt(end.value || '0', 10);
      if (!Number.isFinite(endVal) || endVal < cursor) endVal = cursor;
      if (endVal > total) endVal = total;

      if (idx === rs.length - 1) endVal = total;

      end.value = String(endVal);
      cursor = endVal + 1;
    });

    hideToast();
  }

  function addOneDiscRow(){
    if (!disciplineList) return;
    if (!disciplinesWrap || disciplinesWrap.classList.contains('d-none')) return;

    const total = getTotal();
    const rs = rowsDisc();
    const base = rs[0];
    if (!base) return;

    let nextStart = 1;
    if (rs.length) {
      const lastEnd = parseInt(rowElsDisc(rs[rs.length - 1]).end?.value || '0', 10);
      nextStart = Number.isFinite(lastEnd) ? lastEnd + 1 : 1;
    }
    if (nextStart > total) return;

    const clone = base.cloneNode(true);
    const { disc, start, end } = rowElsDisc(clone);

    if (disc) disc.value = '';
    if (start) start.value = String(nextStart);
    if (end) end.value = String(total);

    disciplineList.appendChild(clone);
    refreshDisciplineRanges();
  }

  btnAddDiscipline?.addEventListener('click', (e) => {
    e.preventDefault();
    addOneDiscRow();
  });

  modalEl.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-dp-remove="disc-row"]');
    if (!btn) return;
    e.preventDefault();

    const row = btn.closest('.dp-row');
    if (!row) return;

    if (rowsDisc().length <= 1) return;

    row.remove();
    refreshDisciplineRanges();
    hideToast();
  });

  // =========================
  // SUBMIT
  // =========================
  const form = qs('#createSimuladoForm');

  form?.addEventListener('submit', (e) => {
    hideToast();

    // se áreas estiver marcado, NÃO valida disciplinas, valida áreas
    if (modeInput?.value === 'custom' && chkAreas?.checked) {
      if (!validateAreasOnSubmit()) {
        e.preventDefault();
        e.stopPropagation();
        return;
      }
      // garante que disciplina não vai validar por fora
      setDisabledInside(disciplinesWrap, true);
      return;
    }

    // se não estiver em áreas, mantém ranges coerentes
    refreshDisciplineRanges();
  });

  // =========================
  // INIT
  // =========================
  modalEl.addEventListener('shown.bs.modal', () => {
    hideToast();
    setMode(modeInput?.value || 'official');
    syncCustomVisibility();
    syncDiscVisibility();
    refreshDisciplineRanges();

    if (modeInput?.value === 'custom' && chkAreas?.checked && chkTwoDays?.checked) {
      ensureDay2Structure();
      autoFillAreas();
      buildAreasJson();
    }
  });

  // estado inicial
  hideToast();
  setMode(modeInput?.value || 'official');
  syncCustomVisibility();
  syncDiscVisibility();
  refreshDisciplineRanges();
})();
</script>




