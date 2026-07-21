<?php
session_start();

// Verificar se o usuário está logado
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: login.php');
    exit;
}

// PEGA O APELIDO DA SESSÃO
$apelido = isset($_SESSION['apelido']) ? $_SESSION['apelido'] : 'Usuário';

// Se não tiver apelido na sessão, busca no banco
if ($apelido == 'Usuário' && isset($_SESSION['id_usuario'])) {
    include 'config.php';
    $id_usuario = $_SESSION['id_usuario'];
    $stmt = $pdo->prepare("SELECT apelido FROM usuarios WHERE id = ?");
    $stmt->execute([$id_usuario]);
    $usuario = $stmt->fetch();
    if ($usuario && !empty($usuario['apelido'])) {
        $apelido = $usuario['apelido'];
        $_SESSION['apelido'] = $apelido;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Explorer - Quiz</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #4A6FA5;
            --primary-light: #6B8CBE;
            --accent: #E8B86B;
            --accent-dark: #D4A259;
            --warm-bg: #FFF9F0;
            --warm-card: #FFFFFF;
            --soft-gray: #F5F0E6;
            --text-dark: #2C3E4E;
            --text-soft: #5D6E7E;
            --shadow-sm: 0 4px 12px rgba(0,0,0,0.05);
            --shadow-md: 0 8px 24px rgba(0,0,0,0.08);
            --shadow-lg: 0 12px 36px rgba(0,0,0,0.1);
            --border-radius: 24px;
            --border-radius-sm: 16px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--warm-bg);
            color: var(--text-dark);
            line-height: 1.6;
        }

        h1, h2, h3, .logo {
            font-family: 'Poppins', sans-serif;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 249, 240, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-sm);
            z-index: 1000;
            padding: 12px 0;
        }
        
        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        
        .logo {
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-decoration: none;
        }
        
        .user-greeting {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .welcome-badge {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--text-soft);
            font-weight: 500;
            transition: color 0.3s ease;
            padding: 8px 12px;
            border-radius: 8px;
        }
        
        .nav-links a:hover {
            color: var(--accent);
        }
        
        .nav-links a.active {
            color: var(--accent);
        }
        
        .logout-btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white !important;
            padding: 8px 20px !important;
            border-radius: 40px !important;
            transition: all 0.3s ease !important;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white !important;
        }

        /* ===== MENU DE JOGOS (mesmo do dicionário) ===== */
        .games-menu {
            position: relative;
        }

        .games-menu-button {
            min-height: 34px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border: 0;
            border-radius: 999px;
            background: transparent;
            color: var(--primary);
            font-size: 0.84rem;
            font-weight: 750;
            line-height: 1;
            cursor: pointer;
        }

        .games-menu-button:hover {
            color: var(--accent);
        }

        .games-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 190px;
            padding: 8px;
            border-radius: 12px;
            border: 1px solid #dfe5ed;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.14);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-6px);
            transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s ease;
            z-index: 1002;
        }

        .games-menu:hover .games-dropdown,
        .games-menu:focus-within .games-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .games-dropdown a {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            width: 100% !important;
            justify-content: flex-start !important;
            border-radius: 8px !important;
            background: transparent !important;
            padding: 10px 14px !important;
            color: var(--text-dark) !important;
            font-weight: 500 !important;
            text-decoration: none !important;
            transition: background 0.2s ease !important;
        }

        .games-dropdown a:hover {
            background: var(--soft-gray) !important;
            color: var(--primary) !important;
        }

        .games-dropdown a i {
            width: 20px;
            text-align: center;
            color: var(--accent);
        }

        /* Hero Section */
        .hero {
            margin-top: 80px;
            padding: 40px 24px 60px;
            text-align: center;
            background: linear-gradient(135deg, rgba(74, 111, 165, 0.05) 0%, rgba(232, 184, 107, 0.08) 100%);
        }
        
        .hero h1 {
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 15px;
        }
        
        .hero p {
            color: var(--text-soft);
            font-size: 1.1rem;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        
        .quiz-container {
            background: var(--warm-card);
            border-radius: var(--border-radius);
            padding: 20px;
            margin: 40px 0;
            box-shadow: var(--shadow-md);
            min-height: 600px;
        }
        
        .quiz-iframe {
            width: 100%;
            min-height: 700px;
            border: none;
            border-radius: var(--border-radius-sm);
        }
        
        /* Footer */
        .footer {
            background: var(--text-dark);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .navbar .container {
                flex-direction: column;
                gap: 15px;
            }
            
            .hero {
                margin-top: 140px;
            }
            
            .hero h1 {
                font-size: 1.8rem;
            }
            
            .quiz-iframe {
                min-height: 500px;
            }

            .games-menu {
                position: static;
            }

            .games-dropdown {
                left: 50%;
                right: auto;
                transform: translate(-50%, -6px);
            }

            .games-menu:hover .games-dropdown,
            .games-menu:focus-within .games-dropdown {
                transform: translate(-50%, 0);
            }
        }
    </style>
    <link rel="stylesheet" href="tema-explorer.css">
    <link rel="stylesheet" href="menu-translatemaster.css">
</head>
<body>
    <!-- ===== NAVBAR COM MENU DE JOGOS ===== -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">English Explorer</a>
            <div class="user-greeting">
                <div class="welcome-badge">
                    <i class="fas fa-user"></i>
                    Olá, <?php echo htmlspecialchars($apelido); ?>
                </div>
                <div class="nav-links">
                    <a href="index.php">Início</a>
                    <a href="dicionario.php">Dicionário</a>
                    <a href="flashcards.php">Flashcards</a>
                    <a href="mapa.php">Mapa</a>
                    <div class="games-menu">
                        <button type="button" class="games-menu-button">
                            <i class="fas fa-gamepad"></i> Jogos <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="games-dropdown">
                            <a href="quizz.php" class="active"><i class="fas fa-question-circle"></i> Quizz</a>
                            <a href="translatemaster.php"><i class="fas fa-language"></i> TranslateMaster</a>
                        </div>
                    </div>
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Sair
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <section class="hero">
        <div class="container">
            <h1>Desafio de bandeiras e países</h1>
            <p>Responda as perguntas e veja o quanto você sabe sobre os países que falam inglês</p>
        </div>
    </section>
    
    <div class="container">
        <div class="quiz-container">
            <!-- Quiz do Genially -->
            <div style="width: 100%;">
                <div style="position: relative; padding-bottom: 56.25%; padding-top: 0; height: 0;">
                    <iframe title="Flags Challenge" frameborder="0" width="1200" height="675" 
                            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" 
                            src="https://view.genially.com/69d4f03a4be08829cab77ea4" 
                            type="text/html" allowscriptaccess="always" allowfullscreen="true" 
                            scrolling="yes" allownetworking="all">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 English Explorer - Aprenda inglês de forma divertida!</p>
        </div>
    </footer>
</body>
</html>
