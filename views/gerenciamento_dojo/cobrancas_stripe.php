<?php
// views/gerenciamento_dojo/cobrancas_stripe.php
include_once __DIR__ . "/../../models/filiadoModel.php";
$filiadoModelRepo = new FiliadoModel();
$listaFiliadosStripe = $filiadoModelRepo->listarTodosFiliadosConfirmados();
?>

<div class="row">
  <!-- Formulário de Emissão de Cobrança Stripe -->
  <div class="col-lg-7 mb-4">
    <div class="card border-0 shadow-sm rounded-lg">
      <div class="card-body p-4">
        <h5 class="text-danger font-weight-bold mb-3 border-bottom pb-2">
          <i class="fa-solid fa-credit-card mr-2"></i>Emitir Nova Cobrança Stripe
        </h5>
        <p class="text-muted small mb-4">
          Gere links oficiais de pagamento da Stripe para Cursos Presenciais, Exames de Graduação, Anuidades ou Taxas Institucionais.
        </p>

        <form action="../../controllers/dojoGerenciamentoController.php" method="post" id="formCobrancaStripe">
          <input type="hidden" name="tipo" value="gerar_cobranca_stripe">
          <input type="hidden" name="origem" value="cobrancas_stripe">

          <!-- Seleção de Destinatário (Filiado ou Avulso) -->
          <div class="form-group mb-3">
            <label class="text-secondary small font-weight-bold text-uppercase">Atleta Filiado (Destinatário)</label>
            <select id="seletorFiliadoStripe" class="form-control form-control-lg bg-light border-0 shadow-sm" onchange="preencherDadosFiliado(this)">
              <option value="">-- Cobrança Avulsa / Digitar Manualmente --</option>
              <?php foreach ($listaFiliadosStripe as $fil): ?>
                <option value="<?php echo $fil['id_filiado']; ?>" 
                        data-nome="<?php echo htmlspecialchars($fil['nome']); ?>" 
                        data-email="<?php echo htmlspecialchars($fil['email']); ?>" 
                        data-telefone="<?php echo htmlspecialchars($fil['telefone']); ?>">
                  <?php echo htmlspecialchars($fil['nome']); ?> (<?php echo htmlspecialchars($fil['dojo'] ?? 'Dojô Central'); ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nome_dest" class="text-secondary small font-weight-bold text-uppercase">Nome do Destinatário</label>
              <input type="text" id="nome_dest" name="nome" class="form-control bg-light border-0 shadow-sm" placeholder="Ex: João da Silva">
            </div>
            <div class="col-md-6 mb-3">
              <label for="email_dest" class="text-secondary small font-weight-bold text-uppercase">E-mail para Recebimento</label>
              <input type="email" id="email_dest" name="email" class="form-control bg-light border-0 shadow-sm" placeholder="exemplo@gmail.com">
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="telefone_dest" class="text-secondary small font-weight-bold text-uppercase">WhatsApp / Telefone</label>
              <input type="text" id="telefone_dest" name="telefone" class="form-control bg-light border-0 shadow-sm" placeholder="(65) 99999-9999">
            </div>
            <div class="col-md-6 mb-3">
              <label for="valor_cobranca" class="text-secondary small font-weight-bold text-uppercase">Valor da Cobrança (R$) *</label>
              <input type="number" step="0.01" min="1.00" id="valor_cobranca" name="valor" class="form-control bg-light border-0 shadow-sm font-weight-bold text-danger" placeholder="100.00" required>
            </div>
          </div>

          <!-- Sugestão Rápida de Motivos -->
          <div class="form-group mb-3">
            <label class="text-secondary small font-weight-bold text-uppercase d-block">Tipo / Motivo da Cobrança</label>
            <div class="btn-group btn-group-sm flex-wrap" role="group" style="gap: 5px;">
              <button type="button" class="btn btn-outline-secondary rounded-pill" onclick="aplicarModeloDescricao('Inscrição em Curso Presencial / Workshop WKKA')">Curso Presencial</button>
              <button type="button" class="btn btn-outline-secondary rounded-pill" onclick="aplicarModeloDescricao('Taxa de Exame de Graduação de Faixa')">Exame de Faixa</button>
              <button type="button" class="btn btn-outline-secondary rounded-pill" onclick="aplicarModeloDescricao('Anuidade / Filiação Institucional WKKA')">Anuidade de Filiação</button>
              <button type="button" class="btn btn-outline-secondary rounded-pill" onclick="aplicarModeloDescricao('Inscrição em Campeonato de Artes Marciais')">Campeonato</button>
            </div>
          </div>

          <div class="form-group mb-4">
            <label for="descricao_cobranca" class="text-secondary small font-weight-bold text-uppercase">Descrição Completa na Fatura *</label>
            <input type="text" id="descricao_cobranca" name="descricao" class="form-control form-control-lg bg-light border-0 shadow-sm" placeholder="Ex: Inscrição em Curso Presencial - Seminário de Kumitê" required>
            <small class="text-muted">Aparecerá na tela segura de pagamento do Stripe e no extrato do cliente.</small>
          </div>

          <div class="custom-control custom-checkbox mb-4">
            <input type="checkbox" class="custom-control-input" id="checkEnviarEmailStripeTab" name="enviar_email" value="1" checked>
            <label class="custom-control-label small font-weight-bold text-secondary" for="checkEnviarEmailStripeTab">
              Disparar e-mail de notificação com o link assim que gerado
            </label>
          </div>

          <button type="submit" class="btn btn-danger btn-block font-weight-bold rounded-pill py-2 shadow-sm">
            <i class="fa-solid fa-bolt mr-2"></i> Gerar Link Oficial do Stripe
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Painel Lateral: Como Funciona & Benefícios -->
  <div class="col-lg-5 mb-4">
    <div class="card border-0 shadow-sm rounded-lg bg-dark text-white mb-4">
      <div class="card-body p-4">
        <h5 class="font-weight-bold mb-3 text-white">
          <i class="fa-brands fa-stripe mr-2 text-danger" style="font-size: 1.8rem;"></i>Integração Stripe Ativa
        </h5>
        <p class="text-light small">
          O Stripe Checkout processa pagamentos seguros com liquidação transparente. Seus atletas e participantes podem pagar utilizando:
        </p>
        <ul class="text-light small pl-3 mb-0" style="line-height: 1.8;">
          <li><i class="fa-solid fa-credit-card text-success mr-2"></i><strong>Cartão de Crédito</strong> (à vista ou parcelado)</li>
          <li><i class="fa-solid fa-qrcode text-success mr-2"></i><strong>PIX Instantâneo</strong> com QR Code e Copia-e-Cola</li>
          <li><i class="fa-solid fa-barcode text-success mr-2"></i><strong>Boleto Bancário</strong> com confirmação automatizada</li>
        </ul>
      </div>
    </div>

    <div class="card border-0 shadow-sm rounded-lg">
      <div class="card-body p-4">
        <h6 class="font-weight-bold text-dark mb-2">
          <i class="fa-brands fa-whatsapp text-success mr-2"></i>Compartilhamento Imediato
        </h6>
        <p class="text-muted small mb-0">
          Assim que gerado, o link de pagamento do Stripe fica disponível para você copiar com um clique ou disparar diretamente para o WhatsApp do atleta filiado com mensagem pré-formatada.
        </p>
      </div>
    </div>
  </div>
</div>

<script>
function preencherDadosFiliado(select) {
    var option = select.options[select.selectedIndex];
    if (select.value) {
        var nome = option.getAttribute('data-nome') || '';
        var email = option.getAttribute('data-email') || '';
        var telefone = option.getAttribute('data-telefone') || '';
        
        document.getElementById('nome_dest').value = nome;
        document.getElementById('email_dest').value = email;
        document.getElementById('telefone_dest').value = telefone;

        var descAtual = document.getElementById('descricao_cobranca').value;
        if (!descAtual || descAtual.indexOf(' - ') === -1) {
            document.getElementById('descricao_cobranca').value = 'Cobrança Institucional WKKA - ' + nome;
        }
    }
}

function aplicarModeloDescricao(texto) {
    var nome = document.getElementById('nome_dest').value;
    if (nome) {
        document.getElementById('descricao_cobranca').value = texto + " - " + nome;
    } else {
        document.getElementById('descricao_cobranca').value = texto;
    }
}
</script>
