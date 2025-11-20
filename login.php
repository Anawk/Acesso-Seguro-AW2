<?php
session_start();

if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    header('Location: area_restrita.php');
    exit;
}

$erro = isset($_GET['erro']) ? $_GET['erro'] : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Acesso</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }
        
        .login-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        
        h1 {
            text-align: center;
            color: #2c2c2c;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 600;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #4a4a4a;
            font-weight: 500;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #d0d0d0;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.3s;
            background-color: #fafafa;
        }
        
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #4a4a4a;
            background-color: #ffffff;
        }
        
        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: #2c2c2c;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        
        .btn-login:hover {
            background-color: #1a1a1a;
        }
        
        .erro {
            background-color: #fff5f5;
            color: #c53030;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #c53030;
            font-size: 14px;
        }
        
        .info {
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f8f8;
            border-radius: 4px;
            font-size: 13px;
            color: #666;
        }
        
        .info strong {
            color: #2c2c2c;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Sistema de Acesso</h1>
        
        <?php if ($erro == 'invalido'): ?>
            <div class="erro">Usuário ou senha inválidos. Tente novamente.</div>
        <?php elseif ($erro == 'negado'): ?>
            <div class="erro">Acesso negado. Faça login primeiro.</div>
        <?php elseif ($erro == 'logout'): ?>
            <div class="info" style="background-color: #e8f5e9; color: #2e7d32; border-left: 4px solid #2e7d32;">
                Logout realizado com sucesso!
            </div>
        <?php endif; ?>
        
        <form action="valida_login.php" method="POST">
            <div class="form-group">
                <label for="usuario">Usuário</label>
                <input type="text" id="usuario" name="usuario" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            
            <button type="submit" class="btn-login">Entrar</button>
        </form>
        
        <div class="info">
            <strong>Usuário de teste:</strong> admin<br>
            <strong>Senha de teste:</strong> admin123
        </div>
    </div>
</body>
</html>
