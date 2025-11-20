<?php
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: login.php?erro=negado');
    exit;
}

$itens = [
    ['id' => 1, 'nome' => 'Base Líquida Matte', 'categoria' => 'Pele'],
    ['id' => 2, 'nome' => 'Corretivo Alta Cobertura', 'categoria' => 'Pele'],
    ['id' => 3, 'nome' => 'Pó Translúcido', 'categoria' => 'Pele'],
    ['id' => 4, 'nome' => 'Blush Rosado', 'categoria' => 'Pele'],
    ['id' => 5, 'nome' => 'Iluminador Dourado', 'categoria' => 'Pele'],
    ['id' => 6, 'nome' => 'Paleta de Sombras Nude', 'categoria' => 'Olhos'],
    ['id' => 7, 'nome' => 'Máscara de Cílios Volumosa', 'categoria' => 'Olhos'],
    ['id' => 8, 'nome' => 'Delineador Líquido Preto', 'categoria' => 'Olhos'],
    ['id' => 9, 'nome' => 'Lápis de Olho Marrom', 'categoria' => 'Olhos'],
    ['id' => 10, 'nome' => 'Batom Vermelho Matte', 'categoria' => 'Lábios'],
    ['id' => 11, 'nome' => 'Gloss Labial Transparente', 'categoria' => 'Lábios'],
    ['id' => 12, 'nome' => 'Lip Tint Cereja', 'categoria' => 'Lábios'],
    ['id' => 13, 'nome' => 'Fixador de Maquiagem', 'categoria' => 'Pele'],
    ['id' => 14, 'nome' => 'Primer Facial', 'categoria' => 'Pele'],
    ['id' => 15, 'nome' => 'Esponja de Maquiagem', 'categoria' => 'Acessórios']
];


$filtro = isset($_GET['filtro']) ? trim($_GET['filtro']) : '';

if (!empty($filtro)) {
    $itens_filtrados = array_filter($itens, function($item) use ($filtro) {
        return stripos($item['nome'], $filtro) !== false || 
               stripos($item['categoria'], $filtro) !== false ||
               stripos((string)$item['id'], $filtro) !== false;
    });
} else {
    $itens_filtrados = $itens;
}

$total_itens = count($itens);
$total_filtrados = count($itens_filtrados);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área Restrita - Sistema de Gerenciamento</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }
        
        .header {
            background-color: #2c2c2c;
            color: #ffffff;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 24px;
            font-weight: 600;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info span {
            font-size: 14px;
            color: #d0d0d0;
        }
        
        .btn-logout {
            background-color: #ffffff;
            color: #2c2c2c;
            padding: 8px 20px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        .btn-logout:hover {
            background-color: #e0e0e0;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .card h2 {
            font-size: 20px;
            color: #2c2c2c;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .filtro-container {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .filtro-container input[type="text"] {
            flex: 1;
            padding: 12px;
            border: 1px solid #d0d0d0;
            border-radius: 4px;
            font-size: 14px;
            background-color: #fafafa;
        }
        
        .filtro-container input[type="text"]:focus {
            outline: none;
            border-color: #4a4a4a;
            background-color: #ffffff;
        }
        
        .btn-filtrar {
            padding: 12px 30px;
            background-color: #2c2c2c;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn-filtrar:hover {
            background-color: #1a1a1a;
        }
        
        .btn-limpar {
            padding: 12px 30px;
            background-color: #6c6c6c;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }
        
        .btn-limpar:hover {
            background-color: #505050;
        }
        
        .info-resultados {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f8f8f8;
            border-radius: 4px;
            font-size: 14px;
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        thead {
            background-color: #2c2c2c;
            color: #ffffff;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }
        
        tbody tr {
            border-bottom: 1px solid #e0e0e0;
            transition: background-color 0.2s;
        }
        
        tbody tr:hover {
            background-color: #f8f8f8;
        }
        
        td {
            padding: 15px;
            font-size: 14px;
        }
        
        .sem-resultados {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 14px;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            background-color: #e0e0e0;
            color: #2c2c2c;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>Sistema de Gerenciamento</h1>
            <div class="user-info">
                <span>Usuário: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></span>
                <span>Login: <?php echo htmlspecialchars($_SESSION['login_time']); ?></span>
                <a href="logout.php" class="btn-logout">Sair</a>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="card">
            <h2>Listagem de Itens</h2>
            
            <form method="GET" action="area_restrita.php">
                <div class="filtro-container">
                    <input 
                        type="text" 
                        name="filtro" 
                        placeholder="Pesquisar por ID, nome ou categoria..." 
                        value="<?php echo htmlspecialchars($filtro); ?>"
                    >
                    <button type="submit" class="btn-filtrar">Filtrar</button>
                    <?php if (!empty($filtro)): ?>
                        <a href="area_restrita.php" class="btn-limpar">Limpar</a>
                    <?php endif; ?>
                </div>
            </form>
            
            <div class="info-resultados">
                <?php if (!empty($filtro)): ?>
                    Mostrando <strong><?php echo $total_filtrados; ?></strong> de <strong><?php echo $total_itens; ?></strong> itens 
                    (filtro: "<?php echo htmlspecialchars($filtro); ?>")
                <?php else: ?>
                    Total de <strong><?php echo $total_itens; ?></strong> itens cadastrados
                <?php endif; ?>
            </div>
            
            <?php if ($total_filtrados > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itens_filtrados as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['id']); ?></td>
                                <td><?php echo htmlspecialchars($item['nome']); ?></td>
                                <td>
                                    <span class="badge">
                                        <?php echo htmlspecialchars($item['categoria']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="sem-resultados">
                    Nenhum item encontrado com o filtro "<?php echo htmlspecialchars($filtro); ?>".
                    <br><br>
                    <a href="area_restrita.php" class="btn-limpar">Limpar filtro</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
