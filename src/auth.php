<?php
// ============================================
// auth.php — Guarda de sessão
// ============================================
// Inclua este arquivo NO TOPO de toda página
// que precisa de autenticação:
//
//   require_once 'auth.php';
//
// Se o usuário não estiver logado, ele é
// redirecionado automaticamente para login.php
// ============================================

session_start();

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
