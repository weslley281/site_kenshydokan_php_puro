<?php
$pageTitle = "Atemi Waza (当て身技) - A Arte dos Golpes Traumáticos | Kenshydokan";
$pageDescription = "Estudo profundo sobre Atemi Waza nas artes marciais tradicionais e de contato: a visão de Jigoro Kano, Masutatsu Oyama, Kenwa Mabuni e a integração no Karatê Kenshydokan.";
include "menu.php";
?>

<!-- Estilos Customizados para Design Premium -->
<style>
    .atemi-hero {
        background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(20, 0, 0, 0.9)), url('../arquivos/background.png') center/cover no-repeat;
        padding: 75px 0 60px 0;
        color: white;
        border-bottom: 4px solid #d9232d;
    }

    .master-card {
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-top: 4px solid #d9232d;
    }

    .master-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2.5rem rgba(0, 0, 0, 0.12) !important;
    }

    .master-avatar {
        width: 120px;
        height: 120px;
        object-fit: cover;
        object-position: center top;
        border-radius: 50%;
        border: 3px solid #d9232d;
    }

    .point-badge {
        background-color: #fff5f5;
        border: 1px solid #feb2b2;
        color: #9b2c2c;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 15px;
    }

    .section-title-line {
        position: relative;
        padding-bottom: 12px;
        margin-bottom: 25px;
        font-weight: 800;
    }

    .section-title-line::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background-color: #d9232d;
        border-radius: 2px;
    }

    .text-justify-p {
        font-size: 1.05rem;
        line-height: 1.85;
        color: #374151;
        text-align: justify;
        margin-bottom: 1.4rem;
    }
</style>

<!-- Hero Banner -->
<div class="atemi-hero text-center mb-5">
    <div class="container">
        <span class="badge badge-danger px-3 py-2 rounded-pill font-weight-bold text-uppercase mb-3" style="font-size: 0.75rem; letter-spacing: 1.5px;">
            <i class="fa-solid fa-hand-fist mr-1"></i> Filosofia & Ciência de Combate
        </span>
        <h1 class="display-4 font-weight-bold text-white mb-2">Atemi Waza (当て身技)</h1>
        <p class="lead text-light font-weight-light max-w-700 mx-auto" style="max-width: 800px;">
            A ciência anatômica e biomecânica dos golpes traumáticos a pontos vitais nas artes marciais tradicionais e no combate real.
        </p>
    </div>
</div>

<div class="container mb-5">
    <!-- Bloco Introdutório: A Essência do Atemi -->
    <div class="card border-0 shadow-sm rounded-lg overflow-hidden bg-white mb-5 p-4 p-md-5">
        <div class="row align-items-center">
            <div class="col-lg-8 pr-lg-4">
                <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">Fundamento Marcial</span>
                <h2 class="font-weight-bold text-dark mt-1 mb-4 section-title-line">O Que é o Atemi Waza?</h2>
                <p class="text-justify-p">
                    <strong>Atemi Waza (当て身技)</strong> traduz-se literalmente como <em>"técnicas de golpe no corpo"</em> (onde <em>Ateru</em> significa atingir/acertar com precisão, e <em>Mi</em> representa o corpo humano). Muito além de simples socos ou chutes brutos, o Atemi representa a aplicação cirúrgica de impactos dirigidos a pontos anatômicos vitais e vulneráveis do corpo humano (<em>Kyusho</em> ou <em>Jinko-kyusho</em>).
                </p>
                <p class="text-justify-p">
                    Nas escolas clássicas japonesas (<em>Koryu Jujutsu</em>), os guerreiros samurais entendiam que o confronto não era um duelo desportivo de resistência prolongada, mas uma situação de vida ou morte. Por essa razão, os golpes deveriam gerar incapacitação imediata, quebra de equilíbrio postural (<em>Kuzushi</em>) ou atordoamento neuromuscular que permitisse uma finalização definitiva através de projeção (<em>Nage Waza</em>) ou controle articular e estrangulamento (<em>Ne Waza / Katame Waza</em>).
                </p>
            </div>
            <div class="col-lg-4 text-center mt-4 mt-lg-0">
                <div class="p-3 bg-light rounded shadow-sm border border-danger">
                    <img src="../img/kick-4939431_640.jpg" alt="Atemi Waza em Ação" class="img-fluid rounded mb-3 shadow-sm" style="max-height: 240px; object-fit: cover;">
                    <h6 class="font-weight-bold text-dark mb-1">Impacto e Precisão Anatômica</h6>
                    <small class="text-muted">A união entre biomecânica corporal, foco de impacto (Kime) e anatomia humana.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Seção dos Grandes Mestres e Sua Visão do Atemi -->
    <div class="text-center mb-5">
        <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">Genealogia e Legado</span>
        <h2 class="font-weight-bold text-dark mt-1">A Visão dos Grandes Mestres sobre o Atemi</h2>
        <p class="text-muted font-weight-light mx-auto" style="max-width: 750px;">
            Descubra como os maiores ícones da história marcial conceberam, aperfeiçoaram e preservaram a arte dos golpes traumáticos.
        </p>
    </div>

    <div class="row">
        <!-- Mestre Jigoro Kano -->
        <div class="col-lg-6 mb-4">
            <div class="card master-card h-100 border-0 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center mb-3">
                    <img src="../img/Kano_Jigoro.jpg" alt="Mestre Jigoro Kano" class="master-avatar mr-3 shadow-sm">
                    <div>
                        <span class="badge badge-danger text-uppercase px-2 py-1 small">Fundador do Judô Kodokan</span>
                        <h4 class="font-weight-bold text-dark mb-0 mt-1">Jigoro Kano Sensei</h4>
                        <small class="text-muted">(1860 – 1938)</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-scroll mr-2"></i>O Atemi Oculto no Judô Tradicional</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Poucos praticantes modernos sabem, mas no Judô original idealizado por Kano Shihan, o <strong>Atemi Waza era considerado a técnica mais letal de todas</strong>. Kano advertia enfaticamente: <em>"O Atemi Waza é tão perigoso que não pode ser praticado livremente em Randori desportivo sem risco de lesões graves ou morte"</em>.
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Por esse motivo, Jigoro Kano codificou o Atemi nos prestigiados katas superiores de defesa pessoal: o <strong>Seiryoku Zen'yo Kokumin Taiyoku</strong> (educação física de máxima eficiência) e o lendário <strong>Kime-no-Kata</strong> (Kata da Decisão / Combate Real). Para Kano, um judoca completo jamais dependeria unicamente de pegadas no quimono; o atemi servia para cegar, distrair, debilitar o fôlego e quebrar o equilíbrio do adversário antes da projeção.
                    </p>
                </div>
            </div>
        </div>

        <!-- Mestre Masutatsu Oyama -->
        <div class="col-lg-6 mb-4">
            <div class="card master-card h-100 border-0 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center mb-3">
                    <img src="../img/kata-155283_640.png" alt="Masutatsu Oyama" class="master-avatar mr-3 shadow-sm" style="background-color: #222;">
                    <div>
                        <span class="badge badge-dark text-uppercase px-2 py-1 small" style="background-color: #111;">Criador do Karatê Kyokushin</span>
                        <h4 class="font-weight-bold text-dark mb-0 mt-1">Sosai Masutatsu Oyama</h4>
                        <small class="text-muted">(1923 – 1994)</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-bolt mr-2"></i>A Realidade do Contato Pleno (Ichi Geki)</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Sosai Masutatsu Oyama revolucionou as artes marciais no século XX ao questionar o karatê que não testava a potência real do impacto. Inspirado no princípio do <strong>"Ichi Geki Hissatsu"</strong> (<em>Um golpe, uma vitória conclusiva</em>), Oyama levou o Atemi Waza ao seu patamar extremo de condicionamento físico e mental através do Karatê Kyokushin.
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Oyama comprovou que a eficácia do atemi reside no endurecimento corporal extremo (<em>Tanren</em>), na absorção de impacto, no condicionamento das armas naturais (mão calejada, canelas de ferro e cotovelos cortantes) e na entrega irrestrita de energia corporal através do quadril. Sua abordagem é uma das fontes vitais que inspirou o Karatê de Contato em todo o mundo.
                    </p>
                </div>
            </div>
        </div>

        <!-- Mestre Gichin Funakoshi & Kenwa Mabuni -->
        <div class="col-lg-6 mb-4">
            <div class="card master-card h-100 border-0 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="master-avatar d-flex align-items-center justify-content-center bg-danger text-white mr-3 shadow-sm" style="font-size: 2.2rem; font-weight: bold;">
                        空手
                    </div>
                    <div>
                        <span class="badge badge-secondary text-uppercase px-2 py-1 small">Mestres de Okinawa</span>
                        <h4 class="font-weight-bold text-dark mb-0 mt-1">Gichin Funakoshi & Kenwa Mabuni</h4>
                        <small class="text-muted">Pioneiros do Karatê Tradicional (Shotokan e Shito-ryu)</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-shield-halved mr-2"></i>O Bunkai e os Pontos Vitais Secretos</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Em Okinawa, os golpes traumáticos eram a própria alma do <em>Tode</em> (a mão chinesa/okinawana). Mestres como Kenwa Mabuni possuíam profundo conhecimento do <strong>Bubishi</strong> — manual secular de medicina marcial e pontos vulneráveis. 
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Nos movimentos codificados dos Katas clássicos, cada bloqueio (<em>Uke</em>) carrega internamente um Atemi em contra-ataque a artérias, nervos periféricos ou cavidades articulares. Para esses mestres, o Atemi não é apenas atacar primeiro, mas transformar a defesa em uma arma devastadora simultânea (<em>Sen no Sen</em>).
                    </p>
                </div>
            </div>
        </div>

        <!-- Shihan Jonas Andrade e o Kenshydokan -->
        <div class="col-lg-6 mb-4">
            <div class="card master-card h-100 border-0 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center mb-3">
                    <img src="../img/shihan.jpg" alt="Shihan Jonas Andrade" class="master-avatar mr-3 shadow-sm">
                    <div>
                        <span class="badge badge-danger text-uppercase px-2 py-1 small">Fundador do Kenshydokan</span>
                        <h4 class="font-weight-bold text-dark mb-0 mt-1">Shihan Jonas Andrade</h4>
                        <small class="text-muted">Faixa Coral 7º Dan Ju-Jitsu / 6º Dan Judô / 5º Dan Kyokushin & Kickboxing</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-fire mr-2"></i>O Atemi Waza no Karatê Kenshydokan</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Na metodologia do <strong>Karatê de Contato Kenshydokan</strong>, o Atemi Waza é o primeiro pilar inegociável da tríade marcial (<em>Atemi Waza, Nage Waza e Ne Waza</em>). Unindo a precisão dos pontos vitais do Goju-ryu e Kyokushin com a fluidez contundente do Kickboxing e do Muay Thai, o Kenshydokan ensina a aplicação real e contundente em distância longa, média e curta.
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Para o Instituto Kenshydokan, o lutador deve dominar a transição perfeita: o Atemi abre o caminho do adversário, rompe sua guarda e viabiliza a queda ou a finalização, forjando um praticante preparado para todas as dimensões do combate real.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Seção de Anatomia e Pontos Vitais (Kyusho) -->
    <div class="card border-0 shadow-sm rounded-lg overflow-hidden bg-white mt-4 p-4 p-md-5">
        <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">Ciência Anatômica</span>
        <h2 class="font-weight-bold text-dark mt-1 mb-4 section-title-line">Classificação dos Alvos Vitais (Kyusho)</h2>
        <p class="text-justify-p">
            Os pontos de impacto no Atemi Waza dividem-se anatomicamente de acordo com a vulnerabilidade do organismo humano:
        </p>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="point-badge h-100">
                    <h5 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-head-side-virus mr-2"></i>Jodan (Área Superior)</h5>
                    <ul class="list-unstyled small mb-0" style="line-height: 1.8;">
                        <li><strong>Uto (Glabela/Entre os olhos):</strong> Desorientação visual e trauma craniano.</li>
                        <li><strong>Kasumi (Têmporas):</strong> Abalamento do centro de equilíbrio e perda de consciência.</li>
                        <li><strong>Dokko (Atrás do lóbulo da orelha):</strong> Impacto em nervos cranianos e atordoamento.</li>
                        <li><strong>Hito-naka (Abaixo do nariz):</strong> Rompimento de vasos e dor extrema.</li>
                        <li><strong>Ago (Ponta do queixo):</strong> Rotação rápida do cérebro com nocaute neurogênico imediato.</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-4">
                <div class="point-badge h-100">
                    <h5 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-lungs mr-2"></i>Chudan (Área Média)</h5>
                    <ul class="list-unstyled small mb-0" style="line-height: 1.8;">
                        <li><strong>Suigetsu (Plexo Solar):</strong> Paralisia transitória do diafragma e sufocamento.</li>
                        <li><strong>Inazuma (Fígado / Costelas flutuantes):</strong> Choque vascular e colapso respiratório.</li>
                        <li><strong>Danki (Baço):</strong> Dano visceral severo e incapacitação postural.</li>
                        <li><strong>Kansetsu (Articulações dos membros):</strong> Fratura ou hiperextensão por impacto.</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-4">
                <div class="point-badge h-100">
                    <h5 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-person-walking mr-2"></i>Gedan (Área Inferior)</h5>
                    <ul class="list-unstyled small mb-0" style="line-height: 1.8;">
                        <li><strong>Kinteki (Genitais):</strong> Incapacitação funcional imediata do agressor.</li>
                        <li><strong>Hiza-kansetsu (Joelho):</strong> Ruptura de ligamentos cruzados e perda de apoio.</li>
                        <li><strong>Fukukurahagi (Panturrilha / Nervo fibular):</strong> Desestabilização do passo e perda da base de sustentação.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Chamada para os Três Pilares -->
    <div class="card border-0 shadow-sm rounded-lg bg-light mt-5 p-4 text-center">
        <h4 class="font-weight-bold text-dark mb-2">A Tríade Marcial do Kenshydokan</h4>
        <p class="text-muted mx-auto mb-4" style="max-width: 650px;">
            O Atemi Waza é apenas a primeira parte do combate integral. Explore as técnicas de projeção e solo:
        </p>
        <div class="d-flex justify-content-center flex-wrap" style="gap: 15px;">
            <a href="nage_waza.php" class="btn btn-outline-danger font-weight-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-person-falling mr-1"></i> Ver Nage Waza (Projeções)
            </a>
            <a href="katame_waza.php" class="btn btn-outline-dark font-weight-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-user-lock mr-1"></i> Ver Katame Waza (Solo & Imobilizações)
            </a>
            <a href="katas.php" class="btn btn-danger font-weight-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-shapes mr-1"></i> Ver Formas (Katas)
            </a>
        </div>
    </div>
</div>

<?php include "rodape.php"; ?>
