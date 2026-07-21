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
    <title>English Explorer - Mapa</title>
    <link href="\\sjb_server\Alunos\maria.vicari\Downloads\Design sem nome.png" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ===== RESET E VARIÁVEIS ===== */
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

        body.modal-open {
            overflow: hidden;
        }

        h1, h2, h3, .logo {
            font-family: 'Poppins', sans-serif;
        }

        /* ===== NAVBAR ===== */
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

        /* ===== HERO ===== */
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
        
        /* ===== MAPA ===== */
        .map-container {
            background: var(--warm-card);
            border-radius: var(--border-radius);
            padding: 20px;
            margin: 40px 0;
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }
        
        .map-stage {
            position: relative;
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            border-radius: 16px;
            overflow: hidden;
            background: linear-gradient(180deg, #EAF3FB 0%, #F8FBFF 100%);
        }

        .map-stage .interactive-world-map {
            width: 100%;
            aspect-ratio: 1000 / 520;
            display: block;
            border-radius: 16px;
            transition: transform 0.3s ease;
            background: linear-gradient(180deg, #EAF3FB 0%, #F8FBFF 100%);
        }
        
        .map-stage .interactive-world-map:hover {
            transform: scale(1.02);
        }

        .continent-shape {
            fill: #05070A;
            stroke: rgba(255, 255, 255, 0.82);
            stroke-width: 2.2;
            stroke-linejoin: round;
            cursor: pointer;
            transition: fill 0.25s ease, filter 0.25s ease, transform 0.25s ease;
        }

        .continent-shape:hover {
            fill: #2D3748;
            filter: drop-shadow(0 8px 10px rgba(12, 28, 48, 0.22));
        }

        .continent-shape.active {
            filter: drop-shadow(0 10px 14px rgba(12, 28, 48, 0.28));
        }

        .continent-shape[data-continent="americas"].active {
            fill: #2774D9;
        }

        .continent-shape[data-continent="europe"].active {
            fill: #E8689A;
        }

        .continent-shape[data-continent="africa"].active {
            fill: #F3E95A;
        }

        .continent-shape[data-continent="asia"].active {
            fill: #E23822;
        }

        .continent-shape[data-continent="oceania"].active {
            fill: #FF8A3D;
        }

        .antarctica-shape {
            fill: rgba(255, 255, 255, 0.96);
            stroke: rgba(97, 128, 150, 0.35);
            stroke-width: 2;
        }

        .map-country-highlight {
            fill: #FFF06A;
            stroke: #ffffff;
            stroke-width: 4;
            opacity: 0;
            filter: drop-shadow(0 4px 8px rgba(15, 23, 42, 0.28));
            pointer-events: none;
            transition: opacity 0.22s ease;
        }

        .map-country-highlight.active {
            opacity: 0.95;
        }

        .continent-label {
            fill: var(--text-dark);
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 700;
            text-anchor: middle;
            pointer-events: none;
        }

        .map-flag-marker {
            position: absolute;
            width: 64px;
            padding: 5px;
            background: var(--warm-card);
            border: 3px solid var(--accent);
            border-radius: 14px;
            box-shadow: var(--shadow-lg);
            transform: translate(-50%, -100%);
            display: none;
            z-index: 6;
            pointer-events: none;
        }

        .map-flag-marker.active {
            display: block;
            animation: markerPop 0.28s ease;
        }

        .map-flag-marker::after {
            content: "";
            position: absolute;
            left: 50%;
            bottom: -10px;
            width: 14px;
            height: 14px;
            background: var(--accent);
            transform: translateX(-50%) rotate(45deg);
            border-radius: 3px;
        }

        .map-flag-marker img {
            width: 100%;
            height: 40px;
            object-fit: cover;
            border-radius: 9px;
            display: block;
        }

        .map-flag-marker span {
            display: none;
            font-size: 2rem;
            line-height: 1;
            text-align: center;
        }

        .map-selected-name {
            position: absolute;
            left: 50%;
            bottom: 12px;
            transform: translateX(-50%);
            background: rgba(255, 255, 255, 0.92);
            color: var(--primary);
            border: 1px solid rgba(74, 111, 165, 0.14);
            border-radius: 999px;
            padding: 8px 16px;
            font-weight: 700;
            box-shadow: var(--shadow-sm);
            opacity: 0;
            transition: opacity 0.25s ease;
            pointer-events: none;
        }

        .map-selected-name.active {
            opacity: 1;
        }

        @keyframes markerPop {
            from {
                opacity: 0;
                transform: translate(-50%, -86%) scale(0.8);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -100%) scale(1);
            }
        }
        
        /* ===== PAÍSES ===== */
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
            gap: 8px;
            font-weight: 700;
            color: var(--text-dark);
            position: relative;
            overflow: hidden;
        }
        
        .country-card-btn:hover {
            background: var(--accent);
            transform: translateY(-5px) scale(1.05);
            box-shadow: var(--shadow-lg);
            color: white;
        }
        
        .country-flag-icon {
            font-size: 3.2rem;
            display: block;
            line-height: 1;
        }

        .country-flag-sticker {
            width: 72px;
            height: 52px;
            border-radius: 12px;
            background: white;
            border: 1px solid rgba(74, 111, 165, 0.14);
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .country-flag-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .country-flag-fallback {
            display: none;
            font-size: 2.4rem;
            line-height: 1;
        }
        
        .country-code {
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        .country-full-name {
            font-size: 0.78rem;
            font-weight: 500;
            opacity: 1;
            transition: opacity 0.3s ease;
            line-height: 1.2;
            min-height: 2.2em;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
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
        
        /* ===== MODAL ===== */
        .country-info-panel {
            position: fixed;
            inset: 0;
            background: rgba(44, 62, 78, 0.68);
            backdrop-filter: blur(6px);
            padding: 28px;
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 3000;
            animation: fadeIn 0.25s ease;
        }
        
        .country-info-panel.active {
            display: flex;
        }

        .country-modal {
            width: min(980px, 100%);
            max-height: min(86vh, 900px);
            background: var(--warm-card);
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow-lg);
            overflow-y: auto;
            animation: modalIn 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .country-modal::-webkit-scrollbar {
            width: 8px;
        }

        .country-modal::-webkit-scrollbar-track {
            background: var(--soft-gray);
            border-radius: 10px;
        }

        .country-modal::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 10px;
        }

        .country-modal::-webkit-scrollbar-thumb:hover {
            background: var(--accent-dark);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(24px) scale(0.98);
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
            flex-shrink: 0;
        }
        
        .country-flag {
            background: var(--soft-gray);
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            width: 140px;
            height: 96px;
            text-align: center;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .country-flag .country-flag-fallback {
            font-size: 4rem;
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
            width: 44px;
            height: 44px;
            background: var(--soft-gray);
            border: 1px solid rgba(74, 111, 165, 0.15);
            border-radius: 50%;
            font-size: 1.2rem;
            cursor: pointer;
            color: var(--text-soft);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .close-info:hover {
            color: var(--accent);
            transform: rotate(90deg);
        }
        
        .country-body {
            flex: 1;
            overflow-y: auto;
            padding-right: 5px;
            max-height: 500px;
        }

        .country-body::-webkit-scrollbar {
            width: 6px;
        }

        .country-body::-webkit-scrollbar-track {
            background: var(--soft-gray);
            border-radius: 8px;
        }

        .country-body::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 8px;
        }

        .country-body::-webkit-scrollbar-thumb:hover {
            background: var(--accent-dark);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            align-items: start;
        }

        .info-card {
            background: var(--soft-gray);
            padding: 14px 16px;
            border-radius: var(--border-radius-sm);
            transition: all 0.3s ease;
            text-align: left;
        }

        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-sm);
        }

        .info-card i {
            font-size: 1.5rem;
            color: var(--accent);
            margin-bottom: 8px;
        }

        .info-card h3 {
            color: var(--primary);
            margin-bottom: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: -0.2px;
        }

        .info-card p {
            color: var(--text-soft);
            line-height: 1.6;
            font-size: 0.85rem;
            margin: 0;
        }

        .info-card:first-child p,
        .info-card:nth-child(2) p {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary);
            margin-top: 4px;
        }

        .info-card:nth-child(3),
        .info-card:nth-child(4),
        .info-card.fun-fact {
            grid-column: 1 / -1;
        }

        .fun-fact {
            background: linear-gradient(135deg, rgba(232, 184, 107, 0.1), rgba(74, 111, 165, 0.1));
            border-left: 3px solid var(--accent);
        }

        .fun-fact i {
            color: var(--accent);
        }

        .scroll-indicator {
            text-align: center;
            padding: 8px;
            color: var(--text-soft);
            font-size: 0.8rem;
            opacity: 0.6;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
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
        
        /* ===== FOOTER ===== */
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
        
        /* ===== RESPONSIVIDADE ===== */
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

            .map-container {
                padding: 12px;
            }

            .map-flag-marker {
                width: 48px;
                padding: 4px;
                border-width: 2px;
                border-radius: 10px;
            }

            .map-flag-marker img {
                height: 30px;
                border-radius: 7px;
            }

            .map-selected-name {
                bottom: 8px;
                max-width: calc(100% - 24px);
                padding: 6px 10px;
                font-size: 0.75rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .country-info-panel {
                padding: 14px;
                align-items: flex-start;
                overflow-y: auto;
            }

            .country-modal {
                max-height: 90vh;
                margin: 18px 0;
                padding: 20px;
                border-radius: 18px;
            }
            
            .country-header {
                flex-direction: column;
                text-align: center;
                gap: 12px;
            }

            .country-flag {
                width: 120px;
                height: 82px;
            }
            
            .country-body {
                max-height: 400px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .info-card {
                padding: 12px 14px;
            }
            
            .info-card h3 {
                font-size: 0.9rem;
            }
            
            .info-card p {
                font-size: 0.8rem;
            }
            
            .countries-grid {
                grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
                gap: 15px;
            }
            
            .country-card-btn {
                padding: 15px 10px;
            }
            
            .country-flag-icon {
                font-size: 2.6rem;
            }

            .country-flag-sticker {
                width: 60px;
                height: 44px;
                border-radius: 10px;
            }

            .country-flag-fallback {
                font-size: 2rem;
            }
            
            .country-full-name {
                font-size: 0.68rem;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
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
                    <a href="mapa.php" class="active">Mapa</a>
                    <div class="games-menu">
                        <button type="button" class="games-menu-button">
                            <i class="fas fa-gamepad"></i> Jogos <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="games-dropdown">
                            <a href="quizz.php"><i class="fas fa-question-circle"></i> Quizz</a>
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
            <h1>🌎 English Speaking Countries</h1>
        </div>
    </section>
    
    <div class="container">
        <div class="map-container">
            <div class="map-stage" id="mapStage">
                <svg class="interactive-world-map" id="worldMap" viewBox="0 0 1000 520" role="img" aria-label="Mapa mundi interativo">
                    <defs>
                        <path id="americasPath" d="M38 147 C68 108 118 102 162 88 C215 61 278 70 326 108 C363 137 349 183 310 203 C275 221 273 252 304 272 C335 294 331 328 296 342 C260 356 222 336 207 302 C192 268 162 252 129 242 C88 230 58 201 38 147 Z M326 51 C365 28 423 39 438 77 C451 111 415 142 371 134 C333 127 307 84 326 51 Z M182 249 C225 252 258 274 271 307 C252 317 223 303 203 286 C190 275 181 264 182 249 Z M247 309 C282 322 308 349 310 388 C313 431 279 456 267 496 C258 525 220 511 216 474 C213 432 177 399 190 362 C199 335 217 316 247 309 Z" />
                        <path id="europePath" d="M417 141 C445 113 497 109 535 134 C562 152 566 178 543 194 C510 215 459 196 423 176 C403 165 400 151 417 141 Z M384 140 C402 130 422 136 428 153 C411 162 389 160 378 149 C376 145 379 142 384 140 Z M456 116 C468 101 493 99 507 112 C492 122 471 124 456 116 Z" />
                        <path id="africaPath" d="M468 201 C529 193 584 230 598 293 C612 356 580 428 529 468 C488 444 455 375 442 315 C431 265 431 222 468 201 Z M548 221 C581 229 611 252 635 286 C615 294 593 288 572 268 C555 252 545 238 548 221 Z M613 382 C634 392 636 424 616 445 C602 427 601 401 613 382 Z" />
                        <path id="asiaPath" d="M545 128 C623 68 768 67 912 103 C966 117 985 157 948 193 C919 221 866 219 846 249 C824 280 778 274 744 252 C713 232 696 242 684 277 C668 317 626 308 615 265 C606 232 581 227 553 212 C522 195 513 153 545 128 Z M610 285 C637 299 657 335 645 375 C620 354 604 321 610 285 Z M697 276 C736 282 781 315 798 355 C751 352 704 322 697 276 Z M808 273 C837 277 866 296 880 327 C847 325 815 305 808 273 Z" />
                        <path id="oceaniaPath" d="M758 356 C811 333 893 347 927 390 C954 424 930 467 880 471 C822 475 762 438 742 397 C733 379 740 365 758 356 Z M831 313 C858 309 884 321 899 342 C862 344 839 333 831 313 Z M923 454 C945 458 964 477 970 501 C941 499 922 480 923 454 Z" />
                        <path id="antarcticaPath" d="M158 497 C246 474 337 489 421 474 C510 458 602 481 689 468 C778 454 862 486 964 471 L1000 520 L0 520 L0 507 C52 514 103 512 158 497 Z" />
                        <clipPath id="worldLandClip">
                            <use href="#americasPath" />
                            <use href="#europePath" />
                            <use href="#africaPath" />
                            <use href="#asiaPath" />
                            <use href="#oceaniaPath" />
                        </clipPath>
                    </defs>
                    <rect width="1000" height="520" fill="url(#oceanGradient)" />
                    <defs>
                        <linearGradient id="oceanGradient" x1="0" x2="1" y1="0" y2="1">
                            <stop offset="0%" stop-color="#D8ECFF" />
                            <stop offset="55%" stop-color="#EEF9FF" />
                            <stop offset="100%" stop-color="#D9F5F2" />
                        </linearGradient>
                    </defs>
                    <use class="antarctica-shape" href="#antarcticaPath" />
                    <g class="continent-shape" data-continent="americas" aria-label="Américas" tabindex="-1"><use href="#americasPath" /></g>
                    <g class="continent-shape" data-continent="europe" aria-label="Europa" tabindex="-1"><use href="#europePath" /></g>
                    <g class="continent-shape" data-continent="africa" aria-label="África" tabindex="-1"><use href="#africaPath" /></g>
                    <g class="continent-shape" data-continent="asia" aria-label="Ásia" tabindex="-1"><use href="#asiaPath" /></g>
                    <g class="continent-shape" data-continent="oceania" aria-label="Oceania" tabindex="-1"><use href="#oceaniaPath" /></g>
                    <ellipse class="map-country-highlight" id="countryLandHighlight" cx="0" cy="0" rx="0" ry="0" clip-path="url(#worldLandClip)" />
                </svg>
                <div class="map-flag-marker" id="mapFlagMarker" aria-hidden="true">
                    <img id="mapFlagImage" src="" alt="" onerror="this.style.display='none'; document.getElementById('mapFlagFallback').style.display='block';">
                    <span id="mapFlagFallback"></span>
                </div>
                <div class="map-selected-name" id="mapSelectedName"></div>
            </div>
        </div>
        
        <div class="stats-banner">
            <span>🗣️ Países que falam inglês para você explorar!</span>
        </div>
        
        <div class="countries-section">
            <h2 class="section-title">
                <i class="fas fa-globe-americas"></i> Escolha um País
            </h2>
          
            <div class="filter-buttons">
                <button class="filter-btn active" data-continent="all">🌍 Todos</button>
                <button class="filter-btn" data-continent="americas">🌎 Américas</button>
                <button class="filter-btn" data-continent="europe">🌍 Europa</button>
                <button class="filter-btn" data-continent="africa">🌍 África</button>
                <button class="filter-btn" data-continent="asia">🌏 Ásia</button>
                <button class="filter-btn" data-continent="oceania">🌊 Oceania</button>
            </div>
            
            <div class="countries-grid" id="countriesGrid">
            </div>
        </div>
        
        <div id="countryInfoPanel" class="country-info-panel">
        </div>
    </div>
    
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 English Explorer - Aprenda inglês de forma divertida!</p>
        </div>
    </footer>

    <script>
        const countriesData = {
            eua: {
                id: "eua", code: "USA", name: "Estados Unidos", flag: "🇺🇸",
                capital: "Washington, D.C.", language: "Inglês (de facto)", population: "331.9 milhões", currency: "Dólar Americano (USD)",
                history: "Os Estados Unidos declararam independência do Reino Unido em 4 de julho de 1776. A Guerra da Independência (1775-1783) foi um marco na história mundial. Após a Guerra Civil (1861-1865), o país se tornou uma potência industrial. Durante a Segunda Guerra Mundial, os EUA emergiram como uma superpotência global, ao lado da União Soviética. A Guerra Fria (1947-1991) moldou a política externa americana. O país também liderou a corrida espacial, com o pouso na Lua em 1969. Atualmente, é a maior economia do mundo e uma das nações mais influentes, conhecida como 'terra das oportunidades' e símbolo da democracia moderna.",
                culture: "A cultura americana é diversa e influente globalmente, especialmente em música (jazz, blues, rock, hip-hop), cinema (Hollywood é a capital mundial do cinema), literatura (Mark Twain, Hemingway, Fitzgerald), artes plásticas (Andy Warhol, pop art) e tecnologia (Silicon Valley). O país é conhecido pelo 'American Dream', feriados como Thanksgiving e 4 de Julho, esportes como futebol americano, basquete (NBA) e beisebol (MLB), além de fast food, road trips, e parques nacionais deslumbrantes como o Grand Canyon e Yellowstone.",
                funFact: "🗽 Os EUA não têm um idioma oficial declarado em nível federal! A Estátua da Liberdade foi um presente da França em 1886 e sua cor original era marrom cobre, que oxidou para o verde atual. A bandeira americana foi desenhada por um estudante de 17 anos! A Casa Branca tem 132 cômodos, 35 banheiros e 6 andares. O Monte Rushmore tem 18 metros de altura em cada rosto dos presidentes.",
                continent: "americas"
            },
            canada: {
                id: "canada", code: "CAN", name: "Canadá", flag: "🇨🇦",
                capital: "Ottawa", language: "Inglês e Francês", population: "38.2 milhões", currency: "Dólar Canadense (CAD)",
                history: "Originalmente habitada por povos indígenas por mais de 12.000 anos, foi colonizada por franceses (a partir de 1534) e britânicos (a partir de 1763). Tornou-se um domínio britânico em 1867 com a Confederação, conquistando independência gradualmente até 1982, com a Lei da América do Norte Britânica. O país desempenhou papéis importantes na Primeira e Segunda Guerras Mundiais, especialmente na Batalha da Normandia. O Canadá é conhecido por sua política de multiculturalismo oficial desde 1971.",
                culture: "Famoso por hóquei no gelo (esporte nacional), xarope de bordo (símbolo nacional), poutine (prato típico de batatas fritas com molho e queijo), belezas naturais (Montanhas Rochosas, Cataratas do Niágara, Banff), estilo de vida multicultural e pacífico. Celebrações como o Canada Day (1º de julho) e invernos rigorosos moldam a identidade canadense. A música é representada por artistas como Celine Dion, Drake e Justin Bieber. O país também é conhecido por sua produção de uísque de centeio.",
                funFact: "🍁 O Canadá tem mais lagos que o resto do mundo combinado! São mais de 2 milhões de lagos, cobrindo cerca de 9% do território. A fronteira Canadá-EUA é a maior fronteira internacional do mundo, com 8.891 km. A cidade de Churchill, em Manitoba, é conhecida como a 'Capital Mundial dos Ursos Polares'. O Canadá produziu mais xarope de bordo do que qualquer outro país - 71% da produção mundial! O nome 'Canadá' vem da palavra indígena 'kanata', que significa 'aldeia'.",
                continent: "americas"
            },
            reino_unido: {
                id: "reino_unido", code: "GBR", name: "Reino Unido", flag: "🇬🇧",
                capital: "Londres", language: "Inglês", population: "67.2 milhões", currency: "Libra Esterlina (GBP)",
                history: "Berço da Revolução Industrial (século XVIII) e o maior império da história, que chegou a cobrir cerca de 25% da superfície terrestre. O inglês se originou aqui, a partir das línguas germânicas. A história inclui a conquista normanda de 1066, a Magna Carta de 1215, a formação do Parlamento, o reinado de Henrique VIII e a criação da Igreja Anglicana, o Império Britânico, as duas Guerras Mundiais e o pós-guerra com o declínio imperial. O Reino Unido deixou a União Europeia em 2020 (Brexit), mantendo sua posição como potência global.",
                culture: "Conhecido por Shakespeare (considerado o maior escritor da língua inglesa), The Beatles (fenômeno musical global), teatros da West End, troca da guarda real, chá das cinco (tradicional 'afternoon tea'), pubs históricos, universidades de prestígio como Oxford e Cambridge, literatura (Charles Dickens, Jane Austen, J.K. Rowling), cinema (Harry Potter, James Bond), esportes como futebol (Premier League), rúgbi, críquete e tênis (Wimbledon).",
                funFact: "🔔 O Big Ben é o nome do sino, não da torre! A torre chama-se Elizabeth Tower. O Reino Unido dirige do lado esquerdo da estrada, tradição que remonta às carruagens medievais. A Rainha Elizabeth II foi a monarca com o reinado mais longo da história britânica (70 anos). Londres tem mais de 170 museus, incluindo o British Museum que abriga a Pedra de Roseta. O metrô de Londres é o mais antigo do mundo (1863).",
                continent: "europe"
            },
            irlanda: {
                id: "irlanda", code: "IRL", name: "Irlanda", flag: "🇮🇪",
                capital: "Dublin", language: "Inglês e Irlandês (Gaeilge)", population: "5.0 milhões", currency: "Euro (EUR)",
                history: "Conhecida como 'Ilha Esmeralda' por sua vegetação exuberante. Conquistou independência do Reino Unido em 1922, após a Guerra da Independência Irlandesa e o Tratado Anglo-Irlandês, mas a Irlanda do Norte permaneceu no Reino Unido. A Grande Fome da Batata (1845-1852) causou morte e emigração em massa, reduzindo a população pela metade. A constituição irlandesa foi adotada em 1937, e a república foi oficialmente declarada em 1949. O país passou por um 'Milagre Econômico' nas décadas de 1990 e 2000, tornando-se o 'Tigre Celta'.",
                culture: "Famosa por dança irlandesa (Riverdance), St. Patrick's Day (17 de março, feriado nacional celebrado mundialmente), pubs tradicionais com música ao vivo, literatura (quatro vencedores do Prêmio Nobel: W.B. Yeats, George Bernard Shaw, Samuel Beckett, Seamus Heaney), mitologia celta, fabricação de cerveja (Guinness, a stout mais famosa do mundo), uísque irlandês, culinária com batatas e ensopado irlandês, e hospitalidade calorosa ('craic').",
                funFact: "🍀 A Irlanda tem mais de 30.000 castelos! O trevo de três folhas (shamrock) é o símbolo nacional, usado por São Patrício para explicar a Santíssima Trindade. Halloween se originou na Irlanda, do festival celta Samhain. O rio Liffey em Dublin já foi usado para fazer cerveja Guinness. A Irlanda é o único país do mundo com um símbolo musical (a harpa) como símbolo nacional. O autor de Drácula, Bram Stoker, era irlandês!",
                continent: "europe"
            },
            escocia: {
                id: "escocia", code: "SCO", name: "Escócia", flag: "🏴󠁧󠁢󠁳󠁣󠁴󠁿",
                capital: "Edimburgo", language: "Inglês e Gaélico Escocês (Scottish Gaelic)", population: "5.4 milhões", currency: "Libra Esterlina (GBP)",
                history: "História rica de clãs (famílias tradicionais com seus próprios territórios e tartans) e guerras pela independência contra a Inglaterra, lideradas por William Wallace (Braveheart) e Robert the Bruce. A Escócia manteve seu próprio parlamento e sistema legal mesmo após a união com a Inglaterra em 1707 (Ato de União). O país votou para permanecer no Reino Unido no referendo de independência de 2014 (55% a 45%), mas o debate continua vivo. O Iluminismo Escocês do século XVIII produziu filósofos como David Hume e Adam Smith.",
                culture: "Conhecida por kilt (saia masculina tradicional), gaita de foles (bagpipes), uísque escocês (Scotch whisky, a bebida nacional), o Monstro do Lago Ness (Nessie), castelos medievais (Edimburgo Castle, Stirling), o esporte curling, culinária haggis (prato nacional feito com miúdos de carneiro), ceilidh (danças tradicionais), ovelhas nas Terras Altas, e festivais como o Edinburgh Festival Fringe (o maior festival de artes do mundo).",
                funFact: "🏰 O unicórnio é o animal nacional da Escócia! Tem mais de 790 ilhas, mas apenas 94 são habitadas. O uísque escocês é exportado para cerca de 200 mercados em todo o mundo. A Escócia tem o maior número de jogadores de golfe per capita do mundo - o golfe se originou aqui no século XV! O primeiro bombeiro do mundo foi registrado em Edimburgo em 1824. A bandeira escocesa (Saltire) é uma das mais antigas do mundo, datando do século IX.",
                continent: "europe"
            },
            malta: {
                id: "malta", code: "MLT", name: "Malta", flag: "🇲🇹",
                capital: "Valletta", language: "Inglês e Maltês (única língua semítica da União Europeia)", population: "0.5 milhões (514.000)", currency: "Euro (EUR)",
                history: "História que remonta a 5.900 a.C., com templos megalíticos mais antigos que as pirâmides do Egito e Stonehenge. Foi governada por fenícios, romanos, bizantinos, árabes (que influenciaram a língua maltesa), normandos, espanhóis, Cavaleiros de São João (Ordem de Malta, 1530-1798), franceses (com Napoleão) e britânicos (1814-1964). Malta desempenhou um papel crucial na Segunda Guerra Mundial, resistindo ao Cerco do Eixo e recebendo a Cruz de Jorge por sua bravura. Tornou-se independente em 1964 e república em 1974.",
                culture: "Ilhas paradisíacas com águas cristalinas, Cavaleiros de São João (também conhecidos como Cavaleiros Hospitalários), culinária mediterrânea (pastizzi, rabbit stew), festas religiosas anuais (festas com fogos de artifício), arquitetura barroca (Valletta é Patrimônio Mundial da UNESCO), os famosos templos megalíticos de Hagar Qim e Mnajdra, a capital Valletta (Capital Europeia da Cultura em 2018), e o Blue Lagoon em Comino, famoso por suas águas azul-turquesa.",
                funFact: "🏝️ Malta tem 365 igrejas, uma para cada dia do ano! O país tem mais de 7.000 anos de história, com alguns dos templos mais antigos do mundo. A língua maltesa tem origens árabes, mas usa o alfabeto latino. Malta foi premiada com a Cruz de Jorge (George Cross) por sua bravura na Segunda Guerra Mundial, e a cruz aparece na bandeira nacional. A cidade de Valletta é uma das capitais mais ensolaradas da Europa, com mais de 300 dias de sol por ano.",
                continent: "europe"
            },
            australia: {
                id: "australia", code: "AUS", name: "Austrália", flag: "🇦🇺",
                capital: "Camberra (Canberra)", language: "Inglês (Inglês Australiano)", population: "25.7 milhões", currency: "Dólar Australiano (AUD)",
                history: "Habitada por aborígenes australianos há mais de 60.000 anos, com uma das culturas contínuas mais antigas do mundo. Colonizada pelos britânicos em 1788, inicialmente como colônia penal (a Primeira Frota chegou em Botany Bay). A corrida do ouro na década de 1850 trouxe imigração em massa. Tornou-se uma federação em 1901 (Commonwealth of Australia), conquistando independência gradualmente do Reino Unido. O país lutou ao lado dos Aliados nas duas Guerras Mundiais, incluindo a campanha de Galípoli (1915), que se tornou um marco da identidade australiana.",
                culture: "Praias mundialmente famosas (Bondi, Gold Coast, Great Barrier Reef), esportes radicais, surf, cangurus e coalas, a culinária com vegemite (pasta de extrato de levedura, considerada um símbolo cultural), o outback australiano, o esporte cricket, rúgbi (Wallabies), futebol australiano (AFL), o Grande Oceano Rodoviário (Great Ocean Road), Uluru (Ayers Rock, monumento sagrado para os aborígenes), e a vibrante cena artística em Sydney e Melbourne, incluindo a Sydney Opera House.",
                funFact: "🦘 A Austrália tem mais cangurus do que pessoas - cerca de 50 milhões de cangurus! Eles não sabem pular para trás, por isso aparecem no brasão nacional. A Austrália é o único continente sem vulcões ativos. A Grande Barreira de Corais é a maior estrutura viva do mundo, visível do espaço. O país tem 10.685 praias - você poderia visitar uma nova praia todos os dias por 29 anos! O Dingo Fence tem 5.614 km, a cerca mais longa do mundo.",
                continent: "oceania"
            },
            nova_zelandia: {
                id: "nova_zelandia", code: "NZL", name: "Nova Zelândia", flag: "🇳🇿",
                capital: "Wellington", language: "Inglês, Maori (te reo Māori) e Língua de Sinais Neozelandesa", population: "5.1 milhões", currency: "Dólar Neozelandês (NZD)",
                history: "Habitada pelos Maori, que chegaram em canoas da Polinésia Oriental por volta de 1250-1300 d.C. O primeiro europeu a avistar a Nova Zelândia foi o holandês Abel Tasman em 1642, mas foi o capitão James Cook em 1769-70 que mapeou a costa. O Tratado de Waitangi (1840) entre a Coroa Britânica e chefes Maori é considerado o documento fundador do país. Tornou-se independente em 1907 como domínio britânico e totalmente independente em 1947. A Nova Zelândia foi pioneira em direitos sociais, sendo o primeiro país a dar voto às mulheres (1893) e estabelecer um estado de bem-estar social.",
                culture: "Cultura Maori (incluindo dança haka, tatuagens ta moko, entalhes em madeira), rúgbi (All Blacks, famosos pela haka pré-jogo), bungee jump (inventado por AJ Hackett em Queenstown), kiwis (a ave símbolo nacional e também o apelido dos neozelandeses), as paisagens deslumbrantes que serviram de locação para a trilogia O Senhor dos Anéis e O Hobbit (de Peter Jackson), glaciares, fiordes (Milford Sound), fontes termais em Rotorua, e a culinária com frutos do mar, cordeiro e pavlova (sobremesa disputada com a Austrália).",
                funFact: "🥝 Primeiro país a dar voto às mulheres (1893)! Tem mais ovelhas do que pessoas - cerca de 5 ovelhas por cada neozelandês! A Nova Zelândia tem o maior número de espécies de pinguins do mundo (13 espécies). O Monte Cook (Aoraki) é a montanha mais alta, com 3.724 metros. O país não tem cobras nativas! A cidade de Wellington é a capital mais ao sul do mundo. O Lago Taupo é na verdade uma caldeira vulcânica formada por uma erupção supermassiva há 26.500 anos.",
                continent: "oceania"
            },
            fiji: {
                id: "fiji", code: "FJI", name: "Fiji", flag: "🇫🇯",
                capital: "Suva", language: "Inglês, Fijiano e Hindi (Fiji Hindi)", population: "0.9 milhões (896.000)", currency: "Dólar Fijiano (FJD)",
                history: "Arquipélago no Pacífico Sul com 333 ilhas (cerca de 110 habitadas). Os primeiros colonizadores chegaram há cerca de 3.500 anos da Melanésia e Polinésia. Fiji foi descoberta por europeus em 1643 por Abel Tasman. Foi colônia britânica de 1874 a 1970. A Grã-Bretanha trouxe trabalhadores contratados indianos para as plantações de cana-de-açúcar entre 1879 e 1916, criando a significativa comunidade indo-fijiana. Fiji conquistou independência em 1970 e sofreu vários golpes de estado devido a tensões étnicas entre indígenas fijianos e indo-fijianos. Tornou-se uma república em 1987.",
                culture: "Cultura polinésia e melanésia, kava (bebida cerimonial feita da raiz de kava, com propriedades relaxantes), danças de fogo (fire walking - andar sobre brasas) e dança tradicional meke, cerimônias de apresentação do 'tabua' (dente de cachalote como oferenda), música com ukulele e guitarra, artesanato em madeira e cerâmica, hospitalidade calorosa ('Bula' é a saudação), resorts de luxo, mergulho excepcional, praias de areia branca, e culinária baseada em frutos do mar, taro, inhame e coco.",
                funFact: "🌺 Fiji é conhecida como o 'coração do Pacífico' por sua localização central no Pacífico Sul. A ilha de Taveuni é conhecida como o 'Jardim de Fiji' por sua exuberante vegetação tropical. O canibalismo foi praticado em Fiji até meados do século XIX - um navio missionário foi comido! A bebida kava é a bebida nacional e é consumida em cerimônias importantes. Fiji produziu ouro até 2016, quando a mina Vatukoula fechou. As Ilhas Fiji têm algumas das águas mais claras e coloridas do mundo para mergulho.",
                continent: "oceania"
            },
            africa_do_sul: {
                id: "africa_do_sul", code: "ZAF", name: "África do Sul", flag: "🇿🇦",
                capital: "Pretória (executiva), Cidade do Cabo (legislativa), Bloemfontein (judicial)", language: "11 oficiais, incluindo Inglês, Afrikaans, Zulu, Xhosa (língua dos cliques)", population: "60.1 milhões", currency: "Rand (ZAR)",
                history: "Marcada pelo apartheid (1948-1994), um sistema brutal de segregação racial institucionalizada. Nelson Mandela, preso por 27 anos, tornou-se o primeiro presidente negro eleito democraticamente em 1994, um marco na luta contra o racismo. A região foi habitada por povos indígenas por milênios (San, Khoikhoi, Bantu). Colonização holandesa (1652) e britânica (1795). As Guerras Anglo-Bôeres (1880-1881, 1899-1902) opuseram britânicos e descendentes de colonos holandeses (bôeres). O país é rico em recursos minerais, especialmente ouro e diamantes.",
                culture: "Safáris no Kruger National Park (Big Five: leão, leopardo, rinoceronte, elefante, búfalo), vinhedos de Stellenbosch e Franschhoek, diversidade étnica (11 línguas oficiais, conhecida como 'Nação Arco-Íris'), rúgbi (Springboks, campeões mundiais em 1995, 2007, 2019, 2023), música (jazz sul-africano, Ladysmith Black Mambazo), arte rupestre San, Robben Island (onde Mandela foi preso, Patrimônio Mundial), Table Mountain (Cidade do Cabo), e a culinária braai (churrasco sul-africano), bobotie e biltong (carne seca curada).",
                funFact: "🌈 A África do Sul tem 3 capitais! É o único país do mundo com três capitais diferentes. Abriga a maior cratera de impacto do mundo - a Cratera de Vredefort, com cerca de 300 km de diâmetro. O país tem uma planta chamado 'Welwitschia mirabilis' que pode viver mais de 1.000 anos. O Tugenops, um parente da girafa, é encontrado apenas na África do Sul. A Cidade do Cabo é cercada por duas montanhas: Table Mountain e Signal Hill. A África do Sul produziu cerca de 40% de todo o ouro já extraído na história da humanidade!",
                continent: "africa"
            },
            nigeria: {
                id: "nigeria", code: "NGA", name: "Nigéria", flag: "🇳🇬",
                capital: "Abuja (desde 1991, substituindo Lagos)", language: "Inglês (oficial), além de Yoruba, Igbo, Hausa e centenas de outras línguas", population: "206.1 milhões (país mais populoso da África)", currency: "Naira (NGN)",
                history: "País mais populoso da África. Colônia britânica até 1960. Lagos foi capital até 1991, quando Abuja se tornou a nova capital planejada. História rica com reinos antigos como o Reino de Nri, Império Oyo (yorubá), Império Benin (famoso pelas esculturas de bronze), Sultanato de Sokoto (hausa-fulani). Guerra Civil de Biafra (1967-1970) resultou em enorme perda de vidas. A Nigéria é uma das maiores economias da África, impulsionada pelo petróleo (membro da OPEP). Atualmente enfrenta desafios com o grupo terrorista Boko Haram no nordeste.",
                culture: "Nollywood (2ª maior indústria cinematográfica do mundo em número de filmes, atrás apenas de Bollywood na Índia), Afrobeat (gênero musical criado por Fela Kuti, que mistura jazz, funk e ritmos africanos), diversidade étnica com mais de 250 grupos étnicos, literatura (Chinua Achebe - 'Things Fall Apart', Wole Soyinka - Prêmio Nobel de Literatura 1986), moda com tecidos Ankara (padrões coloridos e vibrantes), culinária (jollof rice, egusi soup, suya - espetinho apimentado), e festivais tradicionais como o Durbar no norte.",
                funFact: "🎬 Nollywood produz cerca de 2.500 filmes por ano, mais de 50 por semana! A Nigéria tem a maior população de língua inglesa da África. O rio Níger, que dá nome ao país, é o terceiro maior rio da África. O país tem a maior diversidade de borboletas do mundo, com cerca de 1.000 espécies. A Nigéria tem mais de 500 línguas indígenas! O escritor Chinua Achebe recusou um prêmio do governo nigeriano por causa da situação política do país.",
                continent: "africa"
            },
            gana: {
                id: "gana", code: "GHA", name: "Gana", flag: "🇬🇭",
                capital: "Acra (Accra)", language: "Inglês (oficial), Akan, Ewe, Ga, Dagbani, etc.", population: "31.0 milhões", currency: "Cedi (GHS)",
                history: "Primeiro país da África Subsaariana a conquistar independência do colonialismo (1957), liderado por Kwame Nkrumah, ícone do pan-africanismo. O nome Gana foi adotado em homenagem ao antigo Império de Gana (embora não geograficamente relacionado). A região foi centro do comércio de ouro e escravos, com castelos-fortalezas na costa (Castelo de Cape Coast, Castelo de Elmina, Patrimônio Mundial da UNESCO). Nkrumah foi deposto por um golpe em 1966, seguido por períodos de instabilidade política até a democracia atual.",
                culture: "Tecidos Kente (tecido tradicional dos Akan, cada padrão tem um significado e era usado apenas pela realeza), castelos de escravos na Costa do Ouro (testemunhos do tráfico negreiro), futebol (Black Stars, primeira seleção africana a chegar às quartas de final de uma Copa do Mundo, em 2010), hospitalidade famosa, culinária (fufu com sopa de pimenta, jollof rice, banku, kelewele - banana-da-terra frita apimentada), festivais como Homowo (celebração da colheita) e Aboakyer (caça ao antílope), e música highlife e hiplife.",
                funFact: "⭐ O Lago Volta é o maior lago artificial do mundo em área superficial (8.502 km²). O Castelo de Cape Coast tem uma 'porta do não retorno' por onde os escravos passavam antes de serem embarcados para as Américas. A bandeira de Gana tem as cores pan-africanas (vermelho, amarelo, verde) e uma estrela negra de cinco pontas, símbolo da liberdade africana. O cedi (moeda) recebeu o nome de um tipo de concha usada como dinheiro antigamente. Gana é o segundo maior produtor de cacau do mundo, depois da Costa do Marfim.",
                continent: "africa"
            },
            quenia: {
                id: "quenia", code: "KEN", name: "Quênia", flag: "🇰🇪",
                capital: "Nairóbi (Nairobi)", language: "Inglês e Suaíli (Kiswahili)", population: "53.8 milhões", currency: "Xelim Queniano (KES)",
                history: "Berço da humanidade, com fósseis de hominídeos no Vale do Rift, incluindo o esqueleto de 'Lucy' (Australopithecus afarensis, 3,2 milhões de anos) descoberto em 1974. Colonizada pelos britânicos (East Africa Protectorate) desde 1895, tornou-se colônia em 1920. A rebelião Mau Mau (1952-1960) lutou contra o domínio colonial. Independência em 1963, com Jomo Kenyatta como primeiro presidente. Daniel arap Moi governou de 1978 a 2002, seguido por democracia multipartidária. O país é um importante destino turístico de safári.",
                culture: "Safáris no Masai Mara (cenário da Grande Migração anual de gnus e zebras, considerada uma das maiores espetáculos da natureza), cultura Maasai (guerreiros famosos por suas vestes vermelhas 'shuka', saltos verticais na dança adumu, e vida seminômade centrada no gado), atletas de longa distância (domínio mundial em corridas, especialmente nos 800m, 1.500m, 3.000m com obstáculos e maratona), praias em Mombaça (costa do Oceano Índico), culinária (nyama choma - carne assada, ugali - mingau de milho), e chá (Quênia é um dos maiores exportadores de chá do mundo).",
                funFact: "🦁 Os Maasai são conhecidos por saltarem verticalmente (dança adumu ou 'salto dos guerreiros') - quanto mais alto, maior a reputação! O Quênia tem mais de 60 parques nacionais e reservas. A capital Nairóbi é a única capital do mundo com um parque nacional dentro de seus limites (Nairobi National Park). O Lago Nakuru é famoso por seus flamingos rosa (milhares deles!). O Monte Quênia é o segundo pico mais alto da África (5.199 m).",
                continent: "africa"
            },
            uganda: {
                id: "uganda", code: "UGA", name: "Uganda", flag: "🇺🇬",
                capital: "Kampala", language: "Inglês e Suaíli (oficiais), mais de 40 línguas locais, incluindo Luganda", population: "45.7 milhões", currency: "Xelim Ugandense (UGX)",
                history: "Conhecida como 'Pérola da África' por Winston Churchill, impressionado com sua beleza natural. Protetorado britânico desde 1894, independente em 1962. História turbulenta sob os regimes de Idi Amin (1971-1979), um dos ditadores mais brutais da África, responsável por cerca de 300.000 mortes e pela expulsão de 80.000 asiáticos, e Milton Obote. Museveni governa desde 1986. A região do Buganda tem um reino tradicional com seu próprio parlamento ('Lukiiko') e o Kabaka (rei) como figura cultural.",
                culture: "Gorilas da montanha (no Parque Nacional de Bwindi, habitat de cerca de metade da população mundial de gorilas da montanha), fonte do Rio Nilo (o Nilo Branco começa no Lago Vitória, perto de Jinja - 'Fonte do Nilo'), música vibrante (Afrobeat, dancehall, reggae, e o cantor Eddy Kenzo), cultura com 56 tribos diferentes, o Reino de Buganda (maior reino tradicional, com o parlamento Lukiiko), culinária (matoke - bananas cozidas, groundnuts - amendoim, posho - mingau de milho, rolex - omelete enrolada em chapati), danças tradicionais (como a dança do leopardo dos Bagisu, e a dança real do Buganda, 'Kadodi').",
                funFact: "🦍 Uganda tem mais de 50% dos gorilas da montanha do mundo - cerca de 400 indivíduos! O Lago Vitória, compartilhado com Quênia e Tanzânia, é o segundo maior lago de água doce do mundo (68.800 km², atrás apenas do Lago Superior na América do Norte). Idi Amin se autodenominou 'Rei da Escócia' e 'Último Rei da Escócia'! O país é o maior consumidor de banana per capita do mundo (cada ugandense come cerca de 300 kg de banana por ano!). O rio Nilo tem 6.650 km, sendo o rio mais longo do mundo (disputado com o Amazonas).",
                continent: "africa"
            },
            tanzania: {
                id: "tanzania", code: "TZA", name: "Tanzânia", flag: "🇹🇿",
                capital: "Dodoma (oficial desde 1974, mas muitos escritórios permanecem em Dar es Salaam)", language: "Inglês e Suaíli (Kiswahili, língua nacional)", population: "59.7 milhões", currency: "Xelim Tanzaniano (TZS)",
                history: "Formada pela união de Tanganica (antiga colônia alemã, depois britânica) e Zanzibar (arquipélago histórico do comércio de especiarias e escravos, antigo sultanato) em 1964, após a revolução de Zanzibar. Tanganica foi o primeiro país africano a conquistar independência em 1961 sob Julius Nyerere, que promoveu a política socialista de Ujamaa (coletivização rural). Zanzibar tem seu próprio presidente e parlamento dentro da união. A região abriga Olduvai Gorge, o 'Berço da Humanidade', onde Louis e Mary Leakey descobriram fósseis de hominídeos ancestrais.",
                culture: "Monte Kilimanjaro (5.895 m, ponto mais alto da África e montanha independente mais alta do mundo, também conhecida como 'Uhuru Peak' - pico da liberdade), Serengeti National Park (famoso pela Grande Migração, uma das maiores concentrações de animais selvagens do mundo, com cerca de 1,5 milhão de gnus e 250.000 zebras), Zanzibar (ilhas das especiarias, cidade de Pedra - Stone Town, Patrimônio Mundial da UNESCO, berço do cantor Freddie Mercury - nascido Farrokh Bulsara), cultura Suaíli (mistura de influências africanas, árabes, persas e indianas), danças tradicionais, culinária (ugali, pilau, biryani, frutos do mar), e pintura Tinga Tinga (arte popular colorida e alegre).",
                funFact: "🏔️ O Kilimanjaro tem gelo no topo apesar de estar na linha do Equador, mas os glaciares estão derretendo rapidamente - alguns podem desaparecer até 2040! A Ilha de Zanzibar era conhecida como a 'Ilha das Especiarias' e produzia 90% do cravo-da-índia do mundo. O Lago Tanganica é o segundo lago mais profundo do mundo (1.470 m) e contém cerca de 17% da água doce da Terra. A cratera de Ngorongoro é a maior caldeira vulcânica intacta do mundo, com 260 km² e 610 m de profundidade, abrigando cerca de 25.000 animais selvagens.",
                continent: "africa"
            },
            zambia: {
                id: "zambia", code: "ZMB", name: "Zâmbia", flag: "🇿🇲",
                capital: "Lusaka", language: "Inglês (oficial), além de Bemba, Nyanja, Tonga, Lozi, etc.", population: "18.4 milhões", currency: "Kwacha (ZMW)",
                history: "Foi a Rodésia do Norte britânica, parte da Federação da Rodésia e Niassalândia (1953-1963). Liderada por Kenneth Kaunda, um dos líderes da independência africana, tornou-se independente em 1964, adotando o nome Zâmbia (em homenagem ao Rio Zambeze). Kaunda governou até 1991 como presidente, promovendo a filosofia do Humanismo Africano. O país fez a transição para a democracia multipartidária em 1991. A Zâmbia tem vastos recursos minerais, especialmente cobre, sendo um dos maiores produtores mundiais.",
                culture: "Cataratas Vitória (Mosi-oa-Tunya - 'A Fumaça que Troveja', na fronteira com o Zimbábue, Patrimônio Mundial da UNESCO, com 1.708 m de largura e 108 m de altura - dobro da altura do Niágara), safáris em parques nacionais (South Luangwa, Kafue, Lower Zambezi), cultura tradicional com 73 grupos étnicos, cerimônias tradicionais como Kuomboka (do povo Lozi, a 'saída da água' - migração do rei e seu povo das planícies alagadas para terras mais altas, uma grande celebração com canoas decoradas), culinária (nsima - mingau de milho, similar ao ugali, servido com molho de vegetais ou carne, kapenta - peixinhos secos, e lagosta do Zambeze), e esculturas em madeira e marfim (embora o comércio de marfim seja proibido).",
                funFact: "💧 As Cataratas Vitória são o dobro da altura do Niágara! O spray das cataratas pode ser visto a 50 km de distância. A Zâmbia tem um dos maiores lagos artificiais do mundo - Lago Kariba (compartilhado com o Zimbábue, com 5.580 km²). O Vale do Luangwa tem uma das maiores concentrações de vida selvagem da África. A águia-pescadora africana é a ave nacional. A Zâmbia é o segundo maior produtor de cobre da África (depois da República Democrática do Congo). O Rio Zambeze é o quarto maior rio da África (2.574 km).",
                continent: "africa"
            },
            botswana: {
                id: "botswana", code: "BWA", name: "Botswana", flag: "🇧🇼",
                capital: "Gaborone", language: "Inglês (oficial) e Setswana", population: "2.3 milhões", currency: "Pula (BWP) - 'pula' significa 'chuva' em Setswana, recurso precioso no deserto",
                history: "Uma das democracias mais estáveis e prósperas da África, raramente vista em golpes ou guerras civis. Protetorado britânico de Bechuanalândia até 1966. Seretse Khama, que havia se casado com uma mulher branca britânica (Ruth Williams) enfrentando forte oposição do apartheid sul-africano e do governo britânico, tornou-se o primeiro presidente, liderando o país para a independência e estabelecendo uma democracia duradoura. A descoberta de diamantes após a independência transformou Botswana de um dos países mais pobres do mundo para um dos de mais rápido crescimento econômico.",
                culture: "Delta do Okavango (um dos maiores deltas interiores do mundo, Patrimônio Mundial da UNESCO, inundação anual que atrai vida selvagem extraordinária, única por ser um delta que não desagua no mar), deserto do Kalahari (imensa savana seca, lar do povo San/Bushmen, os habitantes originais da África Austral, conhecidos por seu conhecimento da natureza, pinturas rupestres e línguas com cliques), conservação de elefantes (maior população de elefantes da África), safáris de classe mundial, culinária (seswaa - carne de boi desfiada, bogobe - mingau de sorgo, morogo - vegetais selvagens), artesanato em cestaria (especialmente do povo Bayei nas margens do Okavango, famosos por cestas de qualidade excepcional), e música (jazz e rock botswanense).",
                funFact: "🐘 Botswana tem a maior população de elefantes da África - cerca de 130.000, mais de um terço de todos os elefantes africanos! O Delta do Okavango é um dos poucos deltas interiores do mundo que não desagua no mar - a água simplesmente evapora. Botswana produziu o segundo maior diamante bruto já encontrado (1.758 quilates, 2021). O país tem o maior número de zebras migratórias da África (cerca de 25.000). O Deserto do Kalahari cobre 84% do território! As línguas San têm até 100 sons de clique diferentes!",
                continent: "africa"
            },
            jamaica: {
                id: "jamaica", code: "JAM", name: "Jamaica", flag: "🇯🇲",
                capital: "Kingston", language: "Inglês (oficial) e Patois Jamaicano (crioulo de base inglesa)", population: "2.9 milhões", currency: "Dólar Jamaicano (JMD)",
                history: "Berço do reggae e de Bob Marley, ícone da música mundial e do movimento Rastafari. Descoberta por Cristóvão Colombo em 1494, foi colônia espanhola até 1655, quando os britânicos a capturaram. Colônia britânica até a independência em 1962, mas permanece na Commonwealth. História marcada pela escravidão em plantações de cana-de-açúcar, rebeliões de escravos (como a Revolta de Natal em 1831, liderada por Samuel Sharpe, herói nacional), e a luta pela independência liderada por Alexander Bustamante e Norman Manley. O país é conhecido por seus velocistas de classe mundial.",
                culture: "Reggae (gênero musical criado nos anos 1960, com ritmos lentos e sincopados, letras sobre paz, amor, justiça social e fé Rastafari), Bob Marley (o artista mais famoso do país, ícone global), Usain Bolt (o homem mais rápido do mundo, com recordes mundiais nos 100m e 200m), culinária jerk (frango ou porco marinado em especiarias picantes e grelhado sobre brasas de pimenta), Rastafari (movimento religioso e cultural que vê Haile Selassie da Etiópia como messias, usa dreadlocks e cores vermelho, amarelo e verde, e promove o uso cerimonial da cannabis), praias paradisíacas (Montego Bay, Negril com suas famosas pôr do sol), rum jamaicano (como o Appleton Estate), e festival anual de reggae no verão.",
                funFact: "🏃‍♂️ A Jamaica tem o maior número de medalhas olímpicas per capita do mundo! Usain Bolt tem três recordes mundiais olímpicos. A Jamaica foi o primeiro país do Caribe a lançar um serviço postal (1688). A Blue Mountains produzem um dos cafés mais caros e raros do mundo (Jamaican Blue Mountain Coffee). A ilha tem mais igrejas por quilômetro quadrado do que qualquer outro país (cerca de 1.600). A dança 'dancehall' originou-se na Jamaica nos anos 1970. O Patois Jamaicano é uma mistura de inglês, espanhol, português e línguas africanas.",
                continent: "americas"
            },
            bahamas: {
                id: "bahamas", code: "BHS", name: "Bahamas", flag: "🇧🇸",
                capital: "Nassau", language: "Inglês (oficial)", population: "0.4 milhões (393.000)", currency: "Dólar Bahamense (BSD), fixado 1:1 com o dólar americano",
                history: "Arquipélago de 700 ilhas (apenas 30 habitadas) e mais de 2.000 pequenos ilhéus e recifes de coral. Cristóvão Colombo fez seu primeiro desembarque no Novo Mundo em San Salvador (Ilha de Watling) em 1492. Colônia britânica de 1718 até 1973, quando conquistou independência, mas permanece na Commonwealth. Nassau foi um refúgio para piratas no século XVIII, incluindo o famoso Barba Negra (Edward Teach). As Bahamas são um paraíso fiscal e destino turístico de luxo, com resorts e cassinos, atraindo celebridades e milionários de todo o mundo.",
                culture: "Porcos que nadam (Exuma, ilha conhecida como 'Pig Beach' - 'Big Major Cay', onde porcos selvagens nadam até os barcos dos turistas), resorts de luxo (Atlantis Paradise Island, Baha Mar, Sandals, com cassinos, aquários, parques aquáticos e campos de golfe), festival Junkanoo (desfile de rua colorido com fantasias elaboradas, música de tambores e buzinas, realizado em 26 de dezembro e 1º de janeiro, originado durante a era da escravidão como celebração de Natal permitida aos escravos), mergulho em recifes de coral (The Tongue of the Ocean - canal oceânico profundo entre as ilhas, com 3.000 m de profundidade, e a Barreira de Coral Andros, a terceira maior do mundo), culinária (conch - molusco gigante, servido frito, em salada ou sopa, considerado afrodisíaco), rum bahamense, e praias de areia rosa (Harbour Island, Pink Sands Beach, cor devido a organismos microscópicos chamados foraminíferos).",
                funFact: "🐷 Em Bahamas, há uma ilha chamada 'Pig Beach' (Big Major Cay) onde porcos nadam no mar com os turistas! Ninguém sabe exatamente como os porcos chegaram lá (teorias incluem naufrágios ou marinheiros que os deixaram). As Bahamas têm a água mais clara do mundo, com visibilidade de até 61 metros! O triângulo das Bermudas fica parcialmente nas Bahamas. A ilha de Andros tem a terceira maior barreira de coral do mundo (225 km). Nassau tem a escadaria da rainha (Queen's Staircase), 66 degraus esculpidos em rocha sólida por escravos no século XVIII. Christopher Columbus chamou as Bahamas de 'Baja Mar' (mar baixo).",
                continent: "americas"
            },
            filipinas: {
                id: "filipinas", code: "PHL", name: "Filipinas", flag: "🇵🇭",
                capital: "Manila", language: "Inglês (oficial) e Filipino (baseado em Tagalog), mais de 170 línguas regionais", population: "109.6 milhões", currency: "Peso Filipino (PHP)",
                history: "Colônia espanhola por 333 anos (1565-1898) - nome dado em homenagem ao rei Filipe II da Espanha. O comércio de galeras entre Manila e Acapulco (México) durou 250 anos. Revolução Filipina (1896-1898) liderada por José Rizal (herói nacional, executado pelos espanhóis, autor de 'Noli Me Tangere') e Emilio Aguinaldo (primeiro presidente). Guerra Hispano-Americana (1898) transferiu o controle para os EUA. Independência em 1946, após a Segunda Guerra Mundial e ocupação japonesa (1942-1945). Terceiro maior país de língua inglesa do mundo, depois dos EUA e da Índia.",
                culture: "Praias paradisíacas (Boracay com areia branca e pôr do sol espetacular, Palawan com as lagoas esmeraldas de El Nido e o rio subterrâneo de Puerto Princesa, Cebu com suas cachoeiras e vida marinha), hospitalidade famosa (conhecidos por serem calorosos, acolhedores e sorridentes, mesmo em dificuldades), karaokê (mania nacional, presente em quase todas as casas, bares e até em transportes públicos), culinária (adobo - carne marinada em vinagre, molho de soja e alho, sinigang - sopa azeda com tamarindo, lechon - leitão assado inteiro em espeto, halo-halo - sobremesa de gelo picado com frutas, feijão doce, leite condensado e sorvete, considerado o mais icônico prato filipino), festivais coloridos (Sinulog em Cebu, Ati-Atihan em Kalibo, MassKara em Bacolod, Panagbenga em Baguio), e boxe (Manny Pacquiao, o único boxeador na história a ganhar títulos mundiais em oito divisões diferentes, herói nacional e depois senador).",
                funFact: "🎤 As Filipinas têm a maior taxa de entusiastas de karaokê do mundo - o karaokê é considerado um esporte nacional! José Rizal era poliglota - falava 22 línguas! O país tem o menor vulcão ativo do mundo (Vulcão Taal, com 311 m de altura, mas cuidado - é muito perigoso, última erupção 2020). As Filipinas têm cerca de 7.641 ilhas (número exato atualizado por mapeamento em 2019). A baía de Manila tem o pôr do sol mais bonito do mundo, segundo muitos viajantes. O país tem cerca de 170 línguas faladas! O chocolate era usado como moeda pelos astecas e pelos filipinos durante o período espanhol.",
                continent: "asia"
            },
            singapura: {
                id: "singapura", code: "SGP", name: "Singapura", flag: "🇸🇬",
                capital: "Cingapura (cidade-estado)", language: "Inglês (língua de negócios e administração), Mandarim, Malaio (língua nacional), Tamil", population: "5.7 milhões", currency: "Dólar de Cingapura (SGD)",
                history: "Cidade-estado independente desde 1965, quando foi expulsa da Federação da Malásia devido a tensões políticas e raciais. Liderada por Lee Kuan Yew como primeiro-ministro (1959-1990), que transformou a ilha de um porto colonial pobre (pântano com poucos recursos naturais, desemprego alto, conflitos étnicos) para uma das nações mais prósperas e desenvolvidas do mundo, uma 'Tigre Asiática' (com Hong Kong, Coreia do Sul e Taiwan). Fundada como entreposto comercial pela British East India Company em 1819 por Sir Stamford Raffles. Ocupada pelo Japão na Segunda Guerra Mundial (1942-1945).",
                culture: "Gardens by the Bay (super-árvores artificiais de 50 m, cúpulas com biomas de flores e floresta nublada), Marina Bay Sands (hotel-cassino com piscina infinita na cobertura, 57º andar, com vista panorâmica), comida de rua (hawker centers - centros de vendedores ambulantes com culinária de rua barata e de alta qualidade, reconhecidos pela UNESCO como Patrimônio Cultural Imaterial da Humanidade, com pratos como Hainanese chicken rice, chili crab, laksa, satay, nasi lemak, roti prata), limpeza impecável (multas pesadas para jogar lixo, cuspir ou mascar chiclete), Changi Airport (considerado o melhor aeroporto do mundo por muitos anos consecutivos, com jardins, cinema grátis, escorregador de 12 m, e a Jewel Changi com a maior cascata interior do mundo de 40 m), multiculturalismo (comunidades chinesa, malaia, indiana e eurasiática vivendo em harmonia), e religião (templos budistas, mesquitas, igrejas e sinagogas coexistindo).",
                funFact: "🌳 Singapura é uma cidade-estado e uma ilha (63 ilhas no total, mas a principal tem 733 km²). Proibir chiclete foi lei até 2004 (apenas chiclete medicinal com receita médica era permitido). Singapura tem uma das maiores densidades populacionais do mundo (8.358 pessoas/km²). O país não tem terremotos, tufões ou vulcões, estando fora do Círculo de Fogo do Pacífico. A pena de morte ainda existe para crimes graves como tráfico de drogas. O resort Marina Bay Sands custou US$ 5,5 bilhões para construir! A bandeira de Singapura tem uma lua crescente (representando uma nação jovem) e cinco estrelas (representando democracia, paz, progresso, justiça e igualdade).",
                continent: "asia"
            },
            india: {
                id: "india", code: "IND", name: "Índia", flag: "🇮🇳",
                capital: "Nova Deli (New Delhi)", language: "Hindi e Inglês (oficiais), mais 21 línguas oficiais regionais e centenas de outras línguas e dialetos", population: "1.38 bilhão", currency: "Rúpia Indiana (INR)",
                history: "Berço de civilizações milenares, incluindo a Civilização do Vale do Indo (Harappa e Mohenjo-Daro, 3300-1300 a.C.). Berço de quatro grandes religiões mundiais: Hinduísmo, Budismo, Jainismo e Sikhismo. O Império Maurya (321-185 a.C.) unificou a maior parte do subcontinente. O Império Gupta (c. 320-550 d.C.) é considerado a 'Idade de Ouro' da Índia antiga, com avanços em matemática (invenção do zero), astronomia e medicina (Ayurveda). O Império Mughal (1526-1857) construiu o Taj Mahal. Colônia britânica até 1947, quando Mahatma Gandhi conquistou independência. A Índia é a maior democracia do mundo.",
                culture: "Danças clássicas (Bharatanatyam, Kathak, Odissi, Kuchipudi, Manipuri, Mohiniyattam, Kathakali), ioga (originado na Índia antiga, Patrimônio Cultural Imaterial da UNESCO), culinária com especiarias (curry, garam masala, turmeric, cardamom, cada região tem sua própria tradição), Taj Mahal (em Agra, uma das Sete Maravilhas do Mundo Moderno), Bollywood (indústria cinematográfica de Mumbai, a maior do mundo em número de filmes), festivais coloridos (Diwali - festival das luzes, Holi - festival das cores), críquete (quase uma religião nacional, com a IPL sendo a liga mais rica do mundo).",
                funFact: "🕌 O Taj Mahal muda de cor dependendo da hora do dia! A Índia inventou o zero, o sistema decimal, a cirurgia plástica (descrita há 2.600 anos) e o jogo de xadrez. O Kumbh Mela é a maior reunião pacífica de pessoas do mundo, com até 50 milhões de peregrinos! A Índia tem a maior coleção de filmes do mundo. O zero foi inventado pelo matemático indiano Brahmagupta em 628 d.C.",
                continent: "asia"
            },
            malasia: {
                id: "malasia", code: "MYS", name: "Malásia", flag: "🇲🇾",
                capital: "Kuala Lumpur", language: "Malaio (oficial), Inglês amplamente falado, Mandarim, Tamil", population: "32.4 milhões", currency: "Ringgit (MYR)",
                history: "Federação de estados malaios que incluía antigos reinos como Malaca (centro do comércio de especiarias no século XV). Colônia britânica e protetorados. Ocupada pelo Japão na Segunda Guerra Mundial. Independência em 1957. Singapura foi expulsa da federação em 1965. O país é uma monarquia constitucional eletiva (rei eleito entre os 9 sultões a cada 5 anos).",
                culture: "Torres Petronas (452 m, foram os edifícios mais altos do mundo de 1998 a 2004), praias paradisíacas (Langkawi, Perhentian, Sipadan), comida de rua (Penang é a capital da comida de rua da Ásia: nasi lemak, satay, char kuey teow, laksa, roti canai), diversidade cultural (malaios, chineses, indianos, todos celebrando Hari Raya, Ano Novo Chinês, Deepavali como feriados nacionais), artesanato (batik, pewter).",
                funFact: "🏢 As Torres Petronas foram os edifícios mais altos do mundo de 1998 a 2004! A Malásia tem a maior caverna do mundo (Deer Cave em Sarawak). É um dos 17 países megadiversos do mundo. A maior flor do mundo (Rafflesia arnoldii) é encontrada aqui - pode chegar a 1 metro de diâmetro e cheira a carne podre! A Malásia tem um sistema de monarquia rotativa único no mundo.",
                continent: "asia"
            },
            pais_de_gales: {
                id: "pais_de_gales", code: "WLS", name: "País de Gales", flag: "🏴󠁧󠁢󠁷󠁬󠁳󠁿",
                capital: "Cardiff", language: "Inglês e Galês (Cymraeg)", population: "3.1 milhões", currency: "Libra Esterlina (GBP)",
                history: "Parte do Reino Unido com identidade cultural própria. Conquistado por Eduardo I da Inglaterra em 1282. O título de Príncipe de Gales é dado ao herdeiro do trono britânico desde 1301. A bandeira galesa com o dragão vermelho (Y Ddraig Goch) é uma das mais antigas do mundo ainda em uso, datando do século VII. O Parlamento Galês foi estabelecido em 1999.",
                culture: "Famoso por castelos medievais (mais de 600, a maior densidade do mundo), o dragão vermelho na bandeira, paixão por rúgbi (Millennium Stadium em Cardiff), música (corais masculinos, Tom Jones, Stereophonics), literatura (Dylan Thomas), língua galesa (uma das mais antigas da Europa ainda falada), culinária (cawl - ensopado de carneiro, Welsh rarebit - torrada com queijo, laverbread - pasta de alga), e o Eisteddfod (festival anual de música e poesia desde 1176).",
                funFact: "🐉 O dragão vermelho na bandeira galesa é um dos símbolos nacionais mais antigos do mundo! O País de Gales tem mais castelos por km² do que qualquer outro país - são mais de 600! A cidade de Llanfairpwllgwyngyllgogerychwyrndrobwllllantysiliogogogoch tem 58 letras. O hino nacional é cantado apenas em galês. Snowdon (1.085 m) é a montanha mais alta.",
                continent: "europe"
            },
            inglaterra: {
                id: "inglaterra", code: "ENG", name: "Inglaterra", flag: "🏴󠁧󠁢󠁥󠁮󠁧󠁿",
                capital: "Londres", language: "Inglês", population: "56.3 milhões", currency: "Libra Esterlina (GBP)",
                history: "Maior nação constituinte do Reino Unido. Unificada no século X. A conquista normanda de 1066 transformou a cultura e língua inglesa. Berço da Magna Carta (1215). A era elisabetana (1558-1603) foi uma era de ouro cultural com Shakespeare. A Guerra Civil Inglesa (1642-1651) resultou na execução do rei Carlos I. Revolução Industrial começou na Inglaterra no século XVIII.",
                culture: "Shakespeare (Globe Theatre em Londres), futebol (Premier League, Wembley Stadium), chá das cinco (afternoon tea com scones), pub culture (cervejas ales, fish and chips), literatura (Jane Austen, Charles Dickens, J.R.R. Tolkien, George Orwell), música (The Beatles, Rolling Stones, Queen, Adele, Ed Sheeran), Royal Family (Palácio de Buckingham, Troca da Guarda), universidades de prestígio (Oxford, Cambridge), e Glastonbury (maior festival de música ao ar livre do mundo).",
                funFact: "🎭 Shakespeare inventou mais de 1.700 palavras na língua inglesa, incluindo 'bedroom', 'gossip' e 'swagger'! O Big Ben tem uma inclinação de 0,26 graus. O Palácio de Buckingham tem 775 cômodos. O metrô de Londres é o mais antigo do mundo (1863). A Inglaterra inventou esportes como futebol, rúgbi, críquete, tênis, badminton e hóquei de grama!",
                continent: "europe"
            },
            zimbabue: {
                id: "zimbabue", code: "ZWE", name: "Zimbábue", flag: "🇿🇼",
                capital: "Harare", language: "Inglês, Shona, Ndebele e mais 13 línguas oficiais", population: "15.0 milhões", currency: "Dólar Americano (USD) e Rand Sul-Africano (ZAR)",
                history: "Antiga Rodésia do Sul. Declarou independência unilateral em 1965 sob minoria branca. Tornou-se Zimbábue independente em 1980 com Robert Mugabe. Hiperinflação catastrófica em 2008 (79,6 bilhões por cento ao mês). O Grande Zimbábue, Patrimônio Mundial da UNESCO, foi capital de um poderoso reino entre os séculos XI e XV.",
                culture: "Cataratas Vitória (Victoria Falls, uma das Sete Maravilhas Naturais do Mundo), Grande Zimbábue (maior estrutura pré-colonial na África Subsaariana), esculturas Shona em pedra, música (Chimurenga e Sungura), culinária (sadza - mingau de milho, mopane worms - lagartas fritas), dança tradicional (Mbende/Jerusarema), e safáris (Parque Nacional Hwange, Mana Pools).",
                funFact: "💸 O Zimbábue sofreu a pior hiperinflação da história - imprimiram uma nota de 100 trilhões de dólares zimbabuanos em 2009! As Cataratas Vitória são 'Mosi-oa-Tunya' (A Fumaça que Troveja). O Grande Zimbábue foi construído sem argamassa. O Lago Kariba é o maior lago artificial do mundo em volume (180 km³).",
                continent: "africa"
            },
            sierra_leoa: {
                id: "sierra_leoa", code: "SLE", name: "Serra Leoa", flag: "🇸🇱",
                capital: "Freetown", language: "Inglês (oficial), Krio (crioulo), Temne, Mende", population: "8.0 milhões", currency: "Leone (SLL)",
                history: "Nome significa 'Montanhas do Leão' em português, dado por Pedro de Sintra em 1462. Freetown foi fundada em 1787 como lar para escravos libertos. Colônia britânica desde 1808. Independência em 1961. Guerra civil brutal de 1991 a 2002 ('diamantes de sangue'). Epidemia de Ebola de 2014-2016.",
                culture: "Diamantes (regulamentada pelo Processo de Kimberley), praias paradisíacas (River Number Two Beach, Tokeh Beach), cultura Krio (descendentes de escravos libertos), culinária (cassava leaf stew, groundnut soup, jollof rice), música (palm wine music, S.E. Rogie), e o Cotton Tree (árvore sagrada em Freetown com mais de 500 anos).",
                funFact: "💎 O nome 'Serra Leoa' foi dado por um explorador português em 1462. Freetown foi fundada por escravos libertos. O país tem o terceiro maior porto natural do mundo. A bandeira tem verde (agricultura), branco (unidade) e azul (porto de Freetown). O Monte Bintumani é o pico mais alto da África Ocidental (1.945 m).",
                continent: "africa"
            },
            liberia: {
                id: "liberia", code: "LBR", name: "Libéria", flag: "🇱🇷",
                capital: "Monróvia", language: "Inglês (oficial), mais de 20 línguas indígenas", population: "5.1 milhões", currency: "Dólar Liberiano (LRD)",
                history: "Fundada em 1822 pela American Colonization Society para escravos libertos dos EUA. Independente em 1847, primeira república da África. Nome significa 'Terra da Liberdade'. Duas guerras civis devastadoras (1989-2003). Ellen Johnson Sirleaf, primeira presidente mulher eleita democraticamente na África, ganhou o Prêmio Nobel da Paz em 2011.",
                culture: "Único país da África fundado por ex-escravos dos EUA (forte influência americana), culinária (fufu, palm butter, jollof rice, torborgee), danças tradicionais, música (HipCo, reggae, gospel), tecidos lappa, e praias na costa atlântica. 16 grupos étnicos principais.",
                funFact: "🗽 A bandeira da Libéria é similar à dos EUA por ter sido fundada por escravos libertos americanos! Foi a primeira república independente da África (1847). Ellen Johnson Sirleaf foi a primeira mulher presidente eleita democraticamente na África. O time de futebol é chamado de 'Lone Stars'.",
                continent: "africa"
            },
            paquistao: {
                id: "paquistao", code: "PAK", name: "Paquistão", flag: "🇵🇰",
                capital: "Islamabad", language: "Urdu (nacional) e Inglês (oficial)", population: "225.2 milhões", currency: "Rúpia Paquistanesa (PKR)",
                history: "Criado em 1947 com a Partição da Índia como nação muçulmana. O Paquistão Oriental tornou-se Bangladesh em 1971. República islâmica desde 1956. Arsenal nuclear desde 1998. Malala Yousafzai, Prêmio Nobel da Paz em 2014, é paquistanesa.",
                culture: "Civilização do Vale do Indo (Mohenjo-Daro, Harappa), K2 (segunda montanha mais alta do mundo, 8.611 m), culinária (biryani, nihari, kebabs, lassi), música (Qawwali, Nusrat Fateh Ali Khan), críquete (campeões mundiais em 1992), arte em caminhões (truck art), hospitalidade lendária.",
                funFact: "🏔️ O K2 é a segunda montanha mais alta do mundo e a mais perigosa - 1 em cada 4 alpinistas morre! O Paquistão tem a maior rede de irrigação do mundo. A Mina de Sal de Khewra tem uma mesquita esculpida em sal. Malala Yousafzai é a mais jovem ganhadora do Nobel.",
                continent: "asia"
            },
            sri_lanka: {
                id: "sri_lanka", code: "LKA", name: "Sri Lanka", flag: "🇱🇰",
                capital: "Sri Jayawardenapura Kotte (legislativa), Colombo (comercial)", language: "Cingalês e Tâmil (oficiais), Inglês como língua de ligação", population: "21.8 milhões", currency: "Rúpia do Sri Lanka (LKR)",
                history: "Antiga ilha de Ceilão, conhecida por especiarias e pedras preciosas. Colonizada por portugueses, holandeses e britânicos. Chá do Ceilão introduzido após praga do café em 1869. Independência em 1948. Guerra civil de 1983 a 2009.",
                culture: "Templo do Dente em Kandy (relíquia do dente de Buda), plantações de chá (Chá do Ceilão), praias tropicais, safáris (Parque Yala para leopardos), culinária (rice and curry, hoppers, kottu roti), Fortaleza de Sigiriya (Rocha do Leão, século V), e festival Esala Perahera.",
                funFact: "🦷 O Templo do Dente guarda uma relíquia do dente de Buda. Sri Lanka é a 'Ilha das Pedras Preciosas'. A Fortaleza de Sigiriya tem escadarias entre garras de leão gigantes! Adam's Peak é sagrado para budistas, hindus, muçulmanos e cristãos.",
                continent: "asia"
            },
            bangladesh: {
                id: "bangladesh", code: "BGD", name: "Bangladesh", flag: "🇧🇩",
                capital: "Daca (Dhaka)", language: "Bengali (oficial), Inglês (negócios e educação)", population: "166.3 milhões", currency: "Taka (BDT)",
                history: "Originalmente Paquistão Oriental. Independência em 1971 após guerra sangrenta. Ciclone Bhola em 1970 matou até 500.000 pessoas. Segundo maior exportador têxtil do mundo. Muhammad Yunus ganhou o Prêmio Nobel da Paz em 2006 pelo microcrédito.",
                culture: "Bengali é a língua oficial (Dia Internacional da Língua Materna em 21/02), literatura (Rabindranath Tagore, primeiro asiático com Nobel de Literatura), culinária (hilsa fish, biryani, pitha, rosogolla), Sundarbans (maior manguezal do mundo, lar do tigre de Bengala), indústria têxtil, críquete.",
                funFact: "🐅 Bangladesh tem o maior manguezal do mundo (Sundarbans, 10.000 km²). É o país mais densamente povoado do mundo. O ciclone Bhola de 1970 foi o mais mortal da história. O Golfo de Bengala é a maior baía do mundo.",
                continent: "asia"
            },
            trinidad_tobago: {
                id: "trinidad_tobago", code: "TTO", name: "Trinidad e Tobago", flag: "🇹🇹",
                capital: "Port of Spain", language: "Inglês (oficial), Inglês Crioulo", population: "1.4 milhões", currency: "Dólar de Trinidad e Tobago (TTD)",
                history: "Ilhas gêmeas no Caribe. Tobago mudou de mãos 33 vezes. Britânicos trouxeram trabalhadores indianos após abolição da escravidão. Independência em 1962. Berço do steelpan e calypso. Pitch Lake é a maior reserva natural de asfalto do mundo.",
                culture: "Steelpan (tambor de aço, único instrumento acústico inventado no século XX), calypso (Harry Belafonte), Carnaval de Trinidad (um dos maiores do mundo), culinária (doubles, roti, pelau, callaloo), diversidade étnica, literatura (V.S. Naipaul, Nobel 2001), festival Divali.",
                funFact: "🥁 Trinidad e Tobago inventou o steelpan - único instrumento acústico do século XX! O Pitch Lake é o maior depósito natural de asfalto do mundo. Tobago foi cenário de Robinson Crusoe. O Carnaval de Trinidad é o maior do Caribe.",
                continent: "americas"
            },
            papua_nova_guine: {
                id: "papua_nova_guine", code: "PNG", name: "Papua-Nova Guiné", flag: "🇵🇬",
                capital: "Port Moresby", language: "Inglês, Tok Pisin, Hiri Motu e mais de 850 línguas indígenas", population: "9.1 milhões", currency: "Kina (PGK)",
                history: "Maior diversidade linguística do mundo (850+ línguas). Habitada há 40.000+ anos. Dividida entre Alemanha e Reino Unido no século XIX. Independente em 1975. Bougainville votou por independência em 2019 (98% a favor).",
                culture: "850+ línguas indígenas (12% das línguas mundiais), cultura tribal (danças Sing Sing, pintura corporal, cocares de aves do paraíso), Huli Wigmen (perucas cerimoniais), Sepik River (arte em madeira), festivais de Goroka e Mount Hagen, culinária (mumu - forno subterrâneo, sago, kaukau).",
                funFact: "🗣️ Papua-Nova Guiné tem a maior diversidade linguística do mundo - 850+ línguas! A ilha da Nova Guiné é a segunda maior do mundo. Algumas tribos só tiveram contato externo na década de 1930. A moeda 'kina' vem de uma concha de pérola tradicional.",
                continent: "oceania"
            },
            ilhas_salomao: {
                id: "ilhas_salomao", code: "SLB", name: "Ilhas Salomão", flag: "🇸🇧",
                capital: "Honiara", language: "Inglês, Pijin, mais de 70 línguas melanésias", population: "0.7 milhões (720.000)", currency: "Dólar das Ilhas Salomão (SBD)",
                history: "Arquipélago com 992 ilhas. Nomeadas em 1568 por explorador espanhol que acreditou encontrar minas do Rei Salomão. Protetorado britânico até 1978. Guadalcanal foi palco de batalha sangrenta na Segunda Guerra Mundial (1942-1943).",
                culture: "Mergulho em naufrágios da WWII (Guadalcanal), cultura melanésia (dinheiro de conchas, flautas de bambu pan pipes), Festival de Dança de Guadalcanal, culinária (poi, taro, peixe fresco, caranguejo de coco, ngali nut), artesanato (cestas, esculturas em ébano).",
                funFact: "🏝️ Nomeadas porque explorador espanhol acreditou encontrar minas do Rei Salomão! Guadalcanal foi palco de uma das maiores batalhas navais da WWII. 'Shell money' (dinheiro de conchas) ainda é usado. Têm o maior recife de coral elevado do mundo. Kennedy Island é onde JFK nadou após seu barco afundar em 1943.",
                continent: "oceania"
            },
            barbados: {
                id: "barbados", code: "BRB", name: "Barbados", flag: "🇧🇧",
                capital: "Bridgetown", language: "Inglês (oficial) e Bajan Creole", population: "0.3 milhões", currency: "Dólar de Barbados (BBD)",
                history: "Ilha caribenha colonizada pelos britânicos em 1627, com economia marcada por plantações de açúcar e pela história da escravidão. Tornou-se independente em 1966 e passou de monarquia constitucional a república em 2021.",
                culture: "Conhecida por cricket, praias de areia clara, rum, festival Crop Over, música calypso e soca, culinária com flying fish e cou-cou, além de uma forte identidade literária e musical caribenha.",
                funFact: "🌊 Barbados é considerada o berço do rum comercial, com registros de produção desde o século XVII. A cantora Rihanna nasceu em Bridgetown e é embaixadora nacional do país.",
                continent: "americas"
            },
            belize: {
                id: "belize", code: "BLZ", name: "Belize", flag: "🇧🇿",
                capital: "Belmopan", language: "Inglês (oficial), Kriol, Espanhol e línguas maias", population: "0.4 milhões", currency: "Dólar de Belize (BZD)",
                history: "Antiga Honduras Britânica, tornou-se independente em 1981. O território combina herança maia, presença britânica no Caribe e laços culturais com a América Central.",
                culture: "Famoso pela Barreira de Corais de Belize, ruínas maias, música punta, culinária com rice and beans, fry jacks e frutos do mar, além de comunidades garífunas, maias, crioulas e mestiças.",
                funFact: "🪸 Belize abriga a segunda maior barreira de corais do mundo. O Great Blue Hole é uma das formações marinhas mais conhecidas do planeta.",
                continent: "americas"
            },
            guyana: {
                id: "guyana", code: "GUY", name: "Guiana", flag: "🇬🇾",
                capital: "Georgetown", language: "Inglês (oficial) e Guyanese Creole", population: "0.8 milhões", currency: "Dólar Guianense (GYD)",
                history: "Único país de língua inglesa da América do Sul. Foi colônia holandesa e depois britânica, tornando-se independente em 1966. Sua história reúne povos indígenas, africanos, indianos e europeus.",
                culture: "Mistura influências caribenhas e sul-americanas, com cricket, chutney music, calypso, pratos como pepperpot, roti e cook-up rice, além de paisagens amazônicas e savanas.",
                funFact: "💧 As Cataratas Kaieteur, na Guiana, têm uma das maiores quedas d'água em volume do mundo e ficam em meio à floresta tropical.",
                continent: "americas"
            },
            antigua_barbuda: {
                id: "antigua_barbuda", code: "ATG", name: "Antígua e Barbuda", flag: "🇦🇬",
                capital: "Saint John's", language: "Inglês (oficial) e crioulo antiguano", population: "0.1 milhões", currency: "Dólar do Caribe Oriental (XCD)",
                history: "Colonizada pelos britânicos no século XVII e independente desde 1981. Sua história colonial foi ligada à produção de açúcar e ao porto naval de English Harbour.",
                culture: "Conhecida por vela, cricket, Carnaval, steelpan, praias e Nelson's Dockyard, Patrimônio Mundial da UNESCO. A culinária inclui fungee, ducana, peixe salgado e pratos com frutos do mar.",
                funFact: "⛵ O país costuma dizer que tem 365 praias, uma para cada dia do ano. A Antigua Sailing Week atrai velejadores do mundo todo.",
                continent: "americas"
            },
            dominica: {
                id: "dominica", code: "DMA", name: "Dominica", flag: "🇩🇲",
                capital: "Roseau", language: "Inglês (oficial) e crioulo dominiquês", population: "0.07 milhões", currency: "Dólar do Caribe Oriental (XCD)",
                history: "Habitada pelo povo Kalinago antes da colonização europeia, alternou influência francesa e britânica. Tornou-se independente do Reino Unido em 1978.",
                culture: "Chamada de Ilha da Natureza do Caribe, é conhecida por trilhas, rios, florestas, música bouyon, Carnaval e pela presença viva da comunidade Kalinago.",
                funFact: "🌋 Dominica tem o Boiling Lake, um dos maiores lagos ferventes do mundo, aquecido por atividade vulcânica.",
                continent: "americas"
            },
            granada: {
                id: "granada", code: "GRD", name: "Granada", flag: "🇬🇩",
                capital: "Saint George's", language: "Inglês (oficial) e crioulo granadino", population: "0.1 milhões", currency: "Dólar do Caribe Oriental (XCD)",
                history: "Ilha caribenha de colonização francesa e britânica, independente desde 1974. Ficou conhecida internacionalmente pela intervenção militar de 1983.",
                culture: "Apelidada de Ilha das Especiarias, é famosa por noz-moscada, cacau, Carnaval Spicemas, música soca e calypso, praias e mergulho em esculturas submarinas.",
                funFact: "🌰 Granada é uma das maiores produtoras de noz-moscada do mundo, e a especiaria aparece até na bandeira nacional.",
                continent: "americas"
            },
            sao_cristovao_nevis: {
                id: "sao_cristovao_nevis", code: "KNA", name: "São Cristóvão e Nevis", flag: "🇰🇳",
                capital: "Basseterre", language: "Inglês (oficial) e crioulo local", population: "0.05 milhões", currency: "Dólar do Caribe Oriental (XCD)",
                history: "Federação de duas ilhas do Caribe, colonizada por britânicos e franceses. Tornou-se independente em 1983 e mantém forte herança histórica ligada ao açúcar.",
                culture: "Conhecida por fortalezas coloniais, cricket, Carnaval Sugar Mas, música soca, praias vulcânicas e culinária com goat water, peixe fresco e banana-da-terra.",
                funFact: "🏰 A Fortaleza de Brimstone Hill é chamada de 'Gibraltar das Índias Ocidentais' e é Patrimônio Mundial da UNESCO.",
                continent: "americas"
            },
            santa_lucia: {
                id: "santa_lucia", code: "LCA", name: "Santa Lúcia", flag: "🇱🇨",
                capital: "Castries", language: "Inglês (oficial) e crioulo santa-lucense", population: "0.18 milhões", currency: "Dólar do Caribe Oriental (XCD)",
                history: "Disputada por franceses e britânicos tantas vezes que ficou conhecida como 'Helena das Índias Ocidentais'. Tornou-se independente em 1979.",
                culture: "Famosa pelos Pitons, música zouk e soca, festival de jazz, cultura crioula, praias, plantações de cacau e pratos como green fig and saltfish.",
                funFact: "⛰️ Os Pitons são dois picos vulcânicos icônicos e Patrimônio Mundial da UNESCO, visíveis em cartões-postais do país.",
                continent: "americas"
            },
            sao_vicente_granadinas: {
                id: "sao_vicente_granadinas", code: "VCT", name: "São Vicente e Granadinas", flag: "🇻🇨",
                capital: "Kingstown", language: "Inglês (oficial) e Vincentian Creole", population: "0.11 milhões", currency: "Dólar do Caribe Oriental (XCD)",
                history: "Arquipélago caribenho com história indígena, africana e britânica. Tornou-se independente em 1979 e preserva forte cultura marítima.",
                culture: "Conhecido por ilhas como Bequia e Mustique, vela, Carnaval Vincy Mas, música soca, cricket e culinária com breadfruit, peixe e callaloo.",
                funFact: "🏝️ Cenas de filmes de Piratas do Caribe foram gravadas em São Vicente e Granadinas, aproveitando suas baías e paisagens tropicais.",
                continent: "americas"
            },
            vanuatu: {
                id: "vanuatu", code: "VUT", name: "Vanuatu", flag: "🇻🇺",
                capital: "Port Vila", language: "Bislama, Inglês e Francês (oficiais)", population: "0.3 milhões", currency: "Vatu (VUV)",
                history: "Antigo condomínio colonial administrado por Reino Unido e França como Novas Hébridas. Tornou-se independente em 1980, reunindo dezenas de ilhas e culturas melanésias.",
                culture: "Conhecido por kastom, danças tradicionais, desenho na areia, vulcões ativos, mergulho, kava e comunidades com forte preservação de línguas e costumes locais.",
                funFact: "🌋 O Monte Yasur, em Tanna, é um dos vulcões ativos mais acessíveis do mundo e atrai visitantes pela atividade constante.",
                continent: "oceania"
            },
            samoa: {
                id: "samoa", code: "WSM", name: "Samoa", flag: "🇼🇸",
                capital: "Apia", language: "Samoano e Inglês (oficiais)", population: "0.2 milhões", currency: "Tala (WST)",
                history: "Primeiro país polinésio a conquistar independência no século XX, em 1962. Sua história combina tradição fa'a Samoa, missões cristãs e influência colonial alemã e neozelandesa.",
                culture: "Fa'a Samoa valoriza família, aldeia e respeito aos chefes matai. O país é conhecido por tatuagens tradicionais, dança siva, rugby, praias, lava fields e culinária com taro, coco e peixe.",
                funFact: "🌅 Em 2011, Samoa pulou um dia inteiro no calendário para alinhar seu fuso horário aos parceiros comerciais da Oceania e da Ásia.",
                continent: "oceania"
            },
            tonga: {
                id: "tonga", code: "TON", name: "Tonga", flag: "🇹🇴",
                capital: "Nuku'alofa", language: "Tonganês e Inglês (oficiais)", population: "0.1 milhões", currency: "Pa'anga (TOP)",
                history: "Único reino polinésio que nunca foi formalmente colonizado, embora tenha sido protetorado britânico. Mantém uma monarquia própria e identidade cultural muito forte.",
                culture: "Conhecida por rugby, música coral, dança lakalaka, tapetes de pandanus, banquetes tradicionais e laços comunitários. A cultura tonganesa valoriza respeito, família e hierarquia.",
                funFact: "🐋 Tonga é um dos lugares mais famosos do mundo para observar baleias jubarte, que migram para suas águas quentes para se reproduzir.",
                continent: "oceania"
            },
            kiribati: {
                id: "kiribati", code: "KIR", name: "Kiribati", flag: "🇰🇮",
                capital: "Tarawa", language: "Inglês e Gilbertês (oficiais)", population: "0.12 milhões", currency: "Dólar Australiano (AUD)",
                history: "Antigas Ilhas Gilbert, protetorado e depois colônia britânica. Tornou-se independente em 1979, formada por atóis espalhados por uma área enorme do Pacífico.",
                culture: "A cultura i-Kiribati inclui dança tradicional, canoas, pesca, vida em atóis e forte relação com o oceano. Mudanças climáticas e elevação do mar são temas centrais para o país.",
                funFact: "🌅 Kiribati é um dos primeiros países a receber o Ano Novo por causa da Linha Internacional de Data.",
                continent: "oceania"
            },
            micronesia: {
                id: "micronesia", code: "FSM", name: "Micronésia", flag: "🇫🇲",
                capital: "Palikir", language: "Inglês (oficial) e línguas locais", population: "0.11 milhões", currency: "Dólar Americano (USD)",
                history: "Estados Federados da Micronésia reúnem Yap, Chuuk, Pohnpei e Kosrae. Foram administrados pelos EUA após a Segunda Guerra Mundial e tornaram-se independentes em livre associação em 1986.",
                culture: "Cultura marítima com navegação tradicional, canoas, moedas de pedra em Yap, mergulho em naufrágios de Chuuk Lagoon, festas comunitárias e forte diversidade linguística entre as ilhas.",
                funFact: "🪨 Em Yap, enormes discos de pedra chamados rai já foram usados como dinheiro tradicional e ainda têm valor cultural.",
                continent: "oceania"
            },
            ilhas_marshall: {
                id: "ilhas_marshall", code: "MHL", name: "Ilhas Marshall", flag: "🇲🇭",
                capital: "Majuro", language: "Marshallês e Inglês (oficiais)", population: "0.06 milhões", currency: "Dólar Americano (USD)",
                history: "Arquipélago de atóis no Pacífico, administrado pelos EUA após a Segunda Guerra Mundial. Tornou-se independente em livre associação em 1986 e sua história moderna inclui testes nucleares em Bikini e Enewetak.",
                culture: "Conhecida por navegação por estrelas e ondas, canoas tradicionais, artesanato com folhas de pandanus, pesca e forte ligação comunitária entre os atóis.",
                funFact: "🧭 Navegadores marshallenses criaram mapas de varetas que representam ondas e correntes, uma forma única de cartografia oceânica.",
                continent: "oceania"
            }
        };
        
        let currentSelectedCountry = null;
        let currentFilter = "all";

        const flagImageCodes = {
            ZAF: 'za',
            AUS: 'au',
            BHS: 'bs',
            BGD: 'bd',
            BWA: 'bw',
            CAN: 'ca',
            SCO: 'gb-sct',
            USA: 'us',
            FJI: 'fj',
            PHL: 'ph',
            GHA: 'gh',
            SLB: 'sb',
            IND: 'in',
            ENG: 'gb-eng',
            IRL: 'ie',
            JAM: 'jm',
            LBR: 'lr',
            MYS: 'my',
            MLT: 'mt',
            NGA: 'ng',
            NZL: 'nz',
            WLS: 'gb-wls',
            PNG: 'pg',
            PAK: 'pk',
            KEN: 'ke',
            GBR: 'gb',
            SLE: 'sl',
            SGP: 'sg',
            LKA: 'lk',
            TZA: 'tz',
            TTO: 'tt',
            UGA: 'ug',
            ZMB: 'zm',
            ZWE: 'zw',
            BRB: 'bb',
            BLZ: 'bz',
            GUY: 'gy',
            ATG: 'ag',
            DMA: 'dm',
            GRD: 'gd',
            KNA: 'kn',
            LCA: 'lc',
            VCT: 'vc',
            VUT: 'vu',
            WSM: 'ws',
            TON: 'to',
            KIR: 'ki',
            FSM: 'fm',
            MHL: 'mh'
        };

        function getFlagImageUrl(country) {
            const flagImageCode = flagImageCodes[country.code];
            return flagImageCode ? `https://flagcdn.com/w160/${flagImageCode}.png` : '';
        }

        const countryMapPositions = {
            eua: { x: 22, y: 36 },
            canada: { x: 21, y: 23 },
            bahamas: { x: 28, y: 47 },
            jamaica: { x: 26, y: 52 },
            trinidad_tobago: { x: 32, y: 58 },
            reino_unido: { x: 46, y: 28 },
            inglaterra: { x: 46.2, y: 29.5 },
            escocia: { x: 45.8, y: 25 },
            pais_de_gales: { x: 45.4, y: 30 },
            irlanda: { x: 44.4, y: 28.5 },
            malta: { x: 50.2, y: 38.5 },
            africa_do_sul: { x: 53, y: 78 },
            nigeria: { x: 49.5, y: 56 },
            gana: { x: 47.5, y: 59 },
            quenia: { x: 56.5, y: 61 },
            uganda: { x: 55.5, y: 58.5 },
            tanzania: { x: 56.5, y: 66 },
            zambia: { x: 54.5, y: 70 },
            botswana: { x: 53.5, y: 75 },
            zimbabue: { x: 55.5, y: 73 },
            sierra_leoa: { x: 45.2, y: 56.2 },
            liberia: { x: 45.2, y: 59 },
            india: { x: 68.5, y: 50 },
            paquistao: { x: 65.4, y: 45.5 },
            bangladesh: { x: 72.7, y: 48.3 },
            sri_lanka: { x: 70.5, y: 58.8 },
            malasia: { x: 76.5, y: 62 },
            singapura: { x: 77.4, y: 65 },
            filipinas: { x: 83.5, y: 54.5 },
            australia: { x: 81.5, y: 78 },
            nova_zelandia: { x: 90.5, y: 86 },
            fiji: { x: 92.5, y: 70.5 },
            papua_nova_guine: { x: 85.5, y: 67 },
            ilhas_salomao: { x: 89.5, y: 68.5 },
            barbados: { x: 33, y: 56.5 },
            belize: { x: 25.6, y: 51 },
            guyana: { x: 32.7, y: 61 },
            antigua_barbuda: { x: 31.7, y: 52 },
            dominica: { x: 32.1, y: 53.4 },
            granada: { x: 32.4, y: 57 },
            sao_cristovao_nevis: { x: 31.4, y: 51.7 },
            santa_lucia: { x: 32.3, y: 55.2 },
            sao_vicente_granadinas: { x: 32.2, y: 56.1 },
            vanuatu: { x: 90, y: 72 },
            samoa: { x: 94, y: 69 },
            tonga: { x: 94, y: 74 },
            kiribati: { x: 96, y: 61 },
            micronesia: { x: 88, y: 58 },
            ilhas_marshall: { x: 93, y: 57 }
        };

        const countryHighlightSizes = {
            eua: { w: 13, h: 10 },
            canada: { w: 16, h: 13 },
            australia: { w: 12, h: 10 },
            india: { w: 6, h: 8 },
            africa_do_sul: { w: 7, h: 5 },
            nigeria: { w: 5, h: 5 },
            paquistao: { w: 5, h: 5 },
            bangladesh: { w: 4, h: 4 },
            filipinas: { w: 5, h: 6 },
            papua_nova_guine: { w: 6, h: 4 },
            nova_zelandia: { w: 7, h: 5 },
            reino_unido: { w: 4, h: 5 },
            inglaterra: { w: 3, h: 3 },
            escocia: { w: 3, h: 4 },
            pais_de_gales: { w: 3, h: 3 },
            irlanda: { w: 3, h: 3 },
            malasia: { w: 5, h: 4 },
            tanzania: { w: 5, h: 6 },
            zambia: { w: 5, h: 5 },
            zimbabue: { w: 4, h: 4 },
            botswana: { w: 5, h: 5 },
            quenia: { w: 4, h: 5 },
            uganda: { w: 4, h: 4 },
            gana: { w: 4, h: 4 },
            liberia: { w: 3, h: 3 },
            sierra_leoa: { w: 3, h: 3 },
            jamaica: { w: 3, h: 3 },
            bahamas: { w: 4, h: 3 },
            trinidad_tobago: { w: 3, h: 3 },
            fiji: { w: 4, h: 3 },
            ilhas_salomao: { w: 5, h: 3 },
            sri_lanka: { w: 3, h: 4 },
            singapura: { w: 2.5, h: 2.5 },
            malta: { w: 2.5, h: 2.5 },
            barbados: { w: 2.5, h: 2.5 },
            belize: { w: 2.5, h: 2.5 },
            guyana: { w: 3, h: 3 },
            antigua_barbuda: { w: 2.5, h: 2.5 },
            dominica: { w: 2.5, h: 2.5 },
            granada: { w: 2.5, h: 2.5 },
            sao_cristovao_nevis: { w: 2.5, h: 2.5 },
            santa_lucia: { w: 2.5, h: 2.5 },
            sao_vicente_granadinas: { w: 2.5, h: 2.5 },
            vanuatu: { w: 4, h: 3 },
            samoa: { w: 3, h: 3 },
            tonga: { w: 3, h: 3 },
            kiribati: { w: 4, h: 3 },
            micronesia: { w: 4, h: 3 },
            ilhas_marshall: { w: 4, h: 3 }
        };

        function highlightContinent(continent) {
            document.querySelectorAll('.continent-shape').forEach(region => {
                const isActive = continent !== 'all' && region.getAttribute('data-continent') === continent;
                region.classList.toggle('active', isActive);
            });
        }

        function showCountryMarker(country) {
            const marker = document.getElementById('mapFlagMarker');
            const image = document.getElementById('mapFlagImage');
            const fallback = document.getElementById('mapFlagFallback');
            const selectedName = document.getElementById('mapSelectedName');
            const countryLandHighlight = document.getElementById('countryLandHighlight');
            const position = countryMapPositions[country.id];
            if (!marker || !image || !fallback || !selectedName || !position) return;
            const size = countryHighlightSizes[country.id] || { w: 4, h: 4 };

            const flagImageUrl = getFlagImageUrl(country);
            marker.style.left = `${position.x}%`;
            marker.style.top = `${position.y}%`;
            if (countryLandHighlight) {
                countryLandHighlight.setAttribute('cx', (position.x * 10).toFixed(1));
                countryLandHighlight.setAttribute('cy', (position.y * 5.2).toFixed(1));
                countryLandHighlight.setAttribute('rx', ((size.w / 100) * 1000 / 2).toFixed(1));
                countryLandHighlight.setAttribute('ry', ((size.h / 100) * 520 / 2).toFixed(1));
                countryLandHighlight.classList.add('active');
            }
            image.src = flagImageUrl;
            image.alt = `Bandeira de ${country.name}`;
            image.style.display = flagImageUrl ? 'block' : 'none';
            fallback.textContent = country.flag;
            fallback.style.display = flagImageUrl ? 'none' : 'block';
            selectedName.textContent = country.name;
            marker.classList.add('active');
            selectedName.classList.add('active');
        }

        function clearCountryMarker() {
            const marker = document.getElementById('mapFlagMarker');
            const selectedName = document.getElementById('mapSelectedName');
            const countryLandHighlight = document.getElementById('countryLandHighlight');
            if (marker) marker.classList.remove('active');
            if (selectedName) selectedName.classList.remove('active');
            if (countryLandHighlight) {
                countryLandHighlight.classList.remove('active');
                countryLandHighlight.setAttribute('rx', '0');
                countryLandHighlight.setAttribute('ry', '0');
            }
        }
        
        function createCountriesGrid() {
            const grid = document.getElementById('countriesGrid');
            if (!grid) return;
            
            grid.innerHTML = '';
            
            const countryList = Object.values(countriesData)
                .map(({ id, code, name, flag, continent }) => ({ id, code, name, flag, continent }))
                .sort((a, b) => a.name.localeCompare(b.name, 'pt-BR'));
            
            const filteredList = currentFilter === "all" 
                ? countryList 
                : countryList.filter(c => c.continent === currentFilter);
            
            filteredList.forEach(country => {
                const button = document.createElement('button');
                button.className = 'country-card-btn';
                button.setAttribute('data-country-id', country.id);
                button.setAttribute('data-continent', country.continent);
                button.onclick = () => showCountry(country.id, button);
                const flagImageUrl = getFlagImageUrl(country);
                button.innerHTML = `
                    <span class="country-flag-sticker">
                        <img class="country-flag-image" src="${flagImageUrl}" alt="Bandeira de ${country.name}" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <span class="country-flag-fallback">${country.flag}</span>
                    </span>
                    <span class="country-full-name">${country.name}</span>
                `;
                grid.appendChild(button);
            });
        }
        
        function showCountry(countryId, buttonElement) {
            const country = countriesData[countryId];
            
            if (!country) {
                showNotification('🌍 País em desenvolvimento! Em breve mais informações.', 'info');
                return;
            }
            
            if (currentSelectedCountry) {
                const prevButton = document.querySelector(`.country-card-btn[data-country-id="${currentSelectedCountry}"]`);
                if (prevButton) prevButton.classList.remove('selected');
            }
            
            buttonElement?.classList.add('selected');
            currentSelectedCountry = countryId;
            highlightContinent(country.continent);
            showCountryMarker(country);
            
            const panel = document.getElementById('countryInfoPanel');
            if (!panel) return;
            const flagImageUrl = getFlagImageUrl(country);
            
            panel.innerHTML = `
                <div class="country-modal" role="dialog" aria-modal="true" aria-labelledby="countryModalTitle">
                    <div class="country-header">
                        <div class="country-flag">
                            <img class="country-flag-image" src="${flagImageUrl}" alt="Bandeira de ${country.name}" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <span class="country-flag-fallback">${country.flag}</span>
                        </div>
                        <div class="country-title">
                            <h2 id="countryModalTitle">${country.name}</h2>
                            <p>📍 Capital: ${country.capital}</p>
                            <p>🗣️ Idiomas: ${country.language}</p>
                        </div>
                        <button class="close-info" type="button" onclick="closePanel()" aria-label="Fechar informações">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="country-body">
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
                    </div>
                </div>
            `;
            
            panel.classList.add('active');
            document.body.classList.add('modal-open');
            panel.querySelector('.close-info')?.focus();
            
            showNotification(`🌟 Explorando ${country.name}! ${country.flag}`, 'success');
        }
        
        function closePanel() {
            const panel = document.getElementById('countryInfoPanel');
            if (panel) panel.classList.remove('active');
            document.body.classList.remove('modal-open');
            
            if (currentSelectedCountry) {
                const prevButton = document.querySelector(`.country-card-btn[data-country-id="${currentSelectedCountry}"]`);
                if (prevButton) prevButton.classList.remove('selected');
                currentSelectedCountry = null;
            }

            clearCountryMarker();
        }
        
        function filterByContinent(continent) {
            currentFilter = continent;
            
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.getAttribute('data-continent') === continent) btn.classList.add('active');
            });
            
            createCountriesGrid();
            closePanel();
            highlightContinent(continent);
            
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
            
            setTimeout(() => { notification.remove(); }, 3000);
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            createCountriesGrid();
            
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    filterByContinent(btn.getAttribute('data-continent'));
                });
            });

            document.querySelectorAll('.continent-shape').forEach(region => {
                region.addEventListener('click', () => {
                    filterByContinent(region.getAttribute('data-continent'));
                });
            });

            const countryInfoPanel = document.getElementById('countryInfoPanel');
            if (countryInfoPanel) {
                countryInfoPanel.addEventListener('click', (event) => {
                    if (event.target === countryInfoPanel) closePanel();
                });
            }

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closePanel();
            });
            
            console.log('✅ Mapa interativo carregado com sucesso!');
            console.log(`📚 ${Object.keys(countriesData).length} países que falam inglês disponíveis`);
        });
    </script>
</body>
</html>
