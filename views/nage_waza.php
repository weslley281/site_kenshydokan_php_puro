<?php
$pageTitle = "Nage Waza (投げ技) - A Ciência e Arte das Projeções | Kenshydokan";
$pageDescription = "Aprofunde-se no Nage Waza: a biomecânica de Jigoro Kano, a força inabalável de Masahiko Kimura, Kyuzo Mifune e a aplicação das quedas no Karatê Kenshydokan.";
include "menu.php";
?>

<!-- Estilos Customizados para Design Premium -->
<style>
    .nage-hero {
        background: linear-gradient(rgba(0, 0, 0, 0.82), rgba(20, 0, 0, 0.92)), url('../arquivos/background.png') center/cover no-repeat;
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

    .nage-category-badge {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #d9232d;
        border-radius: 8px;
        padding: 18px;
        margin-bottom: 20px;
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

    .principle-box {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid #edf2f7;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        padding: 24px;
        height: 100%;
        transition: all 0.3s ease;
    }

    .principle-box:hover {
        border-color: #d9232d;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
    }
</style>

<!-- Hero Banner -->
<div class="nage-hero text-center mb-5">
    <div class="container">
        <span class="badge badge-danger px-3 py-2 rounded-pill font-weight-bold text-uppercase mb-3" style="font-size: 0.75rem; letter-spacing: 1.5px;">
            <i class="fa-solid fa-person-falling mr-1"></i> Biomecânica & Dinâmica Marcial
        </span>
        <h1 class="display-4 font-weight-bold text-white mb-2">Nage Waza (投げ技)</h1>
        <p class="lead text-light font-weight-light mx-auto" style="max-width: 800px;">
            A arte e ciência de projetar o oponente ao solo utilizando física, alavancas, tempo e gravidade para neutralizar qualquer agressor.
        </p>
    </div>
</div>

<div class="container mb-5">
    <!-- Bloco Conceitual Introdutório -->
    <div class="card border-0 shadow-sm rounded-lg overflow-hidden bg-white mb-5 p-4 p-md-5">
        <div class="row align-items-center">
            <div class="col-lg-8 pr-lg-4">
                <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">Segundo Pilar do Kenshydokan</span>
                <h2 class="font-weight-bold text-dark mt-1 mb-4 section-title-line">A Física da Queda Perfeita</h2>
                <p class="text-justify-p">
                    <strong>Nage Waza (投げ技)</strong> traduz-se literalmente como <em>"técnicas de projeção ou arremesso"</em>. Se o combate em pé (<em>Atemi Waza</em>) lida com impacto em trajetórias lineares e curvas, o Nage Waza governa o controle do centro de gravidade (<em>Tanden / Hara</em>) e o colapso estrutural da base de sustentação do adversário.
                </p>
                <p class="text-justify-p">
                    A projeção é uma das armas mais decisivas de um combate: ao atingir o solo de maneira desgovernada, o corpo humano sofre uma desaceleração abrupta com alto potencial de encerramento imediato do confronto. Longe de ser um exercício de força bruta, o Nage Waza fundamenta-se no princípio ancestral de ceder para vencer (<em>Ju yoku go o seisu</em>), aproveitando a inércia e o ímpeto do próprio oponente.
                </p>
            </div>
            <div class="col-lg-4 text-center mt-4 mt-lg-0">
                <div class="p-3 bg-light rounded shadow-sm border border-danger">
                    <img src="../arquivos/arremesso.png" alt="Execução de Nage Waza" class="img-fluid rounded mb-3 shadow-sm" style="max-height: 230px; object-fit: contain;">
                    <h6 class="font-weight-bold text-dark mb-1">Ponto de Alavanca e Momento</h6>
                    <small class="text-muted">A gravidade como aliada absoluta através do domínio do centro de massa.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Os Três Estágios Sagrados da Projeção -->
    <div class="mb-5">
        <div class="text-center mb-5">
            <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">A Tríade de Execução</span>
            <h2 class="font-weight-bold text-dark mt-1">A Tríade Fundamental do Nage Waza</h2>
            <p class="text-muted font-weight-light mx-auto" style="max-width: 700px;">
                Sem esses três momentos perfeitamente encadeados, qualquer tentativa de projeção torna-se ineficiente e dependente de esforço muscular excessivo.
            </p>
        </div>

        <div class="row">
            <!-- Kuzushi -->
            <div class="col-md-4 mb-4">
                <div class="principle-box">
                    <div class="text-center mb-3">
                        <img src="../arquivos/pegada.jpg" alt="Kuzushi" class="img-fluid rounded shadow-sm mb-3" style="height: 150px; width: 100%; object-fit: cover;">
                        <span class="badge badge-danger text-uppercase px-3 py-1 font-weight-bold">Fase 1</span>
                        <h4 class="font-weight-bold text-dark mt-2 mb-1">Kuzushi (崩し)</h4>
                        <small class="text-danger font-weight-bold">O Desequilíbrio Anatômico</small>
                    </div>
                    <p class="small text-muted text-justify mb-0" style="line-height: 1.7;">
                        É a ruptura da postura corporal e do centro de equilíbrio do oponente (nas 8 direções fundamentais ou <em>Happo no Kuzushi</em>). Um oponente sem base perde instantaneamente a capacidade de gerar força, bloquear golpes ou resistir à queda.
                    </p>
                </div>
            </div>

            <!-- Tsukuri -->
            <div class="col-md-4 mb-4">
                <div class="principle-box">
                    <div class="text-center mb-3">
                        <img src="../arquivos/preparacao.jpg" alt="Tsukuri" class="img-fluid rounded shadow-sm mb-3" style="height: 150px; width: 100%; object-fit: cover;">
                        <span class="badge badge-dark text-uppercase px-3 py-1 font-weight-bold" style="background-color: #222;">Fase 2</span>
                        <h4 class="font-weight-bold text-dark mt-2 mb-1">Tsukuri (作り)</h4>
                        <small class="text-dark font-weight-bold">O Encaixe e Posicionamento</small>
                    </div>
                    <p class="small text-muted text-justify mb-0" style="line-height: 1.7;">
                        É a entrada cirúrgica do corpo do executante (<em>Tori</em>) no espaço do adversário (<em>Tai Sabaki</em>). Consiste em encaixar o quadril, os pés e o ponto de fulcro da alavanca com o mínimo de atrito e no menor tempo possível.
                    </p>
                </div>
            </div>

            <!-- Kake -->
            <div class="col-md-4 mb-4">
                <div class="principle-box">
                    <div class="text-center mb-3">
                        <img src="../arquivos/arremesso.png" alt="Kake" class="img-fluid rounded shadow-sm mb-3" style="height: 150px; width: 100%; object-fit: contain;">
                        <span class="badge badge-danger text-uppercase px-3 py-1 font-weight-bold">Fase 3</span>
                        <h4 class="font-weight-bold text-dark mt-2 mb-1">Kake (掛け)</h4>
                        <small class="text-danger font-weight-bold">A Conclusão e Arremesso</small>
                    </div>
                    <p class="small text-muted text-justify mb-0" style="line-height: 1.7;">
                        A liberação explosiva da energia acumulada nas etapas anteriores. É o momento em que o oponente é lançado pelo ar com trajetória controlada até o solo, permitindo ditar se ele sofrerá o impacto ou se será conduzido imediatamente para imobilização ou finalização.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Grandes Mestres das Projeções -->
    <div class="text-center mb-5">
        <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">Mestres Imortais</span>
        <h2 class="font-weight-bold text-dark mt-1">Os Grandes Mestres do Nage Waza</h2>
        <p class="text-muted font-weight-light mx-auto" style="max-width: 750px;">
            A maestria das quedas foi forjada por cientistas do movimento humano e combatentes invencíveis que transformaram o combate corporal.
        </p>
    </div>

    <div class="row">
        <!-- Jigoro Kano -->
        <div class="col-lg-6 mb-4">
            <div class="card master-card h-100 border-0 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center mb-3">
                    <img src="../img/Kano_Jigoro.jpg" alt="Jigoro Kano Sensei" class="master-avatar mr-3 shadow-sm">
                    <div>
                        <span class="badge badge-danger text-uppercase px-2 py-1 small">Pai do Judô & Cientista Marcial</span>
                        <h4 class="font-weight-bold text-dark mb-0 mt-1">Jigoro Kano Sensei</h4>
                        <small class="text-muted">(1860 – 1938) • Fundador da Kodokan</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-compass-drafting mr-2"></i>A Sistematização Científica do Gokyo no Waza</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Jigoro Kano revolucionou as antigas escolas de Jujutsu (como a Tenjin Shinyo-ryu e Kito-ryu) ao remover a brutalidade cega e fundar uma ciência biomecânica baseada no <strong>Seiryoku Zen'yo</strong> (<em>Máxima Eficiência com o Mínimo Esforço</em>). 
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Kano organizou todas as projeções humanas no lendário sistema <strong>Gokyo no Waza</strong> (40 técnicas oficiais organizadas pedagogicamente em 5 grupos). Ele provou que um lutador franzino podia projetar gigantes com facilidade, desde que entendesse o momento em que o peso do oponente se transferia de uma perna para a outra.
                    </p>
                </div>
            </div>
        </div>

        <!-- Masahiko Kimura -->
        <div class="col-lg-6 mb-4">
            <div class="card master-card h-100 border-0 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="master-avatar d-flex align-items-center justify-content-center bg-dark text-white mr-3 shadow-sm" style="font-size: 2rem; font-weight: bold; border-color: #222;">
                        木村
                    </div>
                    <div>
                        <span class="badge badge-dark text-uppercase px-2 py-1 small" style="background-color: #111;">O Maior Judoca de Todos os Tempos</span>
                        <h4 class="font-weight-bold text-dark mb-0 mt-1">Masahiko Kimura</h4>
                        <small class="text-muted">(1917 – 1993) • 7º Dan aos 29 anos</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-dumbbell mr-2"></i>A Projeção Devastadora: O Osoto Gari Invencível</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Masahiko Kimura é considerado por historiadores e mestres como o lutador mais temido e dominante da história das artes de projeção e solo. Durante 13 anos de carreira competitiva invicta, Kimura personificou a máxima japonesa <em>"Antes de Kimura, ninguém; depois de Kimura, ninguém"</em>.
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Embora seu nome tenha se tornado famoso mundialmente pela chave de ombro (Gyakute-garami / Kimura Lock) utilizada contra Hélio Gracie no Maracanã em 1951, a arma mais temida de Kimura em pé era o seu <strong>Osoto Gari</strong>. Seu arremesso era tão violento e tecnicamente perfeito que causava concussões frequentes nos adversários ao baterem no tatame. Kimura treinava 9 horas por dia e fazia 200 repetições de entrada de queda em árvores todas as noites.
                    </p>
                </div>
            </div>
        </div>

        <!-- Kyuzo Mifune -->
        <div class="col-lg-6 mb-4">
            <div class="card master-card h-100 border-0 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="master-avatar d-flex align-items-center justify-content-center bg-danger text-white mr-3 shadow-sm" style="font-size: 2rem; font-weight: bold;">
                        三船
                    </div>
                    <div>
                        <span class="badge badge-secondary text-uppercase px-2 py-1 small">O Deus do Judô (10º Dan)</span>
                        <h4 class="font-weight-bold text-dark mb-0 mt-1">Kyuzo Mifune Sensei</h4>
                        <small class="text-muted">(1883 – 1965) • O Mestre da Não-Resistência</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-wind mr-2"></i>O Lendário Kuki Nage (Arremesso do Ar)</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Pesando apenas cerca de 50 kg e medindo 1,59 m, Kyuzo Mifune atingiu a graduação máxima de 10º Dan e demonstrou a expressão mais refinada do Nage Waza: a arte de nunca ser derrubado. Ele flutuava diante das investidas mais poderosas e desenvolveu o lendário <strong>Kuki Nage</strong> (projeção do ar / Uki Otoshi avançado).
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        Mifune ensinava que a verdadeira projeção não é empurrar ou puxar com tensão, mas tornar-se como uma esfera perfeita: quando o oponente empurra, gira-se; quando ele puxa, avança-se, fazendo a força do agressor trabalhar contra ele mesmo.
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
                        <small class="text-muted">6º Dan em Judô Kodokan • Campeão Sul-Mato-Grossense de Judô (2010)</small>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fa-solid fa-shield mr-2"></i>A Integração do Nage Waza no Combate de Contato</h6>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        No <strong>Karatê Kenshydokan</strong>, a projeção não é isolada do contexto de socos e chutes. Shihan Jonas Teixeira de Andrade, formado e graduado no Judô tradicional (faixa coral de Ju-Jitsu e 6º Dan de Judô com os senseis Fabiano Terueu e Clebinho), incorporou o Nage Waza como a ponte vital entre a troca de golpes e a luta de chão.
                    </p>
                    <p class="text-justify-p" style="font-size: 0.95rem;">
                        No Kenshydokan, as quedas utilizam pegadas no dogi, golas, mangas e também técnicas adaptadas sem quimono (<em>No-Gi</em>), com clinche de Muay Thai, esgrimas e ataques às pernas vindos do Pankration e Kenshi-kai, permitindo derrubar o oponente tanto na distância curta quanto durante um contragolpe traumático.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Classificação Técnica das Projeções (Te, Koshi, Ashi, Sutemi) -->
    <div class="card border-0 shadow-sm rounded-lg overflow-hidden bg-white mt-4 p-4 p-md-5">
        <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">Sistemática Marcial</span>
        <h2 class="font-weight-bold text-dark mt-1 mb-4 section-title-line">As Quatro Grandes Famílias do Nage Waza</h2>
        <p class="text-justify-p">
            O Nage Waza organiza-se de acordo com o segmento corporal que atua como ponto de alavanca primário da projeção:
        </p>

        <div class="row mt-4">
            <!-- Te Waza -->
            <div class="col-md-6 mb-4">
                <div class="nage-category-badge h-100">
                    <h5 class="font-weight-bold text-dark mb-2">
                        <i class="fa-solid fa-hand text-danger mr-2"></i>Te Waza (手技) - Técnicas de Braços e Ombros
                    </h5>
                    <p class="small text-secondary mb-3">
                        Utilizam a tração potente dos membros superiores, giros dos ombros e desvios rápidos de rota.
                    </p>
                    <ul class="list-unstyled small mb-0" style="line-height: 1.8;">
                        <li><strong>Seoi Nage:</strong> Arremesso por cima do ombro.</li>
                        <li><strong>Tai Otoshi:</strong> Queda corporal em desvio rápido com barreira.</li>
                        <li><strong>Kata Guruma:</strong> Roda pelos ombros (tradicional ou adaptação sem quimono).</li>
                    </ul>
                </div>
            </div>

            <!-- Koshi Waza -->
            <div class="col-md-6 mb-4">
                <div class="nage-category-badge h-100">
                    <h5 class="font-weight-bold text-dark mb-2">
                        <i class="fa-solid fa-arrows-split-up-and-left text-danger mr-2"></i>Koshi Waza (腰技) - Técnicas de Quadril
                    </h5>
                    <p class="small text-secondary mb-3">
                        O quadril atua como fulcro abaixo do centro de massa do adversário, alçando-o e projetando-o em arco.
                    </p>
                    <ul class="list-unstyled small mb-0" style="line-height: 1.8;">
                        <li><strong>O Goshi:</strong> Grande arremesso de quadril.</li>
                        <li><strong>Harai Goshi:</strong> Arremesso de quadril com varredura na perna.</li>
                        <li><strong>Koshi Guruma:</strong> Roda de quadril com laçada na cabeça.</li>
                    </ul>
                </div>
            </div>

            <!-- Ashi Waza -->
            <div class="col-md-6 mb-4">
                <div class="nage-category-badge h-100">
                    <h5 class="font-weight-bold text-dark mb-2">
                        <i class="fa-solid fa-shoe-prints text-danger mr-2"></i>Ashi Waza (足技) - Técnicas de Pernas e Pés
                    </h5>
                    <p class="small text-secondary mb-3">
                        Ceifadas, varreduras, ganchos e bloqueios nas pernas enquanto o oponente transfere seu peso de apoio.
                    </p>
                    <ul class="list-unstyled small mb-0" style="line-height: 1.8;">
                        <li><strong>Osoto Gari:</strong> Grande ceifada externa (a especialidade devastadora de Kimura).</li>
                        <li><strong>Deashi Harai:</strong> Varredura do pé que avança no exato milésimo do passo.</li>
                        <li><strong>Uchi Mata:</strong> Ceifada pela parte interna da coxa.</li>
                    </ul>
                </div>
            </div>

            <!-- Sutemi Waza -->
            <div class="col-md-6 mb-4">
                <div class="nage-category-badge h-100">
                    <h5 class="font-weight-bold text-dark mb-2">
                        <i class="fa-solid fa-person-falling-burst text-danger mr-2"></i>Sutemi Waza (捨身技) - Técnicas de Sacrifício
                    </h5>
                    <p class="small text-secondary mb-3">
                        O executante sacrifica voluntariamente sua própria posição em pé, projetando seu peso ao solo para catapultar o adversário.
                    </p>
                    <ul class="list-unstyled small mb-0" style="line-height: 1.8;">
                        <li><strong>Tomoe Nage:</strong> Projeção circular em círculo com pé no abdômen.</li>
                        <li><strong>Tani Otoshi:</strong> Queda no vale (contra-ataque lateral).</li>
                        <li><strong>Yoko Guruma:</strong> Roda lateral de sacrifício.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Relação Nage Waza vs Katame Waza -->
    <div class="card border-0 shadow-sm rounded-lg bg-white mt-5 p-4 p-md-5">
        <div class="row align-items-center">
            <div class="col-md-3 text-center mb-3 mb-md-0">
                <div class="display-3 text-danger font-weight-bold">
                    <i class="fa-solid fa-link"></i>
                </div>
                <h5 class="font-weight-bold text-dark mt-2">A Transição Contínua</h5>
            </div>
            <div class="col-md-9 border-left pl-md-4">
                <h4 class="font-weight-bold text-dark mb-3">A Conexão Entre Nage Waza e Katame Waza</h4>
                <p class="text-justify-p mb-2">
                    Na filosofia do Kenshydokan, a luta nunca se encerra no instante em que o oponente toca o tatame. O <strong>Nage Waza</strong> é o catalisador que redefine a geografia do combate: ele transfere a disputa do plano vertical para o horizontal, onde se inicia imediatamente o <strong>Katame Waza / Ne Waza</strong> (chaves, estrangulamentos e imobilizações).
                </p>
                <p class="text-justify-p mb-0">
                    Um arremesso executado com controle impecável já posiciona o praticante em montada, cem quilos (<em>Kesa Gatame</em>) ou nas costas do adversário, sem permitir qualquer janela de recuperação ou reação.
                </p>
            </div>
        </div>
    </div>

    <!-- Navegação Tríade Marcial -->
    <div class="card border-0 shadow-sm rounded-lg bg-light mt-5 p-4 text-center">
        <h4 class="font-weight-bold text-dark mb-2">Explore a Tríade do Karatê Kenshydokan</h4>
        <p class="text-muted mx-auto mb-4" style="max-width: 650px;">
            Aprofunde seus conhecimentos em todos os pilares que compõem o sistema completo de combate:
        </p>
        <div class="d-flex justify-content-center flex-wrap" style="gap: 15px;">
            <a href="atemi_waza.php" class="btn btn-outline-danger font-weight-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-hand-fist mr-1"></i> Ver Atemi Waza (Golpes Traumáticos)
            </a>
            <a href="katame_waza.php" class="btn btn-outline-dark font-weight-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-user-lock mr-1"></i> Ver Katame Waza (Solo & Submissões)
            </a>
            <a href="katas.php" class="btn btn-danger font-weight-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-shapes mr-1"></i> Ver Katas Oficiais
            </a>
        </div>
    </div>
</div>

<?php include "rodape.php"; ?>
