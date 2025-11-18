<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(config('app.name', 'Laravel')); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            text-align: center;
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 2.5rem;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 2rem;
            font-size: 1.2rem;
        }
        
        .info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: left;
        }
        
        .info h2 {
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        
        .info ul {
            list-style: none;
            padding-left: 0;
        }
        
        .info li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .info li:last-child {
            border-bottom: none;
        }
        
        .status {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            margin-top: 1rem;
            font-weight: bold;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 2rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin: 0.5rem;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Laravel</h1>
        <p class="subtitle">Jornada do Colaborador</p>
        
        <div class="status">✓ Sistema de Login com Breeze Implementado!</div>
        
        <div class="info">
            <h2>📋 Tipos de Usuários</h2>
            <ul>
                <li>✅ <strong>Colaborador</strong> - Acesso básico</li>
                <li>✅ <strong>Gestor</strong> - Acesso intermediário</li>
                <li>✅ <strong>RH</strong> - Acesso administrativo</li>
            </ul>
        </div>
        
        <div style="margin-top: 2rem;">
            <a href="<?php echo e(route('login')); ?>" class="btn">Fazer Login</a>
        </div>
        
        <p style="margin-top: 2rem; color: #666;">
            Versão do Laravel: <?php echo e(app()->version()); ?>

        </p>
    </div>
</body>
</html>

<?php /**PATH C:\Users\sheld\jornada do colaborador\resources\views/welcome.blade.php ENDPATH**/ ?>