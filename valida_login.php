<?php
session_start();

$usuarios = [
    'admin' => 'admin123',
    'usuario' => 'senha123'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $senha = isset($_POST['senha']) ? trim($_POST['senha']) : '';
    
    if (isset($usuarios[$usuario]) && $usuarios[$usuario] === $senha) {
        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $usuario;
        $_SESSION['login_time'] = date('d/m/Y H:i:s');
        
        header('Location: area_restrita.php');
        exit;
    } else {
        header('Location: login.php?erro=invalido');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}
?>
