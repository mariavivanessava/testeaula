<?php
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: login.php');
    exit;
}

$apelido = isset($_SESSION['apelido']) ? $_SESSION['apelido'] : 'Explorer';

if ($apelido === 'Explorer' && isset($_SESSION['id_usuario'])) {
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

$apelidoSeguro = htmlspecialchars($apelido, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TranslateMaster - English Explorer</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="tema-explorer.css">
    <link rel="stylesheet" href="jogos/translatemaster.css">
    <style type="text/plain" data-disabled="menu styles moved to menu-translatemaster.css">
        /* ============================================
           SOBRESCREVER ESTILOS DO translatemaster.css
           PARA GARANTIR QUE O MENU FUNCIONE
           ============================================ */

        /* Reset dos estilos do menu que podem estar conflitando */
        .navbar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            background: rgba(255, 249, 240, 0.95) !important;
            backdrop-filter: blur(10px) !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05) !important;
            z-index: 1000 !important;
            padding: 12px 0 !important;
            height: auto !important;
            min-height: unset !important;
        }
        
        .navbar .container {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            max-width: 1200px !important;
            margin: 0 auto !important;
            padding: 0 24px !important;
            flex-wrap: wrap !important;
            gap: 10px !important;
        }
        
        .logo {
            font-size: 1.6rem !important;
            font-weight: 700 !important;
            background: linear-gradient(135deg, #4A6FA5 0%, #E8B86B 100%) !important;
            -webkit-background-clip: text !important;
            background-clip: text !important;
            color: transparent !important;
            text-decoration: none !important;
        }
        
        .user-greeting {
            display: flex !important;
            align-items: center !important;
            gap: 15px !important;
            flex-wrap: wrap !important;
        }
        
        .welcome-badge {
            background: linear-gradient(135deg, #6B8CBE 0%, #4A6FA5 100%) !important;
            color: white !important;
            padding: 8px 20px !important;
            border-radius: 40px !important;
            font-weight: 500 !important;
            font-size: 0.95rem !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
        }
        
        .nav-links {
            display: flex !important;
            gap: 15px !important;
            align-items: center !important;
            flex-wrap: wrap !important;
        }
        
        .nav-links a {
            text-decoration: none !important;
            color: #5D6E7E !important;
            font-weight: 500 !important;
            transition: color 0.3s ease !important;
            padding: 8px 12px !important;
            border-radius: 8px !important;
            font-size: 0.95rem !important;
        }
        
        .nav-links a:hover {
            color: #E8B86B !important;
        }
        
        .nav-links a.active {
            color: #E8B86B !important;
        }
        
        .logout-btn {
            background: linear-gradient(135deg, #4A6FA5 0%, #E8B86B 100%) !important;
            color: white !important;
            padding: 8px 20px !important;
            border-radius: 40px !important;
            transition: all 0.3s ease !important;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08) !important;
            color: white !important;
        }

        /* ===== MENU DE JOGOS ===== */
        .games-menu {
            position: relative !important;
        }

        .games-menu-button {
            min-height: 34px !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            padding: 7px 10px !important;
            border: 0 !important;
            border-radius: 999px !important;
            background: transparent !important;
            color: #4A6FA5 !important;
            font-size: 0.84rem !important;
            font-weight: 750 !important;
            line-height: 1 !important;
            cursor: pointer !important;
            font-family: 'Inter', sans-serif !important;
        }

        .games-menu-button:hover {
            color: #E8B86B !important;
        }

        .games-dropdown {
            position: absolute !important;
            top: calc(100% + 8px) !important;
            right: 0 !important;
            min-width: 190px !important;
            padding: 8px !important;
            border-radius: 12px !important;
            border: 1px solid #dfe5ed !important;
            background: rgba(255, 255, 255, 0.98) !important;
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.14) !important;
            opacity: 0 !important;
            visibility: hidden !important;
            transform: translateY(-6px) !important;
            transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s ease !important;
            z-index: 1002 !important;
        }

        .games-menu:hover .games-dropdown,
        .games-menu:focus-within .games-dropdown {
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateY(0) !important;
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
            color: #2C3E4E !important;
            font-weight: 500 !important;
            text-decoration: none !important;
            transition: background 0.2s ease !important;
            font-size: 0.95rem !important;
        }

        .games-dropdown a:hover {
            background: #F5F0E6 !important;
            color: #4A6FA5 !important;
        }

        .games-dropdown a i {
            width: 20px !important;
            text-align: center !important;
            color: #E8B86B !important;
        }

        /* Ajuste para o conteúdo da página não ficar atrás do navbar fixo */
        .translate-master-page .game-hero {
            margin-top: 80px !important;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .navbar .container {
                flex-direction: column !important;
                gap: 15px !important;
            }
            
            .translate-master-page .game-hero {
                margin-top: 140px !important;
            }

            .games-menu {
                position: static !important;
            }

            .games-dropdown {
                left: 50% !important;
                right: auto !important;
                transform: translate(-50%, -6px) !important;
            }

            .games-menu:hover .games-dropdown,
            .games-menu:focus-within .games-dropdown {
                transform: translate(-50%, 0) !important;
            }
        }
    </style>
    <link rel="stylesheet" href="menu-translatemaster.css?v=<?php echo filemtime('menu-translatemaster.css'); ?>">
</head>
<body class="translate-master-page">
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
                            <a href="quizz.php"><i class="fas fa-question-circle"></i> Quizz</a>
                            <a href="translatemaster.php" class="active"><i class="fas fa-language"></i> TranslateMaster</a>
                        </div>
                    </div>
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Sair
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <main class="translate-page" id="translateGame" data-player="<?php echo $apelidoSeguro; ?>">
        <section class="game-hero">
            <div class="hero-copy">
                <span class="eyebrow">TranslateMaster</span>
                <h1>Traduza textos para o inglês</h1>
                <p>Escolha um tema, escreva sua versão em inglês e receba uma correção flexível, com espaço para formas naturais diferentes.</p>
            </div>
            <div class="hero-panel">
                <strong>Modo atual</strong>
                <span id="heroMode">Fácil</span>
                <small id="heroTheme">Escolha um texto para começar</small>
            </div>
        </section>

        <section class="level-tabs" aria-label="Fases do TranslateMaster">
            <button type="button" class="level-tab active" data-level="facil">
                <i class="fas fa-seedling"></i>
                <span>Fácil</span>
            </button>
            <button type="button" class="level-tab" data-level="medio">
                <i class="fas fa-mountain"></i>
                <span>Médio</span>
            </button>
            <button type="button" class="level-tab" data-level="dificil">
                <i class="fas fa-crown"></i>
                <span>Difícil</span>
            </button>
        </section>

        <section class="translate-layout">
            <aside class="challenge-list" aria-label="Textos disponíveis">
                <div class="panel-heading">
                    <span>Temas</span>
                    <h2>Escolha seu texto</h2>
                </div>
                <div class="challenge-options" id="challengeOptions"></div>
            </aside>

            <section class="workbench">
                <div class="prompt-card">
                    <div class="prompt-meta">
                        <span id="difficultyBadge">Fácil</span>
                        <strong id="selectedTheme">Rotina</strong>
                    </div>
                    <p id="portugueseText"></p>
                </div>

                <label class="translation-label" for="translationInput">
                    Sua tradução em inglês
                </label>
                <textarea id="translationInput" spellcheck="false" placeholder="Digite sua tradução aqui..."></textarea>

                <div class="actions-row">
                    <button type="button" class="secondary-button" id="exampleBtn">
                        <i class="fas fa-lightbulb"></i> Ver dica
                    </button>
                    <button type="button" class="secondary-button" id="clearBtn">
                        <i class="fas fa-eraser"></i> Limpar
                    </button>
                    <button type="button" class="primary-button" id="checkBtn">
                        <i class="fas fa-paper-plane"></i> Corrigir
                    </button>
                </div>

                <div class="hint-box" id="hintBox" aria-live="polite"></div>
            </section>
        </section>

        <section class="results-panel" id="resultsPanel" aria-live="polite">
            <div class="score-card">
                <span>Pontuação</span>
                <strong id="scoreValue">0</strong>
                <small id="scoreMessage">Envie sua tradução para ver o resultado.</small>
            </div>

            <div class="correction-card">
                <div class="panel-heading">
                    <span>Correção</span>
                    <h2>Seu texto analisado</h2>
                </div>
                <div class="marked-text" id="markedText"></div>
                <div class="legend">
                    <span><i class="legend-dot ok"></i> Bom uso</span>
                    <span><i class="legend-dot close"></i> Forma possível</span>
                    <span><i class="legend-dot issue"></i> Possível erro</span>
                </div>
            </div>

            <div class="feedback-card">
                <div class="panel-heading">
                    <span>Detalhes</span>
                    <h2>Pontos para revisar</h2>
                </div>
                <ul id="feedbackList"></ul>
            </div>

            <div class="reference-card">
                <button type="button" class="reference-toggle" id="referenceToggle">
                    <i class="fas fa-eye"></i> Ver uma tradução possível
                </button>
                <p id="referenceText"></p>
            </div>
        </section>
    </main>

    <script src="jogos/translatemaster.js"></script>
</body>
</html>
