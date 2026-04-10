<?php
session_start();
// Se NÃO estiver logado, redireciona para o login
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: login.php');
    exit;
}

// PEGA O APELIDO DA SESSÃO PRIMEIRO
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

include 'config.php';

// Buscar estatísticas
$total_palavras = $pdo->query("SELECT COUNT(*) FROM palavras")->fetchColumn();
$total_lugares = $pdo->query("SELECT COUNT(*) FROM lugares")->fetchColumn();
$total_curiosidades = $pdo->query("SELECT COUNT(*) FROM curiosidades")->fetchColumn();

// Buscar curiosidades para os cards
$curiosidades = $pdo->query("SELECT * FROM curiosidades ORDER BY RAND() LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Explorer - Speak like a native</title>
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
        
        .logout-btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        /* Hero Section COM IMAGEM DE FUNDO */
        .hero {
            margin-top: 80px;
            position: relative;
            min-height: 75vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background-image: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        /* Overlay escuro para destacar o texto */
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(74, 111, 165, 0.85) 0%, rgba(0, 0, 0, 0.7) 100%);
            z-index: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            padding: 0 24px;
        }
        
        .hero-content h1 {
            font-size: 3rem;
            background: linear-gradient(135deg, #FFFFFF 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 20px;
        }
        
        .hero-content p {
            color: rgba(255, 255, 255, 0.95);
            font-size: 1.2rem;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        
        /* Course Grid */
        .course-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin: 50px 0;
        }
        
        .course-card {
            position: relative;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        
        .course-card:hover {
            transform: translateY(-10px);
        }
        
        .course-image {
            height: 280px;
            background-size: cover;
            background-position: center;
            transition: transform 0.5s ease;
        }
        
        .course-card:hover .course-image {
            transform: scale(1.05);
        }
        
        .course-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            padding: 30px 20px 20px;
            text-align: center;
        }
        
        .course-overlay h3 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .age {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        /* Section Title */
        .section-title {
            text-align: center;
            margin: 60px 0 40px;
        }
        
        .section-title h2 {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .section-title p {
            color: var(--text-soft);
        }
        
        /* Resource Cards */
        .resources-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin: 50px 0;
        }
        
        .resource-card {
            text-align: center;
            padding: 40px 30px;
            background: var(--warm-card);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .resource-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }
        
        .resource-card i {
            font-size: 3.5rem;
            color: var(--accent);
            margin-bottom: 20px;
        }
        
        .resource-card h3 {
            color: var(--primary);
            font-size: 1.3rem;
        }
        
        /* Quiz card special style */
        .resource-card.quiz-card {
            background: linear-gradient(135deg, var(--warm-card) 0%, #FFF5E6 100%);
            border: 2px solid var(--accent);
        }
        
        .resource-card.quiz-card i {
            color: var(--accent-dark);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }
        
        /* About Section */
        .about-section {
            background: var(--soft-gray);
            padding: 80px 0;
            margin: 60px 0;
        }
        
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }
        
        .about-image {
            height: 400px;
            background-image: url('https://img.freepik.com/fotos-premium/mulher-jovem-feliz-usando-laptop-sentada-na-mesa-escrevendo-anotacoes-enquanto-assiste-a-webinar-estudando-on-line-olhando-para-a-tela-do-computador-aprendendo-aulas-on-line-ou-tendo-reuniao-de-chamada-virtual-trabalhando-remotamente-de-casa_967785-28315.jpg');
            background-size: cover;
            background-position: center;
            border-radius: var(--border-radius);
        }
        
        .about-content h3 {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .about-content p {
            color: var(--text-soft);
            line-height: 1.8;
            margin-bottom: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            text-align: center;
        }
        
        .stat-item {
            background: var(--warm-card);
            padding: 20px;
            border-radius: var(--border-radius-sm);
            box-shadow: var(--shadow-sm);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--accent);
        }
        
        .stat-label {
            color: var(--text-soft);
            font-size: 0.9rem;
        }
        
        /* Testimonials */
        .testimonials {
            padding: 60px 0;
            background: var(--warm-bg);
        }
        
        .testimonials h2 {
            text-align: center;
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 40px;
        }
        
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .testimonial-card {
            background: var(--warm-card);
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            transition: transform 0.3s ease;
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }
        
        .testimonial-text {
            font-style: italic;
            color: var(--text-soft);
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .author-info h4 {
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .author-info p {
            color: var(--text-soft);
            font-size: 0.85rem;
        }
        
        /* Contact Section */
        .contact-section {
            padding: 80px 0;
            background: var(--soft-gray);
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }
        
        .contact-info h3 {
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .contact-info p {
            color: var(--text-soft);
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .contact-details {
            list-style: none;
        }
        
        .contact-details li {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            color: var(--text-soft);
        }
        
        .contact-details li i {
            width: 40px;
            height: 40px;
            background: var(--warm-card);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: var(--accent);
            font-size: 1.2rem;
        }
        
        .contact-form .form-group {
            margin-bottom: 20px;
        }
        
        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.3s ease;
        }
        
        .contact-form input:focus,
        .contact-form textarea:focus {
            outline: none;
            border-color: var(--accent);
        }
        
        .contact-form textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
        }
        
        /* Footer */
        .footer {
            background: var(--text-dark);
            color: white;
            padding: 60px 0 30px;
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
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .course-grid,
            .resources-grid,
            .about-grid,
            .contact-grid,
            .footer-grid {
                grid-template-columns: 1fr;
            }
            
            .about-image {
                height: 250px;
            }
            
            .testimonials-grid {
                grid-template-columns: 1fr;
            }
            
            .navbar .container {
                flex-direction: column;
                gap: 15px;
            }
            
            .hero {
                margin-top: 120px;
                background-attachment: scroll;
            }
            
            .resources-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 480px) {
            .resources-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Barra de Navegação -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">English Explorer</a>
            <div class="user-greeting">
                <div class="welcome-badge">
                    <i class="fas fa-heart"></i>
                    Olá, <?php echo htmlspecialchars($apelido); ?> 👋
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Sair
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section COM IMAGEM DE FUNDO -->
    <section class="hero">
        <div class="hero-content">
            <h1>Faça seu inglês GO UP conosco!</h1>
            <p>A fluência é uma jornada. Comece a sua expedição hoje!</p>
        </div>
    </section>
    
    <section class="about-section">
        <div class="container">
            <div class="about-grid">
                <div class="about-image"></div>
                <div class="about-content">
                    <h3>Sua jornada começa aqui</h3>
                    <p>Transforme seus estudos em uma verdadeira exploração! Diga adeus ao método tradicional: aqui, você aprende e memoriza vocabulário de forma leve com nossos flashcards e dicionário integrado. Além disso, nosso mapa interativo leva você a uma viagem incrível para descobrir a cultura e os detalhes de novos países. O mundo do inglês espera por você. Comece a explorar agora!</p>
                    
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Título da seção -->
    <div class="section-title">
        <h2>Explore nossos recursos</h2>
        <p>Ferramentas interativas para tornar seu aprendizado mais eficiente e divertido</p>
    </div>

    <!-- Cards de recursos - AGORA COM 4 CARDS (incluindo o Quiz) -->
    <div class="resources-grid">
        <div class="resource-card" onclick="window.location.href='dicionario.php'">
            <i class="fas fa-book-open"></i>
            <h3>Dicionário</h3>
        </div>
        
        <div class="resource-card" onclick="window.location.href='mapa.php'">
            <i class="fas fa-map-marked-alt"></i>
            <h3>Mapa</h3>
        </div>
        
        <div class="resource-card" onclick="window.location.href='flashcards.php'">
            <i class="fas fa-layer-group"></i>
            <h3>Flashcards</h3>
        </div>
        
        <div class="resource-card" onclick="window.location.href='quizz.php'">
            <i class="fas fa-question-circle"></i>
            <h3>Quiz</h3>
        </div>
    </div>
    
    <!-- Depoimentos -->
    <section class="testimonials">
        <div class="container">
            <h2>O que dizem nossos usuários</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-text">"Os flashcards me ajudaram muito a aprender novas palavras vey."</div>
                    <div class="testimonial-author">
                        <img src="https://i.kym-cdn.com/entries/icons/facebook/000/045/572/ygona_capa.jpg" alt="Avatar" class="author-avatar">
                        <div class="author-info">
                            <h4>Samira Sato</h4>
                            <p>Estudante</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-text">"Olá gostaria de aprender novas gírias com o dicionário, e consegui."</div>
                    <div class="testimonial-author">
                        <img src="https://stickerly.pstatic.net/sticker_pack/WxJ1zyBznrtfS3eSeDWVcw/UE8SFV/15/97171814.png" alt="Avatar" class="author-avatar">
                        <div class="author-info">
                            <h4>Pedro Coxta</h4>
                            <p>Tik-toker</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-text">"Minha filha adorou aprender sobre os paises e suas curiosidades."</div>
                    <div class="testimonial-author">
                        <img src="https://i.pinimg.com/474x/bb/c3/e3/bbc3e3009e45bfb56761ae07227a5856.jpg?nii=t" alt="Avatar" class="author-avatar">
                        <div class="author-info">
                            <h4>Saori Kido</h4>
                            <p>Professora</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contato -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Vamos começar sua jornada?</h3>
                    <p>Entre em contato conosco e nos de seu feedback sobre o que achou de nossos metódos de se divertir enquanto aprende.</p>
                    <ul class="contact-details">
                        <li>
                            <i class="fas fa-phone"></i>
                            <span>(49) 918390-1603</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>grupoenglishexplorer@gmail.com</span>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>São Miguel do Oeste,SC- Brasil</span>
                        </li>
                    </ul>
                </div>
                <div class="contact-form">
                    <form action="#" method="POST">
                        <div class="form-group">
                            <input type="text" placeholder="Nome" required>
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="E-mail" required>
                        </div>
                        <div class="form-group">
                            <input type="text" placeholder="Assunto">
                        </div>
                        <div class="form-group">
                            <textarea placeholder="Sua mensagem" required></textarea>
                        </div>
                        <button type="submit" class="btn-submit">Enviar mensagem</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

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
                    <h4>Recursos</h4>
                    <ul>
                        <li><a href="dicionario.php">Dicionário</a></li>
                        <li><a href="mapa.php">Mapa Interativo</a></li>
                        <li><a href="flashcards.php">Flashcards</a></li>
                        <li><a href="quizz.php">Quiz</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#">Termos de uso</a></li>
                        <li><a href="#">Política de privacidade</a></li>
                        <li><a href="#">Cookies</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2026 English Explorer. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>