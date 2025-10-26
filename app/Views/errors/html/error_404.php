<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>404 Página No Encontrada</title>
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
       
        .error-container {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
       
        .error-code {
            font-size: 6rem;
            font-weight: bold;
            color: #764ba2;
            margin-bottom: 1rem;
        }
       
        .error-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
        }
       
        .error-message {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
       
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #764ba2;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
       
        .btn:hover {
            background: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
       
        .links {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">404</div>
        <h1 class="error-title">Página No Encontrada</h1>
        <p class="error-message">
            La página que estás buscando no existe o ha sido movida.
        </p>
        <div class="links">
            <a href="/" class="btn">Ir al Inicio</a>
            <a href="/tasks" class="btn">Mis Tareas</a>
            <a href="/profile" class="btn">Mi Perfil</a>
        </div>
    </div>
</body>
</html>