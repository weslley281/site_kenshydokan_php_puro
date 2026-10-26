<?php
declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use App\Services\ChaveamentoService;
use App\Services\KataEngineService;
use App\Services\KumiteEngineService;

$passed = 0;
$failed = 0;
$assert = static function (bool $condition, string $message) use (&$passed, &$failed): void {
    if ($condition) {
        $passed++;
        echo "[PASS] {$message}\n";
        return;
    }

    $failed++;
    fwrite(STDERR, "[FAIL] {$message}\n");
};

$sumula = [
    'wazaari_aka' => 6,
    'pontos_aka' => 3.0,
    'pontos_shiro' => 1.0,
];
$resultado = KumiteEngineService::evaluateState($sumula);
$assert($resultado['finalizada'] === true, 'Seis Waza-ari encerram a luta');
$assert($resultado['vencedor_lado'] === 'aka', 'Lado Aka vence ao atingir o limite de pontos');

$sumulaGoldenScore = [
    'pontos_aka' => 0.5,
    'pontos_shiro' => 0.0,
    'golden_score_ativo' => true,
];
$resultadoGoldenScore = KumiteEngineService::evaluateState($sumulaGoldenScore);
$assert($resultadoGoldenScore['finalizada'] === true, 'Golden Score encerra após o primeiro ponto');
$assert($resultadoGoldenScore['vencedor_lado'] === 'aka', 'O atleta pontuador vence no Golden Score');

$sumulaChui = [];
$primeiroChui = KumiteEngineService::applyChui('aka', $sumulaChui);
$segundoChui = KumiteEngineService::applyChui('aka', $sumulaChui);
$assert($primeiroChui['converteu_ponto'] === false, 'Primeiro Chui não concede ponto');
$assert($segundoChui['converteu_ponto'] === true, 'Segundo Chui concede ponto ao oponente');
$assert($sumulaChui['pontos_shiro'] === 0.5, 'Dois Chuis somam meio ponto para Shiro');

$media = KataEngineService::calculateAverage([8.5, 9.0, 8.6, 8.7, 8.8]);
$assert($media === 8.72, 'Média de Kata calculada com duas casas decimais');
$assert(KataEngineService::checkTieBreakRequired([
    ['media_final' => 9.0],
    ['media_final' => 9.0],
]), 'Empate na primeira colocação exige desempate');
$assert(!KataEngineService::checkTieBreakRequired([
    ['media_final' => 9.0],
    ['media_final' => 8.9],
]), 'Classificações diferentes não exigem desempate');

$athletes = [
    ['id_inscricao' => 1, 'nome_atleta_snapshot' => 'Atleta A', 'dojo_snapshot' => 'Dojo Honbu'],
    ['id_inscricao' => 2, 'nome_atleta_snapshot' => 'Atleta B', 'dojo_snapshot' => 'Dojo Honbu'],
    ['id_inscricao' => 3, 'nome_atleta_snapshot' => 'Atleta C', 'dojo_snapshot' => 'Dojo Cobra'],
    ['id_inscricao' => 4, 'nome_atleta_snapshot' => 'Atleta D', 'dojo_snapshot' => 'Dojo Sul'],
    ['id_inscricao' => 5, 'nome_atleta_snapshot' => 'Atleta E', 'dojo_snapshot' => 'Dojo Leste'],
];
$bracket = ChaveamentoService::generateBracket($athletes);
$assert($bracket['total_slots'] === 8, 'Cinco atletas ocupam uma chave de oito posições');
$assert($bracket['total_byes'] === 3, 'A chave de cinco atletas contém três BYEs');
$assert($bracket['total_rodadas'] === 3, 'A chave de oito posições possui três rodadas');
$assert(count($bracket['arvore'][1]) === 4, 'A primeira rodada contém quatro lutas');

echo "\nResultado: {$passed} aprovados, {$failed} falharam.\n";
exit($failed === 0 ? 0 : 1);
