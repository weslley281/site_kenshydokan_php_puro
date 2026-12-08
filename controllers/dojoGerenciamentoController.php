<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validação de autenticação
    if (!isset($_SESSION["id_usuario"]) || $_SESSION['nivel'] != "admin") {
        echo "<script>alert('Acesso negado.'); window.location.href = '../views/login.php';</script>";
        exit();
    }

    include_once "../models/dojoAlunoConfigModel.php";
    include_once "../models/dojoMensalidadeModel.php";
    include_once "../models/dojoFinanceiroModel.php";
    include_once "../models/filiadoModel.php";

    define("MSG_ERRO", "Erro: Ocorreu um erro ao processar. Tente novamente.");
    define("MSG_SUCESSO", "Operação realizada com sucesso.");

    if (isset($_POST["tipo"])) {
        $tipo = $_POST["tipo"];
        $alunoConfigModel = new DojoAlunoConfigModel();
        $mensalidadeModel = new DojoMensalidadeModel();
        $financeiroModel = new DojoFinanceiroModel();

        if ($tipo === "salvar_aluno_config") {
            $id_filiado = intval($_POST["id_filiado"]);
            $valor = floatval($_POST["valor_mensalidade"]);
            $vencimento = intval($_POST["dia_vencimento"]);
            $status = $_POST["status_aluno"];

            if ($alunoConfigModel->salvarConfiguracao($id_filiado, $valor, $vencimento, $status)) {
                $mensalidadeModel->atualizarInadimplencias();
                exibirMensagemEredirecionar(MSG_SUCESSO, '../views/gerenciamento_dojo/index.php?pagina=alunos');
            } else {
                exibirMensagemEredirecionar(MSG_ERRO, '../views/gerenciamento_dojo/index.php?pagina=alunos');
            }
        } elseif ($tipo === "lancar_mensalidades_mes") {
            $referencia = $_POST["referencia"]; // Ex: '2026-06'
            if (empty($referencia)) {
                $referencia = date("Y-m");
            }

            $resultado = $mensalidadeModel->gerarMensalidadesDoMes($referencia);
            $mensalidadeModel->atualizarInadimplencias();

            $msg = "Lançamentos concluídos: " . $resultado['criados'] . " gerados, " . $resultado['pulados'] . " já existentes.";
            exibirMensagemEredirecionar($msg, '../views/gerenciamento_dojo/index.php?pagina=mensalidades&referencia=' . $referencia);
        } elseif ($tipo === "receber_mensalidade") {
            $id_mensalidade = intval($_POST["id_mensalidade"]);
            $data_pagamento = $_POST["data_pagamento"];
            if (empty($data_pagamento)) {
                $data_pagamento = date("Y-m-d");
            }

            $mensalidade = $mensalidadeModel->buscarMensalidadePorId($id_mensalidade);
            if ($mensalidade) {
                if ($mensalidadeModel->receberMensalidade($id_mensalidade, $data_pagamento)) {
                    // Busca dados do filiado para o histórico financeiro
                    $filiadoModelRepo = new FiliadoModel();
                    $filiado_obj = $filiadoModelRepo->buscarFiliadoPorId($mensalidade['id_filiado']);
                    $nome_filiado = $filiado_obj ? $filiado_obj->getNome() : 'Aluno';

                    // Registra entrada no caixa geral automaticamente
                    $descricao = "Mensalidade - " . $nome_filiado . " (Ref: " . $mensalidade['referencia'] . ")";
                    $financeiroModel->registrarMovimentacao(
                        $descricao,
                        'entrada',
                        $mensalidade['valor'],
                        $data_pagamento,
                        'mensalidade',
                        $id_mensalidade
                    );

                    // Recalcula o status de inadimplência de todos os alunos
                    $mensalidadeModel->atualizarInadimplencias();

                    $destino = '../views/gerenciamento_dojo/index.php?pagina=mensalidades&referencia=' . $mensalidade['referencia'];
                    echo "<script language='javascript'>
                        if (confirm('Operação realizada com sucesso! Deseja gerar e imprimir o recibo de pagamento?')) {
                            window.open('imprimir_recibo.php?id=" . $id_mensalidade . "', '_blank');
                        }
                        window.location='" . $destino . "';
                    </script>";
                } else {
                    exibirMensagemEredirecionar(MSG_ERRO, '../views/gerenciamento_dojo/index.php?pagina=mensalidades');
                }
            } else {
                exibirMensagemEredirecionar("Mensalidade não encontrada.", '../views/gerenciamento_dojo/index.php?pagina=mensalidades');
            }
        } elseif ($tipo === "lancar_financeiro") {
            $descricao = trim($_POST["descricao"] ?? "");
            $tipo_mov = $_POST["tipo_movimentacao"]; // 'entrada' ou 'saida'
            $valor = floatval($_POST["valor"]);
            $data_mov = $_POST["data_movimentacao"];
            $categoria = $_POST["categoria"];
            $centro_custo = trim($_POST["centro_custo"] ?? "");
            if ($centro_custo === "") {
                $centro_custo = null;
            }

            if (empty($data_mov)) {
                $data_mov = date("Y-m-d");
            }

            // Upload opcional de comprovante (PDF/JPG/PNG/WEBP)
            $comprovante_path = null;
            if (isset($_FILES["comprovante"]) && $_FILES["comprovante"]["error"] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES["comprovante"]["name"], PATHINFO_EXTENSION));
                $permitidas = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];
                if (in_array($ext, $permitidas, true)) {
                    $dir_upload = __DIR__ . "/../arquivos/comprovantes/";
                    if (!is_dir($dir_upload)) {
                        mkdir($dir_upload, 0755, true);
                    }
                    $nome_arq = "comp_" . date("Ymd_His") . "_" . bin2hex(random_bytes(4)) . "." . $ext;
                    if (move_uploaded_file($_FILES["comprovante"]["tmp_name"], $dir_upload . $nome_arq)) {
                        $comprovante_path = "arquivos/comprovantes/" . $nome_arq;
                    }
                }
            }

            if ($financeiroModel->registrarMovimentacao($descricao, $tipo_mov, $valor, $data_mov, $categoria, null, $comprovante_path, $centro_custo)) {
                $ref_mes = substr($data_mov, 0, 7);
                exibirMensagemEredirecionar(MSG_SUCESSO, '../views/gerenciamento_dojo/index.php?pagina=financeiro&referencia=' . $ref_mes);
            } else {
                exibirMensagemEredirecionar(MSG_ERRO, '../views/gerenciamento_dojo/index.php?pagina=financeiro');
            }
        } elseif ($tipo === "criar_conta_pagar") {
            include_once "../models/dojoContasPagarModel.php";
            $contasModel = new DojoContasPagarModel();

            $descricao = trim($_POST["descricao"] ?? "");
            $categoria = $_POST["categoria"] ?? "outros";
            $centro_custo = trim($_POST["centro_custo"] ?? "");
            $valor = floatval($_POST["valor"] ?? 0);
            $data_venc = $_POST["data_vencimento"] ?? date("Y-m-d");
            $recorrente = isset($_POST["recorrente"]) ? 1 : 0;

            if ($contasModel->criar($descricao, $categoria, $valor, $data_venc, $recorrente, $centro_custo !== "" ? $centro_custo : null)) {
                $ref_mes = substr($data_venc, 0, 7);
                $_SESSION["msg_sucesso"] = "Conta a pagar cadastrada com sucesso!";
                header("Location: ../views/gerenciamento_dojo/index.php?pagina=contas_pagar&referencia=" . urlencode($ref_mes));
                exit();
            } else {
                $_SESSION["msg_erro"] = "Erro ao cadastrar conta a pagar.";
                header("Location: ../views/gerenciamento_dojo/index.php?pagina=contas_pagar");
                exit();
            }
        } elseif ($tipo === "pagar_conta_pagar") {
            include_once "../models/dojoContasPagarModel.php";
            $contasModel = new DojoContasPagarModel();

            $id_conta = intval($_POST["id_conta"] ?? 0);
            $data_pag = !empty($_POST["data_pagamento"]) ? $_POST["data_pagamento"] : date("Y-m-d");
            $conta = $contasModel->buscarPorId($id_conta);

            if ($conta && $conta['status'] !== 'pago') {
                $comprovante_path = $conta['comprovante'] ?? null;
                if (isset($_FILES["comprovante"]) && $_FILES["comprovante"]["error"] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES["comprovante"]["name"], PATHINFO_EXTENSION));
                    if (in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'webp'], true)) {
                        $dir_upload = __DIR__ . "/../arquivos/comprovantes/";
                        if (!is_dir($dir_upload)) {
                            mkdir($dir_upload, 0755, true);
                        }
                        $nome_arq = "conta_" . date("Ymd_His") . "_" . bin2hex(random_bytes(4)) . "." . $ext;
                        if (move_uploaded_file($_FILES["comprovante"]["tmp_name"], $dir_upload . $nome_arq)) {
                            $comprovante_path = "arquivos/comprovantes/" . $nome_arq;
                        }
                    }
                }

                if ($contasModel->marcarComoPago($id_conta, $data_pag, $comprovante_path)) {
                    // Lança automaticamente a saída no Livro Caixa
                    $financeiroModel->registrarMovimentacao(
                        $conta['descricao'],
                        'saida',
                        $conta['valor'],
                        $data_pag,
                        $conta['categoria'],
                        $id_conta,
                        $comprovante_path,
                        $conta['centro_custo'] ?? null
                    );
                    $_SESSION["msg_sucesso"] = "Conta marcada como paga e lançada automaticamente no Livro Caixa!";
                } else {
                    $_SESSION["msg_erro"] = "Erro ao registrar pagamento da conta.";
                }
            }
            $ref_mes = substr($data_pag, 0, 7);
            header("Location: ../views/gerenciamento_dojo/index.php?pagina=contas_pagar&referencia=" . urlencode($ref_mes));
            exit();
        } elseif ($tipo === "gerar_recorrentes_mes") {
            include_once "../models/dojoContasPagarModel.php";
            $contasModel = new DojoContasPagarModel();
            $referencia = $_POST["referencia"] ?? date("Y-m");
            $stats = $contasModel->gerarRecorrentesParaMes($referencia);
            $_SESSION["msg_sucesso"] = "Contas recorrentes processadas: {$stats['criadas']} criada(s), {$stats['puladas']} já existente(s).";
            header("Location: ../views/gerenciamento_dojo/index.php?pagina=contas_pagar&referencia=" . urlencode($referencia));
            exit();
        } elseif ($tipo === "excluir_conta_pagar") {
            include_once "../models/dojoContasPagarModel.php";
            $contasModel = new DojoContasPagarModel();
            $id_conta = intval($_POST["id_conta"] ?? 0);
            $ref_mes = $_POST["referencia_mes"] ?? date("Y-m");
            if ($contasModel->excluir($id_conta)) {
                $_SESSION["msg_sucesso"] = "Conta a pagar removida com sucesso.";
            } else {
                $_SESSION["msg_erro"] = "Erro ao remover conta a pagar.";
            }
            header("Location: ../views/gerenciamento_dojo/index.php?pagina=contas_pagar&referencia=" . urlencode($ref_mes));
            exit();
        } elseif ($tipo === "excluir_financeiro") {
            $id_financeiro = intval($_POST["id_financeiro"]);
            $ref_mes = $_POST["referencia_mes"];

            if ($financeiroModel->excluirMovimentacao($id_financeiro)) {
                exibirMensagemEredirecionar(MSG_SUCESSO, '../views/gerenciamento_dojo/index.php?pagina=financeiro&referencia=' . $ref_mes);
            } else {
                exibirMensagemEredirecionar(MSG_ERRO, '../views/gerenciamento_dojo/index.php?pagina=financeiro');
            }
        } elseif ($tipo === "criar_curso_presencial") {
            include_once "../models/cursoPresencialModel.php";
            $cursoPresencialModel = new CursoPresencialModel();

            $titulo = trim($_POST["titulo"] ?? "");
            $descricao = trim($_POST["descricao"] ?? "");
            $ministrante = trim($_POST["ministrante"] ?? "");
            $local = trim($_POST["local"] ?? "");
            $total_aulas = intval($_POST["total_aulas"] ?? 1);
            $carga_horaria = intval($_POST["carga_horaria"] ?? 4);
            $valor = floatval($_POST["valor"] ?? 0);
            $data_inicio = $_POST["data_inicio"] ?? date('Y-m-d');
            $data_fim = !empty($_POST["data_fim"]) ? $_POST["data_fim"] : null;

            if (empty($titulo) || empty($ministrante)) {
                exibirMensagemEredirecionar("Título e Ministrante são obrigatórios.", '../views/gerenciamento_dojo/index.php?pagina=chamada');
            }

            if ($cursoPresencialModel->criarCursoPresencial($titulo, $descricao, $ministrante, $local, $total_aulas, $carga_horaria, $valor, $data_inicio, $data_fim)) {
                exibirMensagemEredirecionar("Curso presencial criado com sucesso!", '../views/gerenciamento_dojo/index.php?pagina=chamada');
            } else {
                exibirMensagemEredirecionar(MSG_ERRO, '../views/gerenciamento_dojo/index.php?pagina=chamada');
            }
        } elseif ($tipo === "editar_curso_presencial") {
            include_once "../models/cursoPresencialModel.php";
            $cursoPresencialModel = new CursoPresencialModel();

            $id_curso = intval($_POST["id_curso_presencial"] ?? 0);
            $titulo = trim($_POST["titulo"] ?? "");
            $descricao = trim($_POST["descricao"] ?? "");
            $ministrante = trim($_POST["ministrante"] ?? "");
            $local = trim($_POST["local"] ?? "");
            $total_aulas = intval($_POST["total_aulas"] ?? 1);
            $carga_horaria = intval($_POST["carga_horaria"] ?? 4);
            $valor = floatval($_POST["valor"] ?? 0);
            $data_inicio = $_POST["data_inicio"] ?? date('Y-m-d');
            $data_fim = !empty($_POST["data_fim"]) ? $_POST["data_fim"] : null;
            $status = $_POST["status"] ?? 'aberto';

            if ($id_curso <= 0 || empty($titulo) || empty($ministrante)) {
                exibirMensagemEredirecionar("Dados inválidos para edição do curso presencial.", '../views/gerenciamento_dojo/index.php?pagina=chamada');
            }

            if ($cursoPresencialModel->atualizarCursoPresencial($id_curso, $titulo, $descricao, $ministrante, $local, $total_aulas, $carga_horaria, $valor, $data_inicio, $data_fim, $status)) {
                exibirMensagemEredirecionar("Curso presencial atualizado com sucesso!", '../views/gerenciamento_dojo/index.php?pagina=chamada&id_curso_presencial=' . $id_curso);
            } else {
                exibirMensagemEredirecionar(MSG_ERRO, '../views/gerenciamento_dojo/index.php?pagina=chamada&id_curso_presencial=' . $id_curso);
            }
        } elseif ($tipo === "excluir_curso_presencial") {
            include_once "../models/cursoPresencialModel.php";
            $cursoPresencialModel = new CursoPresencialModel();
            $id_curso = intval($_POST["id_curso_presencial"] ?? 0);

            if ($id_curso > 0 && $cursoPresencialModel->excluirCursoPresencial($id_curso)) {
                exibirMensagemEredirecionar("Curso presencial excluído com sucesso!", '../views/gerenciamento_dojo/index.php?pagina=chamada');
            } else {
                exibirMensagemEredirecionar(MSG_ERRO, '../views/gerenciamento_dojo/index.php?pagina=chamada');
            }
        } elseif ($tipo === "inscrever_filiado_curso") {
            include_once "../models/cursoPresencialModel.php";
            $cursoPresencialModel = new CursoPresencialModel();
            $id_curso = intval($_POST["id_curso_presencial"] ?? 0);
            $id_filiado = intval($_POST["id_filiado"] ?? 0);

            if ($id_curso > 0 && $id_filiado > 0) {
                if ($cursoPresencialModel->inscreverFiliado($id_curso, $id_filiado)) {
                    exibirMensagemEredirecionar("Atleta inscrito no curso com sucesso!", '../views/gerenciamento_dojo/index.php?pagina=chamada&id_curso_presencial=' . $id_curso . '&tab=inscritos');
                } else {
                    exibirMensagemEredirecionar("Erro ao inscrever atleta. Verifique se já não está inscrito.", '../views/gerenciamento_dojo/index.php?pagina=chamada&id_curso_presencial=' . $id_curso . '&tab=inscritos');
                }
            } else {
                exibirMensagemEredirecionar("Selecione um atleta filiado válido.", '../views/gerenciamento_dojo/index.php?pagina=chamada&id_curso_presencial=' . $id_curso . '&tab=inscritos');
            }
        } elseif ($tipo === "remover_filiado_curso") {
            include_once "../models/cursoPresencialModel.php";
            $cursoPresencialModel = new CursoPresencialModel();
            $id_curso = intval($_POST["id_curso_presencial"] ?? 0);
            $id_filiado = intval($_POST["id_filiado"] ?? 0);

            if ($id_curso > 0 && $id_filiado > 0 && $cursoPresencialModel->removerInscricao($id_curso, $id_filiado)) {
                exibirMensagemEredirecionar("Inscrição removida com sucesso!", '../views/gerenciamento_dojo/index.php?pagina=chamada&id_curso_presencial=' . $id_curso . '&tab=inscritos');
            } else {
                exibirMensagemEredirecionar(MSG_ERRO, '../views/gerenciamento_dojo/index.php?pagina=chamada&id_curso_presencial=' . $id_curso . '&tab=inscritos');
            }
        } elseif ($tipo === "encerrar_curso_presencial") {
            include_once "../models/cursoPresencialModel.php";
            $cursoPresencialModel = new CursoPresencialModel();
            $id_curso = intval($_POST["id_curso_presencial"] ?? 0);

            if ($id_curso <= 0) {
                exibirMensagemEredirecionar("Curso presencial inválido.", '../views/gerenciamento_dojo/index.php?pagina=chamada');
            }

            $resultado = $cursoPresencialModel->encerrarCursoEGerarCertificados($id_curso);
            if ($resultado['sucesso']) {
                $msg = "Curso encerrado com sucesso! " . $resultado['total_aptos'] . " atletas atingiram média de presença >= 70% e tiveram certificados emitidos automaticamente via FPDF (" . $resultado['total_reprovados'] . " reprovados por frequência).";
                exibirMensagemEredirecionar($msg, '../views/gerenciamento_dojo/index.php?pagina=chamada&id_curso_presencial=' . $id_curso);
            } else {
                exibirMensagemEredirecionar("Erro ao encerrar curso: " . $resultado['erro'], '../views/gerenciamento_dojo/index.php?pagina=chamada&id_curso_presencial=' . $id_curso);
            }
        } elseif ($tipo === "gerar_cobranca_stripe") {
            include_once "../models/stripeHelper.php";
            $descricao = trim($_POST["descricao"] ?? "");
            $valor = floatval($_POST["valor"] ?? 0);
            $email = trim($_POST["email"] ?? "");
            $nome = trim($_POST["nome"] ?? "");
            $telefone = trim($_POST["telefone"] ?? "");
            $enviar_email = isset($_POST["enviar_email"]) && $_POST["enviar_email"] === "1";
            $origem = $_POST["origem"] ?? "cobrancas_stripe";

            if (empty($descricao) || $valor <= 0) {
                exibirMensagemEredirecionar("Informe uma descrição e um valor maior que zero.", '../views/gerenciamento_dojo/index.php?pagina=' . $origem);
            }

            $resultado = StripeHelper::criarCheckoutSession($descricao, $valor, $email);
            if ($resultado['sucesso']) {
                $_SESSION["stripe_link"] = $resultado['url'];
                $_SESSION["stripe_valor"] = $valor;
                $_SESSION["stripe_descricao"] = $descricao;
                $_SESSION["stripe_destinatario"] = !empty($nome) ? $nome : $email;
                $_SESSION["stripe_telefone"] = $telefone;

                // Tenta envio por e-mail se solicitado e se houver e-mail
                if ($enviar_email && !empty($email)) {
                    $assunto = "WKKA / Kenshydokan - Cobrança: " . $descricao;
                    $msg_email = "Olá " . (!empty($nome) ? $nome : '') . ",\n\n";
                    $msg_email .= "Uma nova fatura/cobrança institucional foi gerada para você:\n\n";
                    $msg_email .= "Descrição: " . $descricao . "\n";
                    $msg_email .= "Valor: R$ " . number_format($valor, 2, ',', '.') . "\n\n";
                    $msg_email .= "Para efetuar o pagamento de forma segura via Stripe (Cartão, PIX ou Boleto), acesse o link abaixo:\n";
                    $msg_email .= $resultado['url'] . "\n\n";
                    $msg_email .= "Atenciosamente,\nDiretoria do Instituto Kenshydokan / WKKA";
                    
                    $headers = "From: no-reply@kenshydokan.org.br\r\n";
                    $headers .= "Reply-To: institutokenshydokan@gmail.com\r\n";
                    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
                    @mail($email, $assunto, $msg_email, $headers);
                }

                $_SESSION["msg_sucesso"] = "Cobrança Stripe gerada com sucesso! Você pode copiar o link ou enviar diretamente pelo WhatsApp.";
                header("Location: ../views/gerenciamento_dojo/index.php?pagina=" . $origem);
                exit();
            } else {
                exibirMensagemEredirecionar("Falha ao gerar cobrança no Stripe: " . $resultado['erro'], '../views/gerenciamento_dojo/index.php?pagina=' . $origem);
            }
        } elseif ($tipo === "gerar_stripe_mensalidade") {
            include_once "../models/stripeHelper.php";
            $id_mensalidade = intval($_POST["id_mensalidade"] ?? 0);
            $mensalidade = $mensalidadeModel->buscarMensalidadePorId($id_mensalidade);

            if ($mensalidade) {
                $filiadoModelRepo = new FiliadoModel();
                $filiado_obj = $filiadoModelRepo->buscarFiliadoPorId($mensalidade['id_filiado']);
                $nome_filiado = $filiado_obj ? $filiado_obj->getNome() : 'Atleta Filiado';
                $email_filiado = $filiado_obj ? $filiado_obj->getEmail() : '';
                $telefone_filiado = $filiado_obj ? $filiado_obj->getTelefone() : '';

                $descricao = "Anuidade/Mensalidade - " . $nome_filiado . " (Ref: " . $mensalidade['referencia'] . ")";
                $valor = floatval($mensalidade['valor']);

                $resultado = StripeHelper::criarCheckoutSession($descricao, $valor, $email_filiado);
                if ($resultado['sucesso']) {
                    $mensalidadeModel->salvarStripeLink($id_mensalidade, $resultado['url']);
                    $_SESSION["stripe_link"] = $resultado['url'];
                    $_SESSION["stripe_valor"] = $valor;
                    $_SESSION["stripe_descricao"] = $descricao;
                    $_SESSION["stripe_destinatario"] = $nome_filiado;
                    $_SESSION["stripe_telefone"] = $telefone_filiado;
                    $_SESSION["msg_sucesso"] = "Link de pagamento Stripe gerado com sucesso para a fatura!";
                    header("Location: ../views/gerenciamento_dojo/index.php?pagina=mensalidades&referencia=" . $mensalidade['referencia']);
                    exit();
                } else {
                    exibirMensagemEredirecionar("Falha ao gerar link Stripe: " . $resultado['erro'], '../views/gerenciamento_dojo/index.php?pagina=mensalidades');
                }
            } else {
                exibirMensagemEredirecionar("Fatura não encontrada.", '../views/gerenciamento_dojo/index.php?pagina=mensalidades');
            }
        }
    } else {
        exibirMensagemEredirecionar("Lançamento inválido.", '../views/gerenciamento_dojo/index.php');
    }
} else {
    exibirMensagemEredirecionar("A requisição deve ser do tipo POST.", '../views/gerenciamento_dojo/index.php');
}

function exibirMensagemEredirecionar($mensagem, $destino)
{
    echo "<script language='javascript'>window.alert('$mensagem'); </script>";
    echo "<script language='javascript'>window.location='$destino'; </script>";
}
?>
