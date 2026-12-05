<?php
$pageTitle = "Ne Waza & Katame Waza (寝技 / 固技) - A Arte do Combate no Solo | Kenshydokan";
$pageDescription = "O universo do combate no solo: a tradição de Jigoro Kano e o Kosen Judô, Mitsuyo Maeda, a revolução das alavancas de Hélio Gracie e a aplicação no Karatê Kenshydokan.";
include "menu.php";
?>

<!-- Estilos Customizados para Design Premium -->
<style>
    .newaza-hero {
        background: linear-gradient(rgba(0, 0, 0, 0.83), rgba(20, 0, 0, 0.93)), url('../arquivos/background.png') center/cover no-repeat;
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

    .category-box {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid #edf2f7;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        padding: 24px;
        height: 100%;
        transition: all 0.3s ease;
    }

    .category-box:hover {
        border-color: #d9232d;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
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
<div class="newaza-hero text-center mb-5">
    <div class="container">
        <span class="badge badge-danger px-3 py-2 rounded-pill font-weight-bold text-uppercase mb-3" style="font-size: 0.75rem; letter-spacing: 1.5px;">
            <i class="fa-solid fa-user-lock mr-1"></i> Terceiro Pilar do Kenshydokan
        </span>
        <h1 class="display-4 font-weight-bold text-white mb-2">Ne Waza & Katame Waza (寝技 / 固技)</h1>
        <p class="lead text-light font-weight-light mx-auto" style="max-width: 820px;">
            A ciência de anular o peso e a força no solo através do controle postural, estrangulamentos, torções articulares e alavancas biomecânicas.
        </p>
    </div>
</div>

<div class="container mb-5">
    <!-- Bloco Introdutório: A Importância da Luta no Chão -->
    <div class="card border-0 shadow-sm rounded-lg overflow-hidden bg-white mb-5 p-4 p-md-5">
        <div class="row align-items-center">
            <div class="col-lg-8 pr-lg-4">
                <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">Domínio Territorial</span>
                <h2 class="font-weight-bold text-dark mt-1 mb-4 section-title-line">Onde a Força Bruta Perde o Poder</h2>
                <p class="text-justify-p">
                    Estatísticas de segurança pública, artes marciais mistas e combates reais demonstram que uma parcela esmagadora dos confrontos físicos termina no solo. Quem não domina a luta no chão encontra-se completamente indefeso, mesmo que seja um excelente golpeador em pé.
                </p>
                <p class="text-justify-p">
                    O <strong>Ne Waza (寝技)</strong> abrange toda a movimentação, raspagens, passagens de guarda, transições e estratégias de domínio no plano horizontal. Já o <strong>Katame Waza (固技)</strong> compreende as técnicas de submissão e controle definitivo que encerram a luta: as imobilizações (<em>Osaekomi-waza</em>), os estrangulamentos vasculares e respiratórios (<em>Shime-waza</em>) e as chaves de articulação (<em>Kansetsu-waza</em>).
                </p>
            </div>
            <div class="col-lg-4 text-center mt-4 mt-lg-0">
                <div class="p-3 bg-light rounded shadow-sm border border-danger">
                    <img src="../img/jiu-jitsu-2184597_640.jpg" alt="Luta no Solo" class="img-fluid rounded mb-3 shadow-sm" style="max-height: 230px; object-fit: cover;">
                    <h6 class="font-weight-bold text-dark mb-1">Geometria e Alavancas Humanas</h6>
                    <small class="text-muted">A capacidade de forçar a desistência de um agressor maior sem necessidade de trocação aberta.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- As Três Armas do Katame Waza -->
    <div class="mb-5">
        <div class="text-center mb-5">
            <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">Mecanismos de Finalização</span>
            <h2 class="font-weight-bold text-dark mt-1">Os Três Ramos Técnicos do Katame Waza</h2>
            <p class="text-muted font-weight-light mx-auto" style="max-width: 720px;">
                Da pressão postural à interrupção do fluxo cerebral: a engrenagem anatômica da submissão no chão.
            </p>
        </div>

        <div class="row">
            <!-- Osaekomi-waza -->
            <div class="col-md-4 mb-4">
                <div class="category-box">
                    <div class="text-center mb-3">
                        <img src="../img/jiu-jitsu-2184597_640.jpg" alt="Osaekomi-waza" class="img-fluid rounded shadow-sm mb-3" style="height: 150px; width: 100%; object-fit: cover;">
                        <span class="badge badge-danger text-uppercase px-3 py-1 font-weight-bold">Controle</span>
                        <h4 class="font-weight-bold text-dark mt-2 mb-1">Osaekomi Waza (押込技)</h4>
                        <small class="text-danger font-weight-bold">Imobilizações e Domínio</small>
                    </div>
                    <p class="small text-muted text-justify mb-0" style="line-height: 1.7;">
                        Técnicas destinadas a prender o tronco e as escápulas do oponente contra o solo, anulando seus quadris e ombros. Dominando a base adversária com técnicas como <em>Kesa Gatame</em>, <em>Yoko Shiho Gatame</em> e <em>Kami Shiho Gatame</em>, neutraliza-se o perigo de contra-ataques e abre-se espaço para golpes traumáticos ou finalizações.
                    </p>
                </div>
            </div>

            <!-- Shime-waza -->
            <div class="col-md-4 mb-4">
                <div class="category-box">
                    <div class="text-center mb-3">
                        <img src="../arquivos/estrangulamento.jpg" alt="Shime-waza" class="img-fluid rounded shadow-sm mb-3" style="height: 150px; width: 100%; object-fit: cover;">
                        <span class="badge badge-dark text-uppercase px-3 py-1 font-weight-bold" style="background-color: #222;">Asfixia</span>
                        <h4 class="font-weight-bold text-dark mt-2 mb-1">Shime Waza (絞技)</h4>
                        <small class="text-dark font-weight-bold">Estrangulamentos Sanguíneos & Aéreos</small>
                    </div>
                    <p class="small text-muted text-justify mb-0" style="line-height: 1.7;">
                        Considerado o golpe mais eficiente contra adversários sob efeito de adrenalina ou substâncias, pois independe de tolerância à dor. Ao comprimir suavemente as artérias carótidas, o fluxo de oxigênio ao cérebro é reduzido, provocando desmaio sereno em poucos segundos com técnicas como <em>Hadaka Jime</em> (Mata-Leão) e <em>Sankaku Jime</em> (Triângulo).
                    </p>
                </div>
            </div>

            <!-- Kansetsu-waza -->
            <div class="col-md-4 mb-4">
                <div class="category-box">
                    <div class="text-center mb-3">
                        <img src="../arquivos/articulacao.jpg" alt="Kansetsu-waza" class="img-fluid rounded shadow-sm mb-3" style="height: 150px; width: 100%; object-fit: cover;">
                        <span class="badge badge-danger text-uppercase px-3 py-1 font-weight-bold">Submissão</span>
                        <h4 class="font-weight-bold text-dark mt-2 mb-1">Kansetsu Waza (関節技)</h4>
                        <small class="text-danger font-weight-bold">Chaves de Articulação</small>
                    </div>
                    <p class="small text-muted text-justify mb-0" style="line-height: 1.7;">
                        Aplicação cirúrgica de alavancas para forçar a hiperextensão ou torção articular além da amplitude fisiológica normal. Focadas primariamente no cotovelo, ombro e punhos (como o <em>Juji Gatame</em> / Armlock e o <em>Ude Garami</em> / Kimura), obrigam a desistência imediata sob pena de rompimento de ligamentos e cápsulas articulares.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Os Grandes Mestres do Combate no Solo -->
    <div class="text-center mb-5">
        <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">Mestres e Linhagens</span>
        <h2 class="font-weight-bold text-dark mt-1">Os Grandes Mestres da Luta no Solo</h2>
        <p class="text-muted font-weight-light mx-auto" style="max-width: 750px;">
            A história da evolução do Ne Waza: do Japão Imperial feudal à consagração do Jiu-Jitsu Brasileiro que mudou as artes marciais para sempre.
        </p>
    </div>

    <div class="row">
        <!-- Jigoro Kano & O Kosen Judô -->
        <div class="col-lg-6 mb-4">
            <div class="card master-card h-100 border-0 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center mb-3">
                    <img src="../img/Kano_Jigoro.jpg" alt="Jigoro Kano Sensei" class="master-avatar mr-3 shadow-sm">
                    <div>
                        <span class="badge badge-danger text-uppercase px-2 py-1 small">A Origem e a Tradição Kosen</span>
                        <h4 class="font-weight-bold text-dark mb-0 mt-1">Jigoro Kano & O Kosen Judô</h4>
                        <small class="text-muted">A sistematização do Katame-no-Kata</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-graduation-cap mr-2"></i>A Ciência do Solo Codificada</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Ao fundar o Judô Kodokan, Jigoro Kano organizou de forma metódica as finalizações no célebre <strong>Katame-no-Kata</strong> (as 15 técnicas mestras de imobilização, estrangulamento e chave). No entanto, foi nas universidades e colégios técnicos japoneses que floresceu o movimento do <strong>Kosen Judô</strong> (高專柔道), liderado por mestres como Hajime Isogai e Tsunetane Oda.
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        O Kosen focou quase que exclusivamente na luta de chão, desenvolvendo raspagens, guardas ativas (inclusive guarda fechada e aberta), ataques ao pescoço e transições que permitiam a estudantes de menor porte vencer os campeões mais pesados da Kodokan central. Esse manancial técnico serviu de alicerce para todas as artes de solo modernas.
                    </p>
                </div>
            </div>
        </div>

        <!-- Mitsuyo Maeda (Conde Koma) -->
        <div class="col-lg-6 mb-4">
            <div class="card master-card h-100 border-0 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="master-avatar d-flex align-items-center justify-content-center bg-dark text-white mr-3 shadow-sm" style="font-size: 1.8rem; font-weight: bold; border-color: #222;">
                        前田
                    </div>
                    <div>
                        <span class="badge badge-dark text-uppercase px-2 py-1 small" style="background-color: #111;">O Embaixador do Ju-Jitsu</span>
                        <h4 class="font-weight-bold text-dark mb-0 mt-1">Mitsuyo Maeda (Conde Koma)</h4>
                        <small class="text-muted">(1878 – 1941) • O Elo entre Japão e Brasil</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-globe mr-2"></i>O Guerreiro dos Desafios Sem Regras</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Discípulo direto de Jigoro Kano na Kodokan, Maeda viajou pelo mundo provando a superioridade do Ju-Jitsu e Judô em centenas de desafios contra boxeadores, lutadores de Catch Wrestling e capoeiristas na Europa, Estados Unidos e Américas, sem jamais ter sido derrotado.
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Ao fixar-se em Belém do Pará, no Norte do Brasil, Maeda ensinou os segredos das projeções, da estratégia de combate e do Ne Waza a jovens brasileiros — entre eles Carlos Gracie e Luiz França —, plantando a semente definitiva do Jiu-Jitsu em solo brasileiro.
                    </p>
                </div>
            </div>
        </div>

        <!-- Grande Mestre Hélio Gracie -->
        <div class="col-lg-6 mb-4">
            <div class="card master-card h-100 border-0 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="master-avatar d-flex align-items-center justify-content-center bg-danger text-white mr-3 shadow-sm" style="font-size: 2.2rem; font-weight: bold;">
                        BJJ
                    </div>
                    <div>
                        <span class="badge badge-danger text-uppercase px-2 py-1 small">Grão-Mestre 10º Dan de BJJ</span>
                        <h4 class="font-weight-bold text-dark mb-0 mt-1">Grande Mestre Hélio Gracie</h4>
                        <small class="text-muted">(1913 – 2009) • O Criador do Gracie Jiu-Jitsu</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-scale-balanced mr-2"></i>A Revolução da Alavanca e da Guarda</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Franzino e com saúde frágil na infância, Hélio Gracie não conseguia executar os arremessos tradicionais que exigiam força muscular ou explosão atlética. Ao observar as aulas ministradas por seu irmão Carlos, Hélio começou a modificar a mecânica de cada técnica para adaptá-la às suas limitações físicas.
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Hélio revolucionou a luta ao transformar a posição de baixo (a <strong>Guarda</strong>) em um escudo impenetrável e uma arma ofensiva fatal. Ele demonstrou que no solo, com o uso de alavancas perfeitas, tempo certo e paciência, um homem de 65 kg é capaz de cansar, neutralizar e finalizar oponentes de 100 kg ou mais. Sua filosofia provou ao mundo que a técnica sempre triunfa sobre o músculo.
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
                        <small class="text-muted">Faixa Coral 7º Dan em Ju-Jitsu Tradicional • 6º Dan em Judô</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-shield-halved mr-2"></i>O Ne Waza no Karatê Kenshydokan</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Diferente das escolas convencionais de karatê que se limitam exclusivamente à luta em pé, o <strong>Instituto Kenshydokan</strong> foi concebido sobre princípios reais de combate. Shihan Jonas Teixeira de Andrade integrou o Ne Waza como o terceiro pilar inseparável do estilo.
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        No Kenshydokan, o praticante aprende a lutar no chão sob a ótica da sobrevivência e da defesa pessoal: como neutralizar socos da montada, sair de posições de risco, levantar-se em segurança com chutes de solo e encaixar finalizações precisas (armlock, estrangulamentos e chaves de perna), formando um lutador completo e preparado para qualquer desfecho.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Diferença Conceitual: Ne Waza vs Katame Waza -->
    <div class="card border-0 shadow-sm rounded-lg bg-light p-4 p-md-5 mt-4">
        <h3 class="font-weight-bold text-dark mb-3"><i class="fa-solid fa-circle-question text-danger mr-2"></i>Ne Waza vs. Katame Waza: Compreendendo a Diferença</h3>
        <p class="text-justify-p">
            Embora muitos utilizem os dois termos como sinônimos, a tradição marcial estabelece uma distinção técnica precisa:
        </p>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="bg-white p-4 rounded border h-100">
                    <h5 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-layer-group mr-2"></i>Ne Waza (寝技)</h5>
                    <p class="small text-muted mb-0" style="line-height: 1.8;">
                        É o <strong>ecossistema amplo do combate no chão</strong>. Engloba toda a movimentação dinâmica: reposições de guarda, passagens, raspagens, fugas de quadril (<em>Ebi</em>), rolamentos, defesa contra socos no chão e leitura espacial de combate.
                    </p>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="bg-white p-4 rounded border h-100">
                    <h5 class="font-weight-bold text-dark mb-2"><i class="fa-solid fa-lock mr-2"></i>Katame Waza (固技)</h5>
                    <p class="small text-muted mb-0" style="line-height: 1.8;">
                        São as <strong>técnicas específicas de controle e finalização</strong> dentro do Ne Waza. É a aplicação terminal da técnica: imobilizar o oponente (<em>Osaekomi</em>), estrangulá-lo (<em>Shime</em>) ou hiperextender uma junta (<em>Kansetsu</em>). Em suma: <em>Todo Katame Waza é praticado no Ne Waza, mas o Ne Waza envolve todo o jogo que leva até ele</em>.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Navegação Tríade Marcial -->
    <div class="card border-0 shadow-sm rounded-lg bg-white mt-5 p-4 text-center border">
        <h4 class="font-weight-bold text-dark mb-2">A Tríade Marcial Completa do Kenshydokan</h4>
        <p class="text-muted mx-auto mb-4" style="max-width: 650px;">
            Agora você conhece os três pilares que tornam o Karatê de Contato Kenshydokan uma das artes marciais mais completas:
        </p>
        <div class="d-flex justify-content-center flex-wrap" style="gap: 15px;">
            <a href="atemi_waza.php" class="btn btn-outline-danger font-weight-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-hand-fist mr-1"></i> 1. Atemi Waza (Golpes Traumáticos)
            </a>
            <a href="nage_waza.php" class="btn btn-outline-danger font-weight-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-person-falling mr-1"></i> 2. Nage Waza (Quedas & Projeções)
            </a>
            <a href="katas.php" class="btn btn-danger font-weight-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-shapes mr-1"></i> Formas Oficiais (Katas)
            </a>
        </div>
    </div>
</div>

<?php include "rodape.php"; ?>
