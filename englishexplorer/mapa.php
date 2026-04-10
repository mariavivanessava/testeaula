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
    <title>English Explorer - Mapa Interativo</title>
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
        
        .map-container {
            background: var(--warm-card);
            border-radius: var(--border-radius);
            padding: 20px;
            margin: 40px 0;
            box-shadow: var(--shadow-md);
            overflow-x: auto;
            cursor: pointer;
        }
        
        .map-image {
            width: 100%;
            max-width: 1000px;
            display: block;
            margin: 0 auto;
            border-radius: 12px;
            transition: transform 0.3s ease;
        }
        
        .map-image:hover {
            transform: scale(1.02);
        }
        
        .countries-section {
            margin: 50px 0;
        }
        
        .section-title {
            text-align: center;
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .section-subtitle {
            text-align: center;
            color: var(--text-soft);
            margin-bottom: 40px;
            font-size: 1.1rem;
        }
        
        .countries-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .country-card-btn {
            background: var(--warm-card);
            border: 3px solid var(--accent);
            padding: 20px 15px;
            border-radius: var(--border-radius-sm);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: var(--text-dark);
            position: relative;
            overflow: hidden;
            font-size: 1.5rem;
            letter-spacing: 1px;
        }
        
        .country-card-btn:hover {
            background: var(--accent);
            transform: translateY(-5px) scale(1.05);
            box-shadow: var(--shadow-lg);
            color: white;
        }
        
        .country-code {
            font-size: 1.8rem;
            font-weight: 800;
        }
        
        .country-full-name {
            font-size: 0.8rem;
            font-weight: 500;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .country-card-btn:hover .country-full-name {
            opacity: 1;
        }
        
        .country-card-btn.selected {
            background: var(--accent);
            border-color: var(--primary);
            transform: scale(1.02);
            color: white;
        }
        
        .country-card-btn.selected .country-full-name {
            opacity: 1;
        }
        
        .country-info-panel {
            background: var(--warm-card);
            border-radius: var(--border-radius);
            padding: 30px;
            margin: 30px 0;
            box-shadow: var(--shadow-md);
            display: none;
            animation: fadeInUp 0.5s ease;
        }
        
        .country-info-panel.active {
            display: block;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .country-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
            border-bottom: 2px solid var(--accent);
            padding-bottom: 20px;
        }
        
        .country-flag {
            font-size: 5rem;
            background: var(--soft-gray);
            padding: 20px;
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            min-width: 120px;
            text-align: center;
        }
        
        .country-title {
            flex: 1;
        }
        
        .country-title h2 {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .country-title p {
            color: var(--text-soft);
        }
        
        .close-info {
            background: transparent;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-soft);
            transition: all 0.3s ease;
            padding: 10px;
        }
        
        .close-info:hover {
            color: var(--accent);
            transform: rotate(90deg);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        
        .info-card {
            background: var(--soft-gray);
            padding: 20px;
            border-radius: var(--border-radius-sm);
            transition: transform 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
        }
        
        .info-card i {
            font-size: 2rem;
            color: var(--accent);
            margin-bottom: 15px;
        }
        
        .info-card h3 {
            color: var(--primary);
            margin-bottom: 12px;
            font-size: 1.2rem;
        }
        
        .info-card p {
            color: var(--text-soft);
            line-height: 1.6;
        }
        
        .fun-fact {
            background: linear-gradient(135deg, rgba(232, 184, 107, 0.1), rgba(74, 111, 165, 0.1));
            border-left: 4px solid var(--accent);
        }
        
        .stats-banner {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            padding: 15px;
            border-radius: var(--border-radius-sm);
            text-align: center;
            margin: 20px 0;
        }
        
        .stats-banner span {
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .filter-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            background: var(--warm-card);
            border: 2px solid var(--accent);
            padding: 10px 20px;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            color: var(--text-dark);
        }
        
        .filter-btn:hover, .filter-btn.active {
            background: var(--accent);
            color: white;
            transform: translateY(-2px);
        }
        
        .toast-notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--warm-card);
            color: var(--text-dark);
            padding: 12px 24px;
            border-radius: 12px;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 10000;
            animation: slideInRight 0.3s ease;
            border-left: 4px solid var(--accent);
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        /* Footer */
        .footer {
            background: var(--text-dark);
            color: white;
            padding: 60px 0 30px;
            margin-top: 60px;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .footer-col h4 {
            margin-bottom: 20px;
            color: var(--accent);
        }
        
        .footer-col ul {
            list-style: none;
        }
        
        .footer-col ul li {
            margin-bottom: 10px;
        }
        
        .footer-col ul li a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-col ul li a:hover {
            color: var(--accent);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.5);
            font-size: 0.9rem;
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
            
            .country-header {
                flex-direction: column;
                text-align: center;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .countries-grid {
                grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
                gap: 15px;
            }
            
            .country-card-btn {
                padding: 15px 10px;
            }
            
            .country-code {
                font-size: 1.2rem;
            }
            
            .country-full-name {
                font-size: 0.7rem;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar igual ao dicionário -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">English Explorer</a>
            <div class="user-greeting">
                <div class="welcome-badge">
                    <i class="fas fa-heart"></i>
                    Olá, <?php echo htmlspecialchars($apelido); ?> 👋
                </div>
                <div class="nav-links">
                    <a href="index.php">Início</a>
                    <a href="dicionario.php">Dicionário</a>
                    <a href="flashcards.php">Flashcards</a>
                    <a href="mapa.php">Mapa</a>
                    <a href="quizz.php">Quizz</a>
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Sair
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <section class="hero">
        <div class="container">
            <h1>🌎 English Speaking Countries</h1>
            <p>Clique nas siglas para explorar países onde o inglês é falado</p>
        </div>
    </section>
    
    <div class="container">
        <!-- Mapa Mundi -->
        <div class="map-container">
            <img src="https://upload.wikimedia.org/wikipedia/commons/8/80/World_map_-_low_resolution.svg" 
                 alt="Mapa Mundial" 
                 class="map-image"
                 id="worldMap">
        </div>
        
        <div class="stats-banner">
            <span>🗣️ Países que falam inglês para você explorar!</span>
        </div>
        
        <!-- Botões de Países - SOMENTE SIGLAS -->
        <div class="countries-section">
            <h2 class="section-title">
                <i class="fas fa-globe-americas"></i> Escolha um País
            </h2>
            <p class="section-subtitle">Clique em qualquer sigla abaixo para ver a bandeira e curiosidades incríveis!</p>
            
            <div class="filter-buttons">
                <button class="filter-btn active" data-continent="all">🌍 Todos</button>
                <button class="filter-btn" data-continent="americas">🌎 Américas</button>
                <button class="filter-btn" data-continent="europe">🇪🇺 Europa</button>
                <button class="filter-btn" data-continent="africa">🌍 África</button>
                <button class="filter-btn" data-continent="asia">🌏 Ásia</button>
                <button class="filter-btn" data-continent="oceania">🌊 Oceania</button>
            </div>
            
            <div class="countries-grid" id="countriesGrid">
                <!-- Os países serão carregados via JavaScript com SIGLAS -->
            </div>
        </div>
        
        <!-- Painel de Informações (AQUI aparece a BANDEIRA) -->
        <div id="countryInfoPanel" class="country-info-panel">
            <!-- Conteúdo dinâmico via JavaScript -->
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>English Explorer</h4>
                    <ul>
                        <li><a href="#">Sobre nós</a></li>
                        <li><a href="#">Metodologia</a></li>
                        <li><a href="#">Depoimentos</a></li>
                        <li><a href="#">Carreiras</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Cursos</h4>
                    <ul>
                        <li><a href="#">Crianças (3-9)</a></li>
                        <li><a href="#">Adolescentes (10-17)</a></li>
                        <li><a href="#">Adultos (18+)</a></li>
                        <li><a href="#">Empresas</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Recursos</h4>
                    <ul>
                        <li><a href="dicionario.php">Dicionário</a></li>
                        <li><a href="mapa.php">Mapa Interativo</a></li>
                        <li><a href="flashcards.php">Flashcards</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#">Termos de uso</a></li>
                        <li><a href="#">Política de privacidade</a></li>
                        <li><a href="#">Cookies</a></li>
                        <li><a href="#">Trabalhe conosco</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2024 English Explorer. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
    
    <script>
        // ============================================
        // 30+ PAÍSES QUE FALAM INGLÊS - COM EMOJIS CORRETOS
        // ============================================
        const countriesData = {
            // América do Norte
            eua: {
                id: "eua",
                code: "USA",
                name: "Estados Unidos",
                flag: "🇺🇸",
                capital: "Washington, D.C.",
                language: "Inglês (de facto)",
                population: "331.9 milhões",
                currency: "Dólar Americano (USD)",
                history: "Os Estados Unidos declararam independência do Reino Unido em 4 de julho de 1776. É uma das nações mais influentes do mundo, conhecida como 'terra das oportunidades'.",
                culture: "A cultura americana é diversa e influente globalmente, especialmente em música (jazz, rock, hip-hop), cinema (Hollywood) e tecnologia.",
                funFact: "🗽 Os EUA não têm um idioma oficial declarado em nível federal! A Estátua da Liberdade foi um presente da França em 1886.",
                continent: "americas"
            },
            canada: {
                id: "canada",
                code: "CAN",
                name: "Canadá",
                flag: "🇨🇦",
                capital: "Ottawa",
                language: "Inglês e Francês",
                population: "38.2 milhões",
                currency: "Dólar Canadense (CAD)",
                history: "Originalmente habitada por povos indígenas, foi colonizada por franceses e britânicos. Tornou-se independente em 1867.",
                culture: "Famoso por hóquei no gelo, xarope de bordo, poutine, belezas naturais e estilo de vida multicultural.",
                funFact: "🍁 O Canadá tem mais lagos que o resto do mundo combinado! São mais de 2 milhões de lagos.",
                continent: "americas"
            },
            
            // Europa
            reino_unido: {
                id: "reino_unido",
                code: "GBR",
                name: "Reino Unido",
                flag: "🇬🇧",
                capital: "Londres",
                language: "Inglês",
                population: "67.2 milhões",
                currency: "Libra Esterlina (GBP)",
                history: "Berço da Revolução Industrial e o maior império da história. O inglês se originou aqui.",
                culture: "Conhecido por Shakespeare, The Beatles, teatros, troca da guarda real e chá das cinco.",
                funFact: "🔔 O Big Ben é o nome do sino, não da torre! O Reino Unido dirige do lado esquerdo.",
                continent: "europe"
            },
            irlanda: {
                id: "irlanda",
                code: "IRL",
                name: "Irlanda",
                flag: "🇮🇪",
                capital: "Dublin",
                language: "Inglês e Irlandês",
                population: "5.0 milhões",
                currency: "Euro (EUR)",
                history: "Conhecida como 'Ilha Esmeralda'. Conquistou independência do Reino Unido em 1922.",
                culture: "Famosa por dança irlandesa, St. Patrick's Day, pubs tradicionais e literatura.",
                funFact: "🍀 A Irlanda tem mais de 30.000 castelos! O trevo de três folhas é o símbolo nacional.",
                continent: "europe"
            },
            escocia: {
                id: "escocia",
                code: "SCO",
                name: "Escócia",
                flag: "🏴󠁧󠁢󠁳󠁣󠁴󠁿",
                capital: "Edimburgo",
                language: "Inglês e Gaélico Escocês",
                population: "5.4 milhões",
                currency: "Libra Esterlina (GBP)",
                history: "História rica de clãs e guerras pela independência contra a Inglaterra.",
                culture: "Conhecida por kilt, gaita de foles, uísque escocês e o Monstro do Lago Ness.",
                funFact: "🏰 O unicórnio é o animal nacional da Escócia! Tem mais de 790 ilhas.",
                continent: "europe"
            },
            malta: {
                id: "malta",
                code: "MLT",
                name: "Malta",
                flag: "🇲🇹",
                capital: "Valletta",
                language: "Inglês e Maltês",
                population: "0.5 milhões",
                currency: "Euro (EUR)",
                history: "História que remonta a 5.900 a.C., com templos mais antigos que as pirâmides.",
                culture: "Ilhas paradisíacas, Cavaleiros de São João, e culinária mediterrânea.",
                funFact: "🏝️ Malta tem 365 igrejas, uma para cada dia do ano!",
                continent: "europe"
            },
            
            // Oceania
            australia: {
                id: "australia",
                code: "AUS",
                name: "Austrália",
                flag: "🇦🇺",
                capital: "Camberra",
                language: "Inglês",
                population: "25.7 milhões",
                currency: "Dólar Australiano (AUD)",
                history: "Habitada por aborígenes há mais de 60.000 anos, colonizada pelos britânicos em 1788.",
                culture: "Praias, esportes radicais, cangurus, coalas e a culinária com vegemite.",
                funFact: "🦘 A Austrália tem mais cangurus do que pessoas! Eles não sabem pular para trás!",
                continent: "oceania"
            },
            nova_zelandia: {
                id: "nova_zelandia",
                code: "NZL",
                name: "Nova Zelândia",
                flag: "🇳🇿",
                capital: "Wellington",
                language: "Inglês e Maori",
                population: "5.1 milhões",
                currency: "Dólar Neozelandês (NZD)",
                history: "Habitada pelos Maori, colonizada pelos britânicos. Cenário de O Senhor dos Anéis.",
                culture: "Cultura Maori, rúgbi (All Blacks), bungee jump, e kiwis.",
                funFact: "🥝 Primeiro país a dar voto às mulheres (1893)! Tem mais ovelhas do que pessoas.",
                continent: "oceania"
            },
            fiji: {
                id: "fiji",
                code: "FJI",
                name: "Fiji",
                flag: "🇫🇯",
                capital: "Suva",
                language: "Inglês, Fijiano e Hindi",
                population: "0.9 milhões",
                currency: "Dólar Fijiano (FJD)",
                history: "Arquipélago no Pacífico Sul, foi colônia britânica até 1970.",
                culture: "Cultura polinésia, kava, danças de fogo, e hospitalidade calorosa.",
                funFact: "🌺 Fiji é conhecida como o 'coração do Pacífico' por sua localização.",
                continent: "oceania"
            },
            
            // África
            africa_do_sul: {
                id: "africa_do_sul",
                code: "ZAF",
                name: "África do Sul",
                flag: "🇿🇦",
                capital: "Pretória",
                language: "11 oficiais, incluindo Inglês",
                population: "60.1 milhões",
                currency: "Rand (ZAR)",
                history: "Marcada pelo apartheid. Nelson Mandela foi o primeiro presidente negro.",
                culture: "Safáris, Big Five, vinhedos, diversidade étnica, e rúgbi.",
                funFact: "🌈 A África do Sul tem 3 capitais! Abriga a maior cratera de impacto do mundo.",
                continent: "africa"
            },
            nigeria: {
                id: "nigeria",
                code: "NGA",
                name: "Nigéria",
                flag: "🇳🇬",
                capital: "Abuja",
                language: "Inglês (oficial)",
                population: "206.1 milhões",
                currency: "Naira (NGN)",
                history: "País mais populoso da África. Colônia britânica até 1960.",
                culture: "Nollywood (2ª maior indústria de filmes), Afrobeat, e diversidade étnica.",
                funFact: "🎬 Nollywood produz cerca de 2.500 filmes por ano!",
                continent: "africa"
            },
            gana: {
                id: "gana",
                code: "GHA",
                name: "Gana",
                flag: "🇬🇭",
                capital: "Acra",
                language: "Inglês (oficial)",
                population: "31.0 milhões",
                currency: "Cedi (GHS)",
                history: "Primeiro país da África Subsaariana a conquistar independência (1957).",
                culture: "Tecidos Kente, castelos de escravos, futebol e hospitalidade.",
                funFact: "⭐ O Lago Volta é o maior lago artificial do mundo em área superficial!",
                continent: "africa"
            },
            quenia: {
                id: "quenia",
                code: "KEN",
                name: "Quênia",
                flag: "🇰🇪",
                capital: "Nairóbi",
                language: "Inglês e Suaíli",
                population: "53.8 milhões",
                currency: "Xelim Queniano (KES)",
                history: "Berço da humanidade, com fósseis no Vale do Rift.",
                culture: "Safáris no Masai Mara, cultura Maasai, e atletas de longa distância.",
                funFact: "🦁 Os Maasai são conhecidos por saltarem verticalmente (dança adumu)!",
                continent: "africa"
            },
            uganda: {
                id: "uganda",
                code: "UGA",
                name: "Uganda",
                flag: "🇺🇬",
                capital: "Kampala",
                language: "Inglês e Suaíli",
                population: "45.7 milhões",
                currency: "Xelim Ugandense (UGX)",
                history: "Conhecida como 'Pérola da África' por Winston Churchill.",
                culture: "Gorilas da montanha, fonte do Rio Nilo, e música vibrante.",
                funFact: "🦍 Uganda tem mais de 50% dos gorilas da montanha do mundo!",
                continent: "africa"
            },
            tanzania: {
                id: "tanzania",
                code: "TZA",
                name: "Tanzânia",
                flag: "🇹🇿",
                capital: "Dodoma",
                language: "Inglês e Suaíli",
                population: "59.7 milhões",
                currency: "Xelim Tanzaniano (TZS)",
                history: "Formada pela união de Tanganica e Zanzibar em 1964.",
                culture: "Monte Kilimanjaro, Serengeti, Zanzibar, e cultura Suaíli.",
                funFact: "🏔️ O Kilimanjaro tem gelo no topo apesar de estar na linha do Equador!",
                continent: "africa"
            },
            zambia: {
                id: "zambia",
                code: "ZMB",
                name: "Zâmbia",
                flag: "🇿🇲",
                capital: "Lusaka",
                language: "Inglês (oficial)",
                population: "18.4 milhões",
                currency: "Kwacha (ZMW)",
                history: "Foi a Rodésia do Norte britânica. Independente desde 1964.",
                culture: "Cataratas Vitória, safáris, e cultura tradicional.",
                funFact: "💧 As Cataratas Vitória são o dobro da altura do Niágara!",
                continent: "africa"
            },
            botswana: {
                id: "botswana",
                code: "BWA",
                name: "Botswana",
                flag: "🇧🇼",
                capital: "Gaborone",
                language: "Inglês (oficial)",
                population: "2.3 milhões",
                currency: "Pula (BWP)",
                history: "Uma das democracias mais estáveis da África.",
                culture: "Delta do Okavango, deserto do Kalahari, e conservação de elefantes.",
                funFact: "🐘 Botswana tem a maior população de elefantes da África - cerca de 130.000!",
                continent: "africa"
            },
            
            // Caribe
            jamaica: {
                id: "jamaica",
                code: "JAM",
                name: "Jamaica",
                flag: "🇯🇲",
                capital: "Kingston",
                language: "Inglês (Patois Jamaicano)",
                population: "2.9 milhões",
                currency: "Dólar Jamaicano (JMD)",
                history: "Berço do reggae e de Bob Marley. Independente em 1962.",
                culture: "Reggae, Bob Marley, Usain Bolt, culinária jerk, e Rastafari.",
                funFact: "🏃‍♂️ A Jamaica tem o maior número de medalhas olímpicas per capita!",
                continent: "americas"
            },
            bahamas: {
                id: "bahamas",
                code: "BHS",
                name: "Bahamas",
                flag: "🇧🇸",
                capital: "Nassau",
                language: "Inglês",
                population: "0.4 milhões",
                currency: "Dólar Bahamense (BSD)",
                history: "Arquipélago de 700 ilhas. Colônia britânica até 1973.",
                culture: "Porcos que nadam, resorts de luxo, e festival Junkanoo.",
                funFact: "🐷 Em Bahamas, há uma ilha chamada 'Pig Beach' onde porcos nadam no mar!",
                continent: "americas"
            },
            
            // Ásia
            filipinas: {
                id: "filipinas",
                code: "PHL",
                name: "Filipinas",
                flag: "🇵🇭",
                capital: "Manila",
                language: "Inglês e Filipino",
                population: "109.6 milhões",
                currency: "Peso Filipino (PHP)",
                history: "Colônia espanhola e depois americana. Terceiro maior país de língua inglesa.",
                culture: "Praias paradisíacas, hospitalidade famosa, karaokê, e culinária adobo.",
                funFact: "🎤 As Filipinas têm a maior taxa de entusiastas de karaokê do mundo!",
                continent: "asia"
            },
            singapura: {
                id: "singapura",
                code: "SGP",
                name: "Singapura",
                flag: "🇸🇬",
                capital: "Cingapura",
                language: "Inglês, Mandarim, Malaio, Tamil",
                population: "5.7 milhões",
                currency: "Dólar de Cingapura (SGD)",
                history: "Cidade-estado independente da Malásia desde 1965.",
                culture: "Gardens by the Bay, Marina Bay Sands, comida de rua, e limpeza impecável.",
                funFact: "🌳 Singapura é uma cidade-estado e uma ilha. Proibir chiclete foi lei até 2004!",
                continent: "asia"
            },
            india: {
                id: "india",
                code: "IND",
                name: "Índia",
                flag: "🇮🇳",
                capital: "Nova Deli",
                language: "Hindi e Inglês",
                population: "1.38 bilhão",
                currency: "Rúpia Indiana (INR)",
                history: "Berço de civilizações milenares. Colônia britânica até 1947.",
                culture: "Danças clássicas, ioga, culinária com especiarias, Taj Mahal.",
                funFact: "🕌 O Taj Mahal muda de cor dependendo da hora do dia!",
                continent: "asia"
            },
            malasia: {
                id: "malasia",
                code: "MYS",
                name: "Malásia",
                flag: "🇲🇾",
                capital: "Kuala Lumpur",
                language: "Malaio (Inglês amplamente falado)",
                population: "32.4 milhões",
                currency: "Ringgit (MYR)",
                history: "Federação de estados malaios. Colônia britânica até 1957.",
                culture: "Torres Petronas, praias paradisíacas, e comida de rua.",
                funFact: "🏢 As Torres Petronas foram os edifícios mais altos do mundo de 1998 a 2004!",
                continent: "asia"
            }
        };
        
        // ============================================
        // FUNÇÕES PRINCIPAIS
        // ============================================
        
        let currentSelectedCountry = null;
        let currentFilter = "all";
        
        // Criar grid de países - SOMENTE SIGLAS
        function createCountriesGrid() {
            const grid = document.getElementById('countriesGrid');
            if (!grid) return;
            
            grid.innerHTML = '';
            
            // Lista de países em ordem alfabética
            const countryList = [
                { id: 'africa_do_sul', code: 'ZAF', name: 'África do Sul', continent: 'africa' },
                { id: 'australia', code: 'AUS', name: 'Austrália', continent: 'oceania' },
                { id: 'bahamas', code: 'BHS', name: 'Bahamas', continent: 'americas' },
                { id: 'botswana', code: 'BWA', name: 'Botswana', continent: 'africa' },
                { id: 'canada', code: 'CAN', name: 'Canadá', continent: 'americas' },
                { id: 'escocia', code: 'SCO', name: 'Escócia', continent: 'europe' },
                { id: 'eua', code: 'USA', name: 'Estados Unidos', continent: 'americas' },
                { id: 'fiji', code: 'FJI', name: 'Fiji', continent: 'oceania' },
                { id: 'filipinas', code: 'PHL', name: 'Filipinas', continent: 'asia' },
                { id: 'gana', code: 'GHA', name: 'Gana', continent: 'africa' },
                { id: 'india', code: 'IND', name: 'Índia', continent: 'asia' },
                { id: 'irlanda', code: 'IRL', name: 'Irlanda', continent: 'europe' },
                { id: 'jamaica', code: 'JAM', name: 'Jamaica', continent: 'americas' },
                { id: 'malasia', code: 'MYS', name: 'Malásia', continent: 'asia' },
                { id: 'malta', code: 'MLT', name: 'Malta', continent: 'europe' },
                { id: 'nigeria', code: 'NGA', name: 'Nigéria', continent: 'africa' },
                { id: 'nova_zelandia', code: 'NZL', name: 'Nova Zelândia', continent: 'oceania' },
                { id: 'quenia', code: 'KEN', name: 'Quênia', continent: 'africa' },
                { id: 'reino_unido', code: 'GBR', name: 'Reino Unido', continent: 'europe' },
                { id: 'singapura', code: 'SGP', name: 'Singapura', continent: 'asia' },
                { id: 'tanzania', code: 'TZA', name: 'Tanzânia', continent: 'africa' },
                { id: 'uganda', code: 'UGA', name: 'Uganda', continent: 'africa' },
                { id: 'zambia', code: 'ZMB', name: 'Zâmbia', continent: 'africa' }
            ];
            
            // Filtrar por continente se necessário
            const filteredList = currentFilter === "all" 
                ? countryList 
                : countryList.filter(c => c.continent === currentFilter);
            
            filteredList.forEach(country => {
                const button = document.createElement('button');
                button.className = 'country-card-btn';
                button.setAttribute('data-country-id', country.id);
                button.onclick = () => showCountry(country.id, button);
                button.innerHTML = `
                    <span class="country-code">${country.code}</span>
                    <span class="country-full-name">${country.name}</span>
                `;
                grid.appendChild(button);
            });
        }
        
        // Mostrar informações do país (AQUI a BANDEIRA aparece)
        function showCountry(countryId, buttonElement) {
            const country = countriesData[countryId];
            
            if (!country) {
                showNotification('🌍 País em desenvolvimento! Em breve mais informações.', 'info');
                return;
            }
            
            // Remover seleção anterior
            if (currentSelectedCountry) {
                const prevButton = document.querySelector(`.country-card-btn[data-country-id="${currentSelectedCountry}"]`);
                if (prevButton) {
                    prevButton.classList.remove('selected');
                }
            }
            
            // Adicionar seleção ao novo país
            buttonElement.classList.add('selected');
            currentSelectedCountry = countryId;
            
            const panel = document.getElementById('countryInfoPanel');
            if (!panel) return;
            
            // Criar HTML do painel - A BANDEIRA aparece aqui em DESTAQUE
            panel.innerHTML = `
                <div class="country-header">
                    <div class="country-flag">${country.flag}</div>
                    <div class="country-title">
                        <h2>${country.name} (${country.code})</h2>
                        <p>📍 Capital: ${country.capital}</p>
                        <p>🗣️ Idiomas: ${country.language}</p>
                    </div>
                    <button class="close-info" onclick="closePanel()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="info-grid">
                    <div class="info-card">
                        <i class="fas fa-users"></i>
                        <h3>👥 População</h3>
                        <p>${country.population}</p>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-money-bill-wave"></i>
                        <h3>💰 Moeda</h3>
                        <p>${country.currency}</p>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-landmark"></i>
                        <h3>📜 História</h3>
                        <p>${country.history}</p>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-palette"></i>
                        <h3>🎭 Cultura</h3>
                        <p>${country.culture}</p>
                    </div>
                    <div class="info-card fun-fact">
                        <i class="fas fa-lightbulb"></i>
                        <h3>💡 Curiosidade</h3>
                        <p>${country.funFact}</p>
                    </div>
                </div>
            `;
            
            panel.classList.add('active');
            
            // Scroll suave até o painel
            setTimeout(() => {
                panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
            
            showNotification(`🌟 Explorando ${country.name}! ${country.flag}`, 'success');
        }
        
        // Fechar painel
        function closePanel() {
            const panel = document.getElementById('countryInfoPanel');
            if (panel) {
                panel.classList.remove('active');
            }
            
            // Remover seleção do país
            if (currentSelectedCountry) {
                const prevButton = document.querySelector(`.country-card-btn[data-country-id="${currentSelectedCountry}"]`);
                if (prevButton) {
                    prevButton.classList.remove('selected');
                }
                currentSelectedCountry = null;
            }
        }
        
        // Filtrar por continente
        function filterByContinent(continent) {
            currentFilter = continent;
            
            // Atualizar botões ativos
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.getAttribute('data-continent') === continent) {
                    btn.classList.add('active');
                }
            });
            
            // Recriar grid com o filtro
            createCountriesGrid();
            
            // Fechar painel ao filtrar
            closePanel();
            
            const continentNames = {
                'all': 'todos os países',
                'americas': 'Américas',
                'europe': 'Europa',
                'africa': 'África',
                'asia': 'Ásia',
                'oceania': 'Oceania'
            };
            
            showNotification(`🌎 Mostrando ${continentNames[continent]}`, 'info');
        }
        
        // Notificação
        function showNotification(message, type = 'success') {
            const oldNotifications = document.querySelectorAll('.toast-notification');
            oldNotifications.forEach(n => n.remove());
            
            const notification = document.createElement('div');
            notification.className = 'toast-notification';
            notification.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'}" style="color: var(--accent)"></i>
                <span>${message}</span>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
        
        // Inicializar página
        document.addEventListener('DOMContentLoaded', function() {
            createCountriesGrid();
            
            // Adicionar event listeners para os filtros
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const continent = btn.getAttribute('data-continent');
                    filterByContinent(continent);
                });
            });
            
            console.log('✅ Mapa interativo carregado com sucesso!');
            console.log(`📚 ${Object.keys(countriesData).length} países que falam inglês disponíveis`);
        });
    </script>
</body>
</html>