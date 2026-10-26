<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Router;
use App\Core\Session;

class TutorialController extends Controller
{
    public function index(): void
    {
        $this->render('tutorial', [
            'title' => 'Tutorial do Sistema | Kenshydokan Jutsu',
            'base' => Router::getBasePath(),
            'returnPath' => Session::isLoggedIn() ? '/dashboard' : '/login',
        ], null);
    }

    public static function sectionForPath(string $path): string
    {
        $sections = [
            '#^/login$#' => 'acesso',
            '#^/(?:dashboard)?$#' => 'inicio',
            '#^/campeonatos/\d+/categorias$#' => 'categorias',
            '#^/campeonatos/\d+/inscricoes(?:/nova)?$#' => 'inscricoes',
            '#^/campeonatos/\d+/pesagem$#' => 'pesagem',
            '#^/campeonatos/\d+/chaves$#' => 'chaveamento',
            '#^/chaves/\d+/visualizar$#' => 'chaveamento',
            '#^/campeonatos/\d+/tatames$#' => 'tatames',
            '#^/tatames/\d+/(?:painel|telao)$#' => 'tatames',
            '#^/sumula/kumite/\d+$#' => 'kumite',
            '#^/sumula/kata/\d+$#' => 'kata',
            '#^/sumula/tameshiwari/\d+$#' => 'tameshiwari',
            '#^/campeonatos/\d+/resultados$#' => 'resultados',
            '#^/campeonatos/\d+/relatorios/[^/]+$#' => 'relatorios',
            '#^/campeonatos/\d+/certificados$#' => 'certificados',
            '#^/validar-certificado$#' => 'validacao-certificados',
            '#^/campeonatos/\d+/auditoria$#' => 'auditoria',
            '#^/campeonatos(?:/novo|/\d+(?:/editar)?)?$#' => 'campeonatos',
        ];

        foreach ($sections as $pattern => $section) {
            if (preg_match($pattern, $path) === 1) {
                return $section;
            }
        }

        return 'introducao';
    }
}
