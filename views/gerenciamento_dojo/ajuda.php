<?php
// views/gerenciamento_dojo/ajuda.php
include_once __DIR__ . "/../admin/menu.php";

// Verificação de autenticação
if (!isset($_SESSION["id_usuario"]) || $_SESSION['nivel'] != "admin") {
    echo "<script>alert('Acesso negado.'); window.location.href = '../login.php';</script>";
    exit();
}
?>

<div class="container py-4">
    <!-- Cabeçalho com botão de Voltar -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="font-weight-bold text-dark mb-0">Central de Ajuda & Manual da Instituição</h2>
            <p class="text-muted mb-0"><i class="fa-solid fa-circle-question mr-2"></i>Como operar o Sistema de Gestão Financeira & Institucional Kenshydokan / WKKA</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary font-weight-bold rounded-pill px-4 py-2 shadow-sm">
            <i class="fa-solid fa-arrow-left mr-2"></i> Voltar ao Painel
        </a>
    </div>

    <!-- Introdução Geral -->
    <div class="card border-0 shadow-sm rounded-lg mb-4 bg-white">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-2 text-center mb-3 mb-md-0">
                    <div class="rounded-circle bg-danger text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2.5rem;">
                        <i class="fa-solid fa-landmark"></i>
                    </div>
                </div>
                <div class="col-md-10">
                    <h5 class="font-weight-bold text-danger">Módulo de Gestão Financeira & Cursos Presenciais da Instituição</h5>
                    <p class="text-muted mb-0 leading-relaxed">
                        Este módulo centraliza todas as operações administrativas e financeiras do Instituto de Artes Marciais Kenshydokan e da WKKA. Aqui a diretoria gerencia a presença em cursos presenciais, emite certificados automáticos com FPDF para alunos com ≥ 70% de presença, acompanha a adimplência dos atletas filiados, emite cobranças oficiais via Stripe com compartilhamento no WhatsApp e mantém o fluxo do livro caixa institucional.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tópicos de Ajuda -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-lg bg-white p-3">
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical" style="gap: 8px;">
                    <a class="nav-link active rounded-pill font-weight-bold text-left px-3 py-2" id="v-pills-cursos-tab" data-toggle="pill" href="#v-pills-cursos" role="tab" aria-selected="true">
                        <i class="fa-solid fa-chalkboard-user mr-2"></i> 1. Cursos Presenciais & FPDF
                    </a>
                    <a class="nav-link rounded-pill font-weight-bold text-left px-3 py-2" id="v-pills-adimplencia-tab" data-toggle="pill" href="#v-pills-adimplencia" role="tab" aria-selected="false">
                        <i class="fa-solid fa-user-check mr-2"></i> 2. Adimplência de Atletas
                    </a>
                    <a class="nav-link rounded-pill font-weight-bold text-left px-3 py-2" id="v-pills-stripe-tab" data-toggle="pill" href="#v-pills-stripe" role="tab" aria-selected="false">
                        <i class="fa-solid fa-credit-card mr-2"></i> 3. Cobranças com Stripe
                    </a>
                    <a class="nav-link rounded-pill font-weight-bold text-left px-3 py-2" id="v-pills-mensalidades-tab" data-toggle="pill" href="#v-pills-mensalidades" role="tab" aria-selected="false">
                        <i class="fa-solid fa-sack-dollar mr-2"></i> 4. Anuidades & Faturas
                    </a>
                    <a class="nav-link rounded-pill font-weight-bold text-left px-3 py-2" id="v-pills-caixa-tab" data-toggle="pill" href="#v-pills-caixa" role="tab" aria-selected="false">
                        <i class="fa-solid fa-cash-register mr-2"></i> 5. Livro Caixa Institucional
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="tab-content" id="v-pills-tabContent">
                <!-- 1. Cursos Presenciais -->
                <div class="tab-pane fade show active" id="v-pills-cursos" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-lg bg-white p-4">
                        <h5 class="font-weight-bold text-danger border-bottom pb-2 mb-3">
                            <i class="fa-solid fa-chalkboard-user mr-2"></i>Cursos Presenciais e Certificação Automática (FPDF)
                        </h5>
                        <p class="text-muted">A gestão de cursos presenciais atende workshops, cursos de arbitragem e seminários:</p>
                        <ul class="text-muted pl-3" style="line-height: 1.8;">
                            <li><strong>Definição do Curso:</strong> O admin define título, ministrante, local, datas, carga horária e total de aulas programadas.</li>
                            <li><strong>Inscrição Exclusiva por Admin:</strong> Apenas administradores podem matricular e desmatricular atletas filiados.</li>
                            <li><strong>Chamada por Aula:</strong> Lance as presenças ('P') ou faltas ('F') de cada aula dada informando o conteúdo ministrado.</li>
                            <li><strong>Encerramento & Certificados FPDF:</strong> Ao encerrar o curso, o sistema calcula a frequência de cada participante. Todos com frequência igual ou superior a 70% recebem automaticamente o certificado emitido via FPDF, ficando disponível para impressão imediata.</li>
                            <li><strong>Exportação em PDF:</strong> A qualquer momento você pode emitir a Folha Oficial de Chamada em formato PDF via FPDF.</li>
                        </ul>
                    </div>
                </div>

                <!-- 2. Adimplência -->
                <div class="tab-pane fade" id="v-pills-adimplencia" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-lg bg-white p-4">
                        <h5 class="font-weight-bold text-danger border-bottom pb-2 mb-3">
                            <i class="fa-solid fa-user-check mr-2"></i>Adimplência de Atletas Filiados
                        </h5>
                        <p class="text-muted">Tenha visão completa da regularidade dos atletas da Kenshydokan:</p>
                        <ul class="text-muted pl-3" style="line-height: 1.8;">
                            <li><strong>Status em Tempo Real:</strong> Identifique quem está <em>Adimplente</em>, <em>Inadimplente</em> (com faturas em atraso) ou <em>Pausado</em> (afastado/isento).</li>
                            <li><strong>Dojô de Origem:</strong> Visualize a que filiado ou dojô o atleta pertence e seus telefones/e-mails de contato.</li>
                            <li><strong>Cobrança Rápida Stripe:</strong> Clique no botão do cartão de crédito para abrir o modal de cobrança pré-preenchido com os dados do atleta.</li>
                        </ul>
                    </div>
                </div>

                <!-- 3. Cobranças Stripe -->
                <div class="tab-pane fade" id="v-pills-stripe" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-lg bg-white p-4">
                        <h5 class="font-weight-bold text-danger border-bottom pb-2 mb-3">
                            <i class="fa-solid fa-credit-card mr-2"></i>Cobranças Oficiais via Stripe
                        </h5>
                        <p class="text-muted">A instituição dispõe de checkout oficial do Stripe integrado com o portal:</p>
                        <ul class="text-muted pl-3" style="line-height: 1.8;">
                            <li><strong>Formatos Aceitos:</strong> Cartão de Crédito (à vista ou parcelado), PIX com QR Code instantâneo e Boleto Bancário.</li>
                            <li><strong>Envio no WhatsApp com 1 Clique:</strong> Assim que a cobrança é criada, um botão de WhatsApp já monta a mensagem pronta com valor, descrição e link de pagamento.</li>
                            <li><strong>Disparo por E-mail:</strong> Opção de enviar diretamente para o e-mail cadastrado do atleta.</li>
                        </ul>
                    </div>
                </div>

                <!-- 4. Anuidades & Faturas -->
                <div class="tab-pane fade" id="v-pills-mensalidades" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-lg bg-white p-4">
                        <h5 class="font-weight-bold text-danger border-bottom pb-2 mb-3">
                            <i class="fa-solid fa-sack-dollar mr-2"></i>Anuidades e Mensalidades Institucionais
                        </h5>
                        <p class="text-muted">Controle automatizado de arrecadação:</p>
                        <ul class="text-muted pl-3" style="line-height: 1.8;">
                            <li><strong>Geração em Lote:</strong> O botão "Gerar Faturas do Mês" cria as cobranças de todos os atletas ativos para o mês de referência.</li>
                            <li><strong>Cobrar via Stripe:</strong> Faturas em aberto possuem botão direto para gerar e reenviar o link de checkout.</li>
                            <li><strong>Baixa Manual & Recibo:</strong> Se o atleta pagou em dinheiro ou PIX direto na sede, dê baixa manual e imprima o recibo em PDF na hora.</li>
                        </ul>
                    </div>
                </div>

                <!-- 5. Livro Caixa -->
                <div class="tab-pane fade" id="v-pills-caixa" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-lg bg-white p-4">
                        <h5 class="font-weight-bold text-danger border-bottom pb-2 mb-3">
                            <i class="fa-solid fa-cash-register mr-2"></i>Livro Caixa da Instituição
                        </h5>
                        <p class="text-muted">Fluxo financeiro centralizado de entradas e saídas:</p>
                        <ul class="text-muted pl-3" style="line-height: 1.8;">
                            <li><strong>Categorias Institucionais:</strong> Cursos presenciais, Exames de graduação, Anuidades, Campeonatos, Tatames/Equipamentos, Aluguel da Sede e Honorários.</li>
                            <li><strong>Integração Automática:</strong> Mensalidades recebidas são creditadas automaticamente no Livro Caixa do dia correspondente.</li>
                            <li><strong>Saldo Líquido:</strong> Acompanhe no topo da página o resultado líquido (Entradas menos Saídas) de cada mês.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once __DIR__ . "/../admin/rodape.php";
?>
