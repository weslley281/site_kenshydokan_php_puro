<?php
// views/gerenciamento_dojo/alunos.php
$filtro_status = isset($_GET['filtro_status']) ? $_GET['filtro_status'] : '';
$alunos = $alunoConfigModel->listarAlunosConfig($filtro_status);
?>

<div class="card border-0 shadow-sm rounded-lg">
  <div class="card-body p-4">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
      <div>
        <h5 class="text-danger font-weight-bold mb-1">
          <i class="fa-solid fa-user-check mr-2"></i>Controle de Adimplência dos Atletas Filiados
        </h5>
        <p class="text-muted small mb-0">Gestão de filiações, anuidades e valores de contribuição institucional.</p>
      </div>
      
      <!-- Filtros Rápidos de Status -->
      <div class="d-flex align-items-center mt-3 mt-md-0 flex-wrap" style="gap: 5px;">
        <span class="small font-weight-bold text-secondary mr-2 text-uppercase">Filtrar:</span>
        <a href="index.php?pagina=alunos&referencia=<?php echo $referencia; ?>" class="btn btn-sm rounded-pill font-weight-bold <?php echo empty($filtro_status) ? 'btn-dark' : 'btn-light border'; ?>">
          Todos (<?php echo ($counts_alunos['adimplente'] + $counts_alunos['inadimplente'] + $counts_alunos['pausado']); ?>)
        </a>
        <a href="index.php?pagina=alunos&referencia=<?php echo $referencia; ?>&filtro_status=adimplente" class="btn btn-sm rounded-pill font-weight-bold <?php echo $filtro_status === 'adimplente' ? 'btn-success' : 'btn-light border text-success'; ?>">
          Adimplentes (<?php echo $counts_alunos['adimplente']; ?>)
        </a>
        <a href="index.php?pagina=alunos&referencia=<?php echo $referencia; ?>&filtro_status=inadimplente" class="btn btn-sm rounded-pill font-weight-bold <?php echo $filtro_status === 'inadimplente' ? 'btn-danger' : 'btn-light border text-danger'; ?>">
          Inadimplentes (<?php echo $counts_alunos['inadimplente']; ?>)
        </a>
        <a href="index.php?pagina=alunos&referencia=<?php echo $referencia; ?>&filtro_status=pausado" class="btn btn-sm rounded-pill font-weight-bold <?php echo $filtro_status === 'pausado' ? 'btn-warning text-white' : 'btn-light border text-warning'; ?>">
          Pausados (<?php echo $counts_alunos['pausado']; ?>)
        </a>
      </div>
    </div>

    <div class="table-responsive">
      <table id="minhaTabela" class="table table-hover align-middle" width="100%" cellspacing="0">
        <thead>
          <tr class="text-secondary small font-weight-bold border-bottom">
            <th scope="col">Atleta Filiado</th>
            <th scope="col">Dojô de Origem</th>
            <th scope="col">Graduação</th>
            <th scope="col">Contatos</th>
            <th scope="col">Valor Filiação</th>
            <th scope="col" class="text-center">Vencimento</th>
            <th scope="col">Situação</th>
            <th scope="col" class="text-center" style="width: 130px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($alunos)): ?>
            <?php foreach ($alunos as $aluno): 
              $id_filiado = $aluno['id_filiado'];
              $status = strtolower($aluno['status_aluno']);
              
              // Resolve o badge de status
              $badge_class = 'secondary';
              $label_status = 'Desconhecido';
              if ($status == 'adimplente') {
                $badge_class = 'success';
                $label_status = 'Adimplente';
              } elseif ($status == 'inadimplente') {
                $badge_class = 'danger';
                $label_status = 'Inadimplente';
              } elseif ($status == 'pausado') {
                $badge_class = 'warning';
                $label_status = 'Pausado';
              }
            ?>
              <tr>
                <td class="align-middle font-weight-bold text-dark text-capitalize">
                  <?php echo htmlspecialchars($aluno['nome'] ?? ''); ?>
                </td>
                <td class="align-middle text-secondary small font-weight-bold">
                  <i class="fa-solid fa-store mr-1 text-danger"></i><?php echo htmlspecialchars($aluno['dojo'] ?? 'Dojô Central'); ?>
                </td>
                <td class="align-middle text-dark small text-capitalize font-weight-bold">
                  <?php echo htmlspecialchars($aluno['graduacao'] ?? 'N/A'); ?>
                </td>
                <td class="align-middle text-muted small">
                  <div><i class="fa-solid fa-phone mr-1"></i><?php echo htmlspecialchars($aluno['telefone'] ?? '--'); ?></div>
                  <div><i class="fa-solid fa-envelope mr-1"></i><?php echo htmlspecialchars($aluno['email'] ?? '--'); ?></div>
                </td>
                <td class="align-middle font-weight-bold text-dark">
                  R$ <?php echo number_format($aluno['valor_mensalidade'], 2, ',', '.'); ?>
                </td>
                <td class="align-middle text-secondary font-weight-bold text-center small">
                  Dia <?php echo $aluno['dia_vencimento']; ?>
                </td>
                <td class="align-middle">
                  <span class="badge badge-<?php echo $badge_class; ?> text-uppercase px-2 py-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                    <?php echo $label_status; ?>
                  </span>
                </td>
                <td class="align-middle text-center">
                  <!-- Botão Cobrar via Stripe Instantâneo -->
                  <button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle mr-1" data-toggle="modal" data-target="#modalStripeFiliado<?php echo $id_filiado; ?>" title="Gerar Link Stripe para este Atleta" style="width: 32px; height: 32px; padding: 5px 0;">
                    <i class="fa-solid fa-credit-card"></i>
                  </button>

                  <!-- Botão Configuração de Valor e Status -->
                  <button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle" data-toggle="modal" data-target="#modalConfigAluno<?php echo $id_filiado; ?>" title="Configurar Valores e Situação" style="width: 32px; height: 32px; padding: 5px 0;">
                    <i class="fa-solid fa-gear"></i>
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
