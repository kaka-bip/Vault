<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['usuario'])) {
    http_response_code(401);
    echo json_encode(['erro' => 'Sessão expirada.']);
    exit;
}

$pergunta = trim($_POST['pergunta'] ?? '');
if ($pergunta === '') {
    http_response_code(422);
    echo json_encode(['erro' => 'Digite uma pergunta.']);
    exit;
}

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../models/Usuario.php';

$usuario = new Usuario($conn);
$resumo = $usuario->obterResumo($_SESSION['usuario']['id']);
$perguntaNormalizada = strtolower($pergunta);
$moeda = static function ($valor) {
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
};

if (str_contains($perguntaNormalizada, 'saldo')) {
    $resposta = 'Seu saldo atual é ' . $moeda($resumo['saldo']) . ', considerando todas as receitas e despesas cadastradas.';
} elseif (str_contains($perguntaNormalizada, 'receita') || str_contains($perguntaNormalizada, 'ganho')) {
    $resposta = 'Suas receitas somam ' . $moeda($resumo['receitas']) . '. Registre todas as entradas para manter o saldo confiável.';
} elseif (str_contains($perguntaNormalizada, 'despesa') || str_contains($perguntaNormalizada, 'gasto')) {
    $resposta = 'Suas despesas somam ' . $moeda($resumo['despesas']) . '. Use categorias consistentes para identificar onde reduzir gastos.';
} elseif (str_contains($perguntaNormalizada, 'organ')) {
    $resposta = 'Uma boa organização começa separando receitas e despesas por categorias. Registre os lançamentos no mesmo dia e revise o Histórico semanalmente.';
} elseif (str_contains($perguntaNormalizada, 'como') || str_contains($perguntaNormalizada, 'ajuda')) {
    $resposta = 'Você pode criar lançamentos em Movimentação, consultar tudo no Histórico e acompanhar o resultado no Dashboard. Pergunte sobre saldo, receitas, despesas ou organização.';
} else {
    $resposta = 'Posso ajudar com saldo, receitas, despesas, categorias e organização. Tente perguntar: "como está meu saldo?"';
}

echo json_encode(['resposta' => $resposta], JSON_UNESCAPED_UNICODE);
