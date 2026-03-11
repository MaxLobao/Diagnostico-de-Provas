<?php $title = 'Diagnóstico de Provas'; require __DIR__.'/../partials/header.php'; ?>

<style>
.py-5{
  padding-top: 5rem !important;
  padding-bottom: 3rem !important;
}
.mini-brand{
  display:flex;
  align-items:center;
  gap:10px;
  opacity:0;
  transform: translateY(-6px);
  pointer-events:none;
  transition: opacity .35s ease, transform .35s ease;
}
.mini-brand.show{
  opacity:1;
  transform: translateY(0);
  pointer-events:auto;
}
.mini-brand img{
  width: 55px;
  height: 55px;
  border-radius: 10px;
  object-fit: contain;
  background: #fff;
  padding: 4px;
  border: 1px solid rgba(0,0,0,.08);
  box-shadow: 0 10px 24px rgba(0,0,0,.10);
}
.mini-brand span{
  font-weight: 800;
  font-size: .92rem;
  color: #0f172a;
  white-space: nowrap;
}

/* ====== AJUSTE: mini-nav-inner agora é "space-between" ====== */
.mini-nav-inner{
  max-width: 100%;
  padding: 8px 12px;
  display: flex;
  justify-content: space-between; /* antes era center */
  align-items: center;
  gap: 12px;
}

/* ====== HERO com imagem de fundo + overlay ====== */
.hero2{
  position:relative;
  min-height: 100vh;
  display:flex;
  align-items:center;
  overflow:hidden;
  border-bottom: 1px solid rgba(0,0,0,.06);
  transition: opacity .25s ease;
  background: #0b1220; /* fallback */
}

/* imagem da moça estudando */
.hero2::before{
  content:"";
  position:absolute;
  inset:0;
  background-image: url("<?= e(url('public/assets/img/hero-student.jpg')) ?>");
  background-size: cover;
  background-position: center;
  transform: scale(1.02);
  filter: saturate(1.05) contrast(1.05);
}

/* overlay para legibilidade */
.hero2::after{
  content:"";
  position:absolute;
  inset:0;
  background:
    radial-gradient(1200px 600px at 10% 10%, rgba(59,102,253,.35), transparent 60%),
    linear-gradient(180deg, rgba(10,15,30,.70) 0%, rgba(10,15,30,.88) 60%, rgba(10,15,30,.92) 100%);
}

/* garante que conteúdo fique acima do background */
.hero2 > *{
  position: relative;
  z-index: 2;
}

/* painel sobrepondo a imagem */
.hero-overlay{
  background: rgba(255,255,255,.88);
  border: 1px solid rgba(255,255,255,.45);
  backdrop-filter: blur(12px);
  box-shadow: 0 24px 60px rgba(0,0,0,.28);
}

/* logo grande no hero */
.hero-brand{
  display:flex;
  align-items:center;
  gap:12px;
  margin-bottom: 14px;
}
.hero-brand img{
  width: 56px;
  height: 56px;
  border-radius: 16px;
  object-fit: contain;
  background: #fff;
  padding: 8px;
  box-shadow: 0 14px 26px rgba(0,0,0,.16);
}
.hero-brand .t1{
  font-weight: 900;
  color:#0f172a;
  line-height: 1.05;
  margin: 0;
}
.hero-brand .t2{
  margin: 0;
  color:#64748b;
  font-size: .90rem;
  font-weight: 700;
}

/* mantém suas bolhas (orbs), agora com z-index maior que o bg mas abaixo do conteúdo */
.hero-orb, .hero-orb2{
  z-index: 2;
  opacity: .85;
}

  :root{
    --dp-primary: #3b66fd;
    --dp-soft: rgba(59,102,253,.10);
    --dp-border: rgba(0,0,0,.08);
    --dp-shadow: 0 18px 45px rgba(0,0,0,.08);
  }

  html { scroll-behavior:smooth; }

  /* =======================
     MINI NAV (fixa top:0)
     ======================= */
  .mini-nav{
    position: sticky;
    top: 0;
    z-index: 50;
    width: 100%;
    max-width: 100%;
    padding: 0 !important;
    margin: 0 !important;
    background: rgba(255,255,255,.80);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(0,0,0,.06);
  }
  .mini-nav-inner{
    max-width: 100%;
    padding: 8px 12px;
    display: flex;
    justify-content: center;
  }
  .mini-nav .nav{
    background: rgba(255,255,255,.60);
    border: 1px solid var(--dp-border);
    border-radius: 999px;
    padding: 6px;
    box-shadow: 0 10px 25px rgba(0,0,0,.06);
    gap: 6px;
  }
  .mini-nav a{
    padding: .42rem .85rem;
    border-radius: 999px;
    color:#344054;
    font-weight: 700;
    font-size: .92rem;
    text-decoration: none;
    white-space: nowrap;
  }
  .mini-nav a.active{
    background: var(--dp-soft);
    color: var(--dp-primary);
    border:1px solid rgba(59,102,253,.18);
  }

  @media (max-width: 991px){
    .mini-nav{ display:none; } /* mantive escondida no mobile */
  }

  /* =======================
     HERO FULLSCREEN + FADE
     ======================= */
  .hero2{
    position:relative;
    min-height: 100vh;
    display:flex;
    align-items: flex-start;
    background:
      radial-gradient(1200px 600px at 10% 10%, rgba(59,102,253,.20), transparent 60%),
      radial-gradient(1000px 600px at 90% 20%, rgba(59,102,253,.12), transparent 55%),
      linear-gradient(180deg, #f7f9ff 0%, #ffffff 62%);
    border-bottom: 1px solid rgba(0,0,0,.06);
    overflow:hidden;
    transition: opacity .25s ease;
  }

  .hero-orb{
    position:absolute; inset:auto auto -220px -220px;
    width:520px; height:520px; border-radius:50%;
    background: radial-gradient(circle at 30% 30%, rgba(59,102,253,.35), rgba(59,102,253,.08) 55%, transparent 70%);
    filter: blur(2px);
    pointer-events:none;
    animation: floaty 10s ease-in-out infinite;
  }
  .hero-orb2{
    position:absolute; inset: -260px -280px auto auto;
    width:560px; height:560px; border-radius:50%;
    background: radial-gradient(circle at 35% 35%, rgba(59,102,253,.25), rgba(59,102,253,.06) 58%, transparent 72%);
    pointer-events:none;
    animation: floaty 12s ease-in-out infinite reverse;
  }
  @keyframes floaty{
    0%,100%{ transform: translate(0,0); }
    50%{ transform: translate(18px, -16px); }
  }

  .pill{
    display:inline-flex; align-items:center; gap:.5rem;
    padding:.55rem .95rem; border-radius:999px;
    background: var(--dp-soft); color: #2b56ff;
    font-weight:700; font-size:.92rem;
    border:1px solid rgba(59,102,253,.20);
    backdrop-filter: blur(6px);
  }

  .hero-title{ letter-spacing:-.035em; line-height:1.05; }
  .section-title{ letter-spacing:-.02em; }

  .soft-card{
    background:#fff;
    border:1px solid var(--dp-border);
    box-shadow: var(--dp-shadow);
  }

  .icon-bubble{
    width:44px; height:44px; border-radius:16px;
    display:flex; align-items:center; justify-content:center;
    background: var(--dp-soft);
    color: var(--dp-primary);
    border:1px solid rgba(59,102,253,.18);
    flex: 0 0 auto;
  }

  .lift{
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    will-change: transform;
  }
  .lift:hover{
    transform: translateY(-6px);
    border-color: rgba(59,102,253,.25);
    box-shadow: 0 22px 55px rgba(0,0,0,.10);
  }

  /* ---------- Reveal ---------- */
  .reveal{
    opacity:0;
    transform: translateY(16px);
    transition: opacity .55s ease, transform .55s ease;
  }
  .reveal.show{
    opacity:1;
    transform: translateY(0);
  }
  .reveal-delay-1{ transition-delay: .08s; }
  .reveal-delay-2{ transition-delay: .16s; }
  .reveal-delay-3{ transition-delay: .24s; }

  /* ---------- Video ---------- */
  .video-frame{
    aspect-ratio: 16/9;
    width:100%;
    border-radius:24px;
    border:1px solid var(--dp-border);
    overflow:hidden;
    background:#000;
    box-shadow: 0 22px 60px rgba(0,0,0,.12);
  }

  /* ---------- Carousel placeholder ---------- */
  .shot{
    border-radius:22px;
    border:1px solid rgba(0,0,0,.10);
    overflow:hidden;
    background: linear-gradient(180deg, #f3f6ff 0%, #ffffff 100%);
    height: 260px;
    display:flex; align-items:center; justify-content:center;
    color:#6c757d;
  }

  /* =======================
     MOCKUP (PC + Mobile)
     ======================= */
  .device-stage{
    position: relative;
    min-height: 360px;
  }
  .device-desktop{
    width: 100%;
    max-width: 560px;
    margin-left: auto;
    border-radius: 22px;
    border: 1px solid rgba(0,0,0,.10);
    background: #ffffff;
    box-shadow: 0 22px 60px rgba(0,0,0,.10);
    overflow: hidden;
  }
  .device-desktop .bar{
    height: 42px;
    background: linear-gradient(180deg, #f6f7fb 0%, #ffffff 100%);
    border-bottom: 1px solid rgba(0,0,0,.06);
    display:flex;
    align-items:center;
    gap: 8px;
    padding: 0 14px;
  }
  .dot{ width:10px; height:10px; border-radius:50%; background: rgba(0,0,0,.12); }
  .device-desktop .screen{
    height: 280px;
    background:
      radial-gradient(400px 160px at 20% 20%, rgba(59,102,253,.14), transparent 60%),
      radial-gradient(360px 160px at 80% 60%, rgba(59,102,253,.10), transparent 60%),
      linear-gradient(180deg, #ffffff 0%, #f8faff 100%);
    padding: 18px;
  }
  .fake-card{
    border: 1px solid rgba(0,0,0,.08);
    border-radius: 18px;
    background: #fff;
    padding: 14px;
    box-shadow: 0 10px 28px rgba(0,0,0,.06);
  }
  .fake-line{ height: 12px; border-radius: 999px; background: rgba(0,0,0,.08); }
  .fake-line.sm{ height: 10px; width: 65%; }
  .fake-line.xs{ height: 10px; width: 45%; }
  .fake-chip{
    display:inline-flex;
    border-radius: 999px;
    padding: 6px 10px;
    font-size: .78rem;
    font-weight: 700;
    background: rgba(59,102,253,.12);
    color: #2b56ff;
    border:1px solid rgba(59,102,253,.18);
  }

  .device-mobile{
    position:absolute;
    left: 0;
    bottom: -6px;
    width: 180px;
    height: 340px;
    border-radius: 34px;
    border: 1px solid rgba(0,0,0,.12);
    background: #fff;
    box-shadow: 0 22px 60px rgba(0,0,0,.12);
    overflow: hidden;
    transform: translateX(10px);
  }
  .device-mobile .top{
    height: 44px;
    background: linear-gradient(180deg, #f6f7fb 0%, #ffffff 100%);
    border-bottom: 1px solid rgba(0,0,0,.06);
    display:flex;
    align-items:center;
    justify-content:center;
    position: relative;
  }
  .device-mobile .notch{
    width: 78px;
    height: 18px;
    border-radius: 999px;
    background: rgba(0,0,0,.10);
  }
  .device-mobile .screen{
    height: calc(100% - 44px);
    background:
      radial-gradient(220px 140px at 50% 20%, rgba(59,102,253,.16), transparent 60%),
      linear-gradient(180deg, #ffffff 0%, #f8faff 100%);
    padding: 12px;
  }

  @media (max-width: 991px){
    .rounded-5{
      align-items: center !important;
      display: flex;
      flex-direction: column;
    }
    .device-stage{ min-height: 520px; }
    .device-mobile{
      position: relative;
      left: auto;
      bottom: auto;
      margin-top: 14px;
      transform: none;
      width: 100%;
      max-width: 320px;
      height: 440px;
    }
    .device-desktop{ max-width: 100%; }
  }
</style>

<!-- MINI NAV FIXA NO TOPO -->
<div class="mini-nav">
  <div class="mini-nav-inner">

    <!-- fica invisível no começo, aparece quando chegar no #video -->
    <div class="mini-brand" id="miniBrand">
      <img src="../assets/img/logo.png" width="120" height="40" alt="Diagnóstico">
    </div>

    <!-- mantém sua navegação -->
    <div class="nav justify-content-center">
      <a href="#metodo" data-spy="sec">Método</a>
      <a href="#demo" data-spy="sec">Como funciona</a>
      <a href="#comparacao" data-spy="sec">Evolução</a>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-center reveal reveal-delay-3">
      <a href="<?= e(url('auth')) ?>" class="btn btn-primary btn-lg rounded-pill px-4 lift" style="color:#fff !important;">
        <span class="material-icons align-middle me-1">login</span>
        Login
      </a>
      <a href="<?= e(url('auth', ['tab'=>'register'])) ?>" class="btn btn-outline-primary btn-lg rounded-pill px-4 lift" style="background:#fff !important; color:#0d6efd !important;">
        <span class="material-icons align-middle me-1">person_add</span>
        Cadastre-se
      </a>      
    </div>
  </div>
</div>

<header class="hero2" id="hero">
  <div class="hero-orb"></div>
  <div class="hero-orb2"></div>

  <div class="container">
    <div class="row align-items-center g-4" style="padding: 25px;">
      <div class="col-12 col-lg-7">

  <!-- painel sobreposto à imagem -->
  <div class="rounded-5 p-4">

    <!-- logo do diagnóstico -->
    <div >
      <img src="../assets/img/logo-bgwhite.png" style="max-width: 350px;">
    </div>

    <h1 class="display-5 fw-bold mb-3 hero-title reveal reveal-delay-1" style="color:#fff;">
      Errar é parte do processo!
      Persistir no erro é falta de Diagnóstico.
      
    </h1>

    <p class="lead text-secondary mb-4 reveal reveal-delay-2" style=" color: #fff !important;">
      Mude o patamar do seu estudo e pare de perder tempo com o que não te aprova</b>, 
    </p>

  </div>
</div>


  <div class="col-12 col-lg-5">
    <div class="col-12 reveal reveal-delay-1 show">
      <div class="device-stage" style="margin-top: -40px;">
          <div class="device-desktop lift">
            <div class="bar">
              <span class="dot"></span><span class="dot"></span><span class="dot"></span>
              <span class="ms-2 small text-secondary">diagnostico-de-provas.app</span>
            </div>
            <img src="../assets/img/desktop-ex.png" style="width: 100%;" alt="Diagnóstico">
          </div>

          <div class="device-mobile lift" style="top: 100px;">
            <div class="top"><div class="notch"></div></div>
            <img src="../assets/img/mobile-ex.png" style="width: 100%;" alt="Diagnóstico">
          </div>

        </div>
      </div>
      </div>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-center reveal reveal-delay-3">
      <a href="<?= e(url('auth')) ?>" class="btn btn-primary btn-lg rounded-pill px-4 lift">
        <span class="material-icons align-middle me-1">login</span>
        Login
      </a>
      <a href="<?= e(url('auth', ['tab'=>'register'])) ?>" class="btn btn-outline-primary btn-lg rounded-pill px-4 lift" style="background:#fff !important; color:#0d6efd !important;">
        <span class="material-icons align-middle me-1">person_add</span>
        Cadastre-se
      </a>

      <a href="#video" class="btn btn-link text-decoration-none ms-lg-2"style="color: #fff;">
        Quero entender como funciona
        <span class="material-icons align-middle" style="font-size:18px;">south</span>
      </a>
    </div>
  </div>
</header>

<!-- 2) Seção do vídeo -->
<section class="py-5" id="video">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-12 col-lg-6 reveal">
        <h2 class="h3 fw-bold section-title mb-2">
          Por que só corrigir o gabarito não faz você evoluir — e como o Diagnóstico de Provas resolve isso
        </h2>
        <p class="text-secondary mb-4">
          Neste vídeo, você entende como o app transforma seus erros em decisões claras de estudo.
        </p>

        <div class="d-flex flex-wrap gap-2">
          <a href="#funciona" class="btn btn-primary rounded-pill px-4 lift">
            <span class="material-icons align-middle me-1">play_circle</span>
            Ver como funciona
          </a>
          <a href="<?= e(url('auth', ['tab'=>'register'])) ?>" class="btn btn-outline-primary rounded-pill px-4 lift">
            Começar agora
          </a>
        </div>

        <div class="small text-secondary mt-3">
          *Troque o `src` do iframe pelo embed do YouTube quando tiver o vídeo.
        </div>
      </div>

      <div class="col-12 col-lg-6 reveal reveal-delay-1">
        <div class="video-frame lift">
          <iframe
            src=""
            title="Vídeo explicativo"
            style="width:100%;height:100%;border:0;"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen
          ></iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3) Introdução ao método -->
<section class="py-5 bg-light" id="metodo">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-12 col-lg-6 reveal">
        <h2 class="h3 fw-bold section-title mb-2">
          Todo erro é um sintoma.<br>
          E todo sintoma precisa de diagnóstico — não de achismo.
        </h2>
        <p class="text-secondary mb-0">
          O Diagnóstico de Provas nasce da ideia de que errar não é o problema.
          O problema é não entender <b>por que</b> se erra.
          O Método Clínico analisa cada erro (e acerto por chute) como um sinal, identifica sua causa e aponta o caminho correto de correção.
          <br><br>
          <b>Erros diferentes exigem estratégias diferentes.</b>
        </p>
      </div>

      <div class="col-12 col-lg-6 reveal reveal-delay-1">
        <div class="soft-card rounded-5 p-4 lift">
          <div class="d-flex gap-3 mb-3">
            <div class="icon-bubble"><span class="material-icons">fact_check</span></div>
            <div>
              <div class="fw-semibold">Dois marcadores opcionais</div>
              <div class="text-secondary small">
                “Erro” e “Acerto por chute”. Se nenhum estiver marcado, conta como acerto consciente.
              </div>
            </div>
          </div>
          <div class="d-flex gap-3 mb-3">
            <div class="icon-bubble"><span class="material-icons">category</span></div>
            <div>
              <div class="fw-semibold">Categorização obrigatória</div>
              <div class="text-secondary small">
                Disciplina + Assunto + Motivo. Isso vira diagnóstico de verdade.
              </div>
            </div>
          </div>
          <div class="d-flex gap-3">
            <div class="icon-bubble"><span class="material-icons">auto_graph</span></div>
            <div>
              <div class="fw-semibold">Radar que prioriza estudo</div>
              <div class="text-secondary small">
                Não é só porcentagem — é “o que estudar primeiro pra melhorar mais rápido”.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4) Como funciona + MOCKUP -->
<section class="py-5" id="funciona">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-12 col-lg-6 reveal">
        <h2 class="h3 fw-bold section-title mb-4">Como o método funciona</h2>

        <div class="soft-card rounded-4 p-4 lift mb-3">
          <div class="d-flex align-items-center gap-2 mb-2">
            <div class="icon-bubble"><span class="material-icons">edit_note</span></div>
            <div class="fw-semibold">1) Análise do erro</div>
          </div>
          <div class="text-secondary">
            O aluno marca as questões erradas — ou acertadas por chute — e identifica o motivo real do erro.
          </div>
        </div>

        <div class="soft-card rounded-4 p-4 lift mb-3">
          <div class="d-flex align-items-center gap-2 mb-2">
            <div class="icon-bubble"><span class="material-icons">radar</span></div>
            <div class="fw-semibold">2) Diagnóstico e Radar</div>
          </div>
          <div class="text-secondary">
            O sistema cruza motivo, disciplina e assunto e mostra o que estudar primeiro, depois e por último.
          </div>
        </div>

        <div class="soft-card rounded-4 p-4 lift">
          <div class="d-flex align-items-center gap-2 mb-2">
            <div class="icon-bubble"><span class="material-icons">insights</span></div>
            <div class="fw-semibold">3) Orientação e Evolução</div>
          </div>
          <div class="text-secondary">
            Você acompanha a evolução por disciplina/área ao longo do tempo e ajusta sua estratégia.
          </div>
        </div>
      </div>

      <!-- IMAGEM GENÉRICA DESKTOP + MOBILE -->
      <div class="col-12 col-lg-6 reveal reveal-delay-1">
        <div class="device-stage">
          <div class="device-desktop lift">
            <div class="bar">
              <span class="dot"></span><span class="dot"></span><span class="dot"></span>
              <span class="ms-2 small text-secondary">diagnostico-de-provas.app</span>
            </div>
              <img src="../assets/img/desktop-ex.png" style="width: 100%;" alt="Diagnóstico">
          </div>

          <div class="device-mobile lift">
            <div class="top"><div class="notch"></div></div>
            <div class="screen">
              <div class="fake-card" style="padding:12px;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div class="fake-line sm"></div>
                </div>
                <div class="fake-line mb-2"></div>
                <div class="fake-line xs mb-3"></div>
                <div class="fake-card" style="padding:10px;">
                  <div class="fake-line sm"></div>
                </div>
              </div>
              <div class="mt-3 small text-secondary">
                Preview genérico (mobile + desktop)
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5) Demonstração (mantive simples) -->
<section class="py-5 bg-light" id="demo">
  <div class="container gap-8">
    <div id="demoCarousel" class="carousel slide reveal reveal-delay-1" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="shot lift">
            <div class="text-center px-3">
              <div class="fw-semibold">Cadastro rápido de simulados</div>
              <div class="small">Substitua por imagem</div>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="shot lift">
            <div class="text-center px-3">
              <div class="fw-semibold">Classificação dos erros</div>
              <div class="small">Substitua por imagem</div>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="shot lift">
            <div class="text-center px-3">
              <div class="fw-semibold">Visualização de prioridades</div>
              <div class="small">Substitua por imagem</div>
            </div>
          </div>
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#demoCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#demoCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Próximo</span>
      </button>
    </div>
    <div class="d-flex align-items-center justify-center flex-wrap gap-2 mt-3 mb-3 reveal">
      <a href="<?= e(url('auth', ['tab'=>'register'])) ?>" class="btn btn-primary rounded-pill px-4 lift">
        Comece agora
      </a>
    </div>
  </div>
</section>

<!-- 6) Comparação -->
<section class="py-5" id="comparacao">
  <div class="container">

    <h2 class="h3 fw-bold section-title mb-4 reveal" STYLE="TEXT-ALIGN: CENTER;">
      Por que usar o Diagnóstico de Provas?
    </h2>

    <div class="comparison-table reveal reveal-delay-1">

      <!-- Cabeçalho -->
      <div class="comparison-header">
        <div></div>
        <div class="col-school">
          <span>Correção Tradicional</span>
        </div>
        <div class="col-tribo">
          <span>Diagnóstico de Provas</span>
        </div>
      </div>

      <!-- Linha -->
      <div class="comparison-row">
        <div class="label">Análise</div>
        <div class="bad">❌ Só vê o que errou</div>
        <div class="good">✔ Entende o motivo do erro</div>
      </div>

      <div class="comparison-row">
        <div class="label">Prioridade</div>
        <div class="bad">❌ Estuda no escuro</div>
        <div class="good">✔ Sabe exatamente o que revisar primeiro</div>
      </div>

      <div class="comparison-row">
        <div class="label">Aprendizado</div>
        <div class="bad">❌ Repete erros</div>
        <div class="good">✔ Corrige a causa do erro</div>
      </div>

      <div class="comparison-row">
        <div class="label">Tempo</div>
        <div class="bad">❌ Perde tempo com conteúdos dominados</div>
        <div class="good">✔ Foco nos pontos críticos</div>
      </div>

      <div class="comparison-row">
        <div class="label">Evolução</div>
        <div class="bad">❌ Evolução lenta e incerta</div>
        <div class="good">✔ Evolução estratégica e contínua</div>
      </div>

      <!-- Objetivo final -->
      <div class="comparison-footer">
        <div class="label">Resultado</div>
        <div class="bad-footer">
          Apenas corrigir provas
        </div>
        <div class="good-footer">
          Desenvolver a habilidade de evoluir em cada simulado
        </div>
      </div>

    </div>

  </div>
</section>

<section class="py-5 bg-light" id="faq">
  <div class="container">

    <div class="text-center mb-4 reveal">
      <h2 class="h3 fw-bold section-title mb-2">
        Perguntas Frequentes
      </h2>
      <p class="text-secondary">
        Tire suas dúvidas sobre o funcionamento do Diagnóstico de Provas
      </p>
    </div>

    <div class="accordion reveal reveal-delay-1" id="faqAccordion">

      <!-- 1 -->
      <div class="accordion-item soft-card rounded-4 mb-3">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" data-bs-toggle="collapse" data-bs-target="#faq1">
            O que exatamente o Diagnóstico de Provas faz?
          </button>
        </h2>
        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary">
            O aplicativo analisa seus simulados para identificar padrões de erro e priorizar o que você precisa estudar.
            Em vez de apenas corrigir o gabarito, ele transforma seus erros em informações estratégicas de estudo.
          </div>
        </div>
      </div>

      <!-- 2 -->
      <div class="accordion-item soft-card rounded-4 mb-3">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" data-bs-toggle="collapse" data-bs-target="#faq2">
            Preciso marcar todas as questões manualmente?
          </button>
        </h2>
        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary">
            Não. Você marca apenas se a questão foi erro ou acerto por chute. 
            Depois classifica o motivo do erro e o assunto. O processo leva poucos segundos por questão.
          </div>
        </div>
      </div>

      <!-- 3 -->
      <div class="accordion-item soft-card rounded-4 mb-3">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" data-bs-toggle="collapse" data-bs-target="#faq3">
            O sistema funciona no celular?
          </button>
        </h2>
        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary">
            Sim. O Diagnóstico de Provas foi desenvolvido para funcionar tanto em desktop quanto em dispositivos móveis,
            permitindo que você analise seus simulados de qualquer lugar.
          </div>
        </div>
      </div>

      <!-- 4 -->
      <div class="accordion-item soft-card rounded-4 mb-3">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" data-bs-toggle="collapse" data-bs-target="#faq4">
            O que significa "acerto por chute"?
          </button>
        </h2>
        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary">
            É quando você acerta a questão, mas não tinha segurança no raciocínio. 
            O sistema considera esses casos para identificar fragilidades no conhecimento.
          </div>
        </div>
      </div>

      <!-- 5 -->
      <div class="accordion-item soft-card rounded-4 mb-3">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" data-bs-toggle="collapse" data-bs-target="#faq5">
            Como o radar de prioridades funciona?
          </button>
        </h2>
        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary">
            O radar cruza os dados de erro, assunto e motivo do erro para identificar quais conteúdos têm maior impacto na sua evolução.
            Assim você sabe exatamente o que revisar primeiro.
          </div>
        </div>
      </div>

      <!-- 6 -->
      <div class="accordion-item soft-card rounded-4 mb-3">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" data-bs-toggle="collapse" data-bs-target="#faq6">
            O sistema substitui meu método de estudo?
          </button>
        </h2>
        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary">
            Não. O Diagnóstico de Provas complementa seu método de estudo. 
            Ele serve para orientar sua revisão e tornar sua estratégia mais eficiente.
          </div>
        </div>
      </div>

      <!-- 7 -->
      <div class="accordion-item soft-card rounded-4 mb-3">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" data-bs-toggle="collapse" data-bs-target="#faq7">
            Posso usar para qualquer tipo de prova?
          </button>
        </h2>
        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary">
            Sim. O método funciona para concursos, vestibulares e exames acadêmicos, pois analisa o padrão dos erros independentemente da prova.
          </div>
        </div>
      </div>

      <!-- 8 -->
      <div class="accordion-item soft-card rounded-4 mb-3">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" data-bs-toggle="collapse" data-bs-target="#faq8">
            Preciso registrar todos os simulados?
          </button>
        </h2>
        <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary">
            Quanto mais simulados você registrar, mais preciso será o diagnóstico. 
            Porém mesmo poucos registros já ajudam a identificar padrões de erro.
          </div>
        </div>
      </div>

      <!-- 9 -->
      <div class="accordion-item soft-card rounded-4 mb-3">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" data-bs-toggle="collapse" data-bs-target="#faq9">
            O método realmente ajuda a melhorar desempenho?
          </button>
        </h2>
        <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary">
            Sim. Ao entender a causa dos erros e priorizar revisões estratégicas,
            você evita repetir falhas e evolui de forma consistente ao longo dos simulados.
          </div>
        </div>
      </div>

      <!-- 10 -->
      <div class="accordion-item soft-card rounded-4">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" data-bs-toggle="collapse" data-bs-target="#faq10">
            O Diagnóstico de Provas é gratuito?
          </button>
        </h2>
        <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary">
            A versão inicial é gratuita para que você possa experimentar o método. 
            Futuramente haverá planos com recursos avançados de análise e relatórios.
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 8) Valores -->
<section class="py-5" id="valores">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3 reveal">
      <div>
        <h2 class="h3 fw-bold section-title mb-1">Valores</h2>
        <div class="text-secondary">Escolha um caminho e comece hoje.</div>
      </div>
      <a href="<?= e(url('auth', ['tab'=>'register'])) ?>" class="btn btn-primary rounded-pill px-4 lift">
        Criar conta
      </a>
    </div>

    <div class="row g-3">
      <div class="col-12 col-lg-4 reveal">
        <div class="soft-card rounded-4 p-4 h-100 lift">
          <div class="fw-semibold mb-1">Grátis (protótipo)</div>
          <div class="text-secondary small mb-3">Para testar o método e evoluir com seus simulados.</div>
          <ul class="text-secondary mb-0">
            <li>Caderno com marcação de erro/chute</li>
            <li>Radar de prioridades básico</li>
            <li>Evolução por simulados</li>
          </ul>
        </div>
      </div>

      <div class="col-12 col-lg-4 reveal reveal-delay-1">
        <div class="soft-card rounded-4 p-4 h-100 lift">
          <div class="fw-semibold mb-1">Plano Pro (em breve)</div>
          <div class="text-secondary small mb-3">Radar avançado por assunto + motivo.</div>
          <ul class="text-secondary mb-0">
            <li>Recomendações de revisão por prioridade</li>
            <li>Relatórios por disciplina/área</li>
            <li>Insights de padrão de erro</li>
          </ul>
        </div>
      </div>

      <div class="col-12 col-lg-4 reveal reveal-delay-2">
        <div class="soft-card rounded-4 p-4 h-100 lift">
          <div class="fw-semibold mb-1">Mentoria/Grupo (opcional)</div>
          <div class="text-secondary small mb-3">Para quem quer acompanhamento e consistência.</div>
          <ul class="text-secondary mb-0">
            <li>Rotina de simulados + revisão</li>
            <li>Checklist semanal de execução</li>
            <li>Ajustes de estratégia</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="text-center mt-4 reveal">
      <a href="<?= e(url('auth')) ?>" class="btn btn-outline-primary rounded-pill px-4 lift">
        <span class="material-icons align-middle me-1">login</span>
        Já tenho conta
      </a>
    </div>
  </div>
</section>

<script>
/**
 * 1) Reveal animations (fade/slide) ao rolar
 * 2) Mini-nav ativa por seção (desktop)
 * 3) HERO some em fade ao scroll (fullscreen)
 */
(() => {
  // reveal
  const els = document.querySelectorAll('.reveal');
  const io = new IntersectionObserver((entries) => {
    entries.forEach((en) => {
      if (en.isIntersecting) en.target.classList.add('show');
    });
  }, { threshold: 0.12 });
  els.forEach(el => io.observe(el));

  // nav spy
  const navLinks = Array.from(document.querySelectorAll('[data-spy="sec"]'));
  const sections = navLinks
    .map(a => document.querySelector(a.getAttribute('href')))
    .filter(Boolean);

  const spy = new IntersectionObserver((entries) => {
    entries.forEach(en => {
      if (!en.isIntersecting) return;
      const id = '#' + en.target.id;
      navLinks.forEach(a => a.classList.toggle('active', a.getAttribute('href') === id));
    });
  }, { threshold: 0.35 });

  sections.forEach(sec => spy.observe(sec));

  // hero fade out
  const hero = document.getElementById('hero');
  function handleHeroFade(){
    if (!hero) return;
    const h = hero.offsetHeight || window.innerHeight;
    const y = window.scrollY || 0;

    // quando rolar até ~60% do hero, começa sumir
    const start = h * 0.15;
    const end   = h * 0.75;

    let t = (y - start) / (end - start);
    t = Math.max(0, Math.min(1, t));

    // opacidade vai de 1 -> 0
    hero.style.opacity = String(1 - t);
  }
  window.addEventListener('scroll', handleHeroFade, { passive:true });
  window.addEventListener('resize', handleHeroFade);
  handleHeroFade();
})();

  // mini brand aparece quando #video entrar na tela
 // mini brand aparece em todas as sections, menos no header (#hero)
  const miniBrand = document.getElementById('miniBrand');
  const hero = document.getElementById('hero');

  if (miniBrand && hero) {
    const obs = new IntersectionObserver((entries) => {
      const en = entries[0];
      if (!en) return;

      // Se o HERO está visível, esconda a logo
      if (en.isIntersecting) miniBrand.classList.remove('show');
      else miniBrand.classList.add('show');

    }, { threshold: 0.10 });

    obs.observe(hero);
  }

</script>

<style>
/* ===== COMPARAÇÃO ===== */

.comparison-table{
  border-radius:16px;
  overflow:hidden;
  border:1px solid rgba(0,0,0,.08);
}

/* header */

.comparison-header{
  display:grid;
  grid-template-columns: 1fr 1.2fr 1.2fr;
}

.comparison-header div{
  padding:16px;
  font-weight:700;
  text-align:center;
}

.col-school{
  background:#de0101;
  color:#fff;
}

.col-tribo{
  background:#0d6efd;
  color:#fff;
}

/* rows */

.comparison-row{
  display:grid;
  grid-template-columns: 1fr 1.2fr 1.2fr;
  border-top:1px solid rgba(0,0,0,.06);
}

.comparison-row div{
  padding:14px 16px;
}

.label{
  font-weight:600;
  background:#fafafa;
}

.bad{
  color:#de0101;
  background:bisque;
}

.good{
    color: cadetblue;
    background: #fff;
}

/* footer */

.comparison-footer{
  display:grid;
  grid-template-columns: 1fr 1.2fr 1.2fr;
  border-top:1px solid rgba(0,0,0,.06);
}

.comparison-footer > div{
  padding:16px;
  display:flex;
  align-items:center;
  min-height:100%;
}

.comparison-footer .label{
  background:#fafafa;
  font-weight:600;
  justify-content:flex-start;
}

.bad-footer{
  background:#de0101;
  font-weight:600;
  color:#fff;
  justify-content:center;
  text-align:center;
}

.good-footer{
  color: #fff;
  background: cadetblue;
  font-weight:700;
  justify-content:center;
  text-align:center;
}

/* mobile */

@media(max-width:991px){

  .comparison-header,
  .comparison-row,
  .comparison-footer{
    grid-template-columns:1fr;
  }

  .col-school,
  .col-tribo{
    text-align:left;
  }

}

</style>

<?php require __DIR__.'/../partials/footer.php'; ?>
