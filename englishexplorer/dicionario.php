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

// Arquivo para armazenar as palavras
$arquivoPalavras = 'palavras.json';

// Função para carregar palavras do arquivo JSON
function carregarPalavras() {
    global $arquivoPalavras;
    if (file_exists($arquivoPalavras)) {
        $json = file_get_contents($arquivoPalavras);
        return json_decode($json, true);
    }
    return [];
}

// Função para salvar palavras no arquivo JSON
function salvarPalavras($palavras) {
    global $arquivoPalavras;
    $json = json_encode($palavras, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($arquivoPalavras, $json);
}

// Dicionário inicial com palavras e gírias (mais de 70 itens)
$dicionarioInicial = [
    // Palavras comuns em inglês
    [
        'categoria' => 'palavra',
        'termo' => 'Hello',
        'significado' => 'Olá - Saudação comum em inglês',
        'exemplo' => 'Hello, how are you?'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Goodbye',
        'significado' => 'Adeus - Despedida',
        'exemplo' => 'Goodbye, see you tomorrow!'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Friend',
        'significado' => 'Amigo - Pessoa com quem temos afinidade',
        'exemplo' => 'She is my best friend.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Beautiful',
        'significado' => 'Bonito(a) - Algo agradável aos olhos',
        'exemplo' => 'The sunset is beautiful.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Delicious',
        'significado' => 'Delicioso - Comida saborosa',
        'exemplo' => 'This cake is delicious!'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Happy',
        'significado' => 'Feliz - Estado de alegria',
        'exemplo' => 'I am happy today!'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Sad',
        'significado' => 'Triste - Estado de tristeza',
        'exemplo' => 'The movie made me sad.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Fast',
        'significado' => 'Rápido - Algo com alta velocidade',
        'exemplo' => 'The car is very fast.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Slow',
        'significado' => 'Devagar - Algo com baixa velocidade',
        'exemplo' => 'The turtle is slow.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Big',
        'significado' => 'Grande - Algo de tamanho grande',
        'exemplo' => 'That is a big house.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Small',
        'significado' => 'Pequeno - Algo de tamanho reduzido',
        'exemplo' => 'I have a small dog.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'New',
        'significado' => 'Novo - Algo recente',
        'exemplo' => 'I bought a new phone.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Old',
        'significado' => 'Velho - Algo antigo',
        'exemplo' => 'This is an old building.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Good',
        'significado' => 'Bom - Algo positivo',
        'exemplo' => 'This is a good idea.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Bad',
        'significado' => 'Ruim - Algo negativo',
        'exemplo' => 'That was a bad decision.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Easy',
        'significado' => 'Fácil - Algo simples de fazer',
        'exemplo' => 'The test was easy.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Hard',
        'significado' => 'Difícil - Algo complicado',
        'exemplo' => 'Math is hard for some people.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Work',
        'significado' => 'Trabalho - Atividade profissional',
        'exemplo' => 'I go to work every day.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Study',
        'significado' => 'Estudar - Aprender algo',
        'exemplo' => 'I need to study for the exam.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Family',
        'significado' => 'Família - Grupo de parentes',
        'exemplo' => 'I love my family.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'House',
        'significado' => 'Casa - Lugar onde se mora',
        'exemplo' => 'They have a beautiful house.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Car',
        'significado' => 'Carro - Veículo automotor',
        'exemplo' => 'My car is red.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Food',
        'significado' => 'Comida - Alimento',
        'exemplo' => 'I love Italian food.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Water',
        'significado' => 'Água - Líquido essencial',
        'exemplo' => 'Drink plenty of water.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Time',
        'significado' => 'Tempo - Duração ou momento',
        'exemplo' => 'What time is it?'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Day',
        'significado' => 'Dia - Período de 24 horas',
        'exemplo' => 'Have a nice day!'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Night',
        'significado' => 'Noite - Período escuro do dia',
        'exemplo' => 'I sleep at night.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Love',
        'significado' => 'Amor - Sentimento profundo',
        'exemplo' => 'I love you.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Dream',
        'significado' => 'Sonho - Imaginação durante o sono ou objetivo',
        'exemplo' => 'Follow your dreams.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Music',
        'significado' => 'Música - Arte dos sons',
        'exemplo' => 'I listen to music every day.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Movie',
        'significado' => 'Filme - Obra cinematográfica',
        'exemplo' => 'Let\'s watch a movie.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Book',
        'significado' => 'Livro - Conjunto de páginas escritas',
        'exemplo' => 'I am reading a good book.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'School',
        'significado' => 'Escola - Instituição de ensino',
        'exemplo' => 'The school is nearby.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Teacher',
        'significado' => 'Professor - Quem ensina',
        'exemplo' => 'The teacher is very kind.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Student',
        'significado' => 'Estudante - Quem aprende',
        'exemplo' => 'She is a good student.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'City',
        'significado' => 'Cidade - Grande centro urbano',
        'exemplo' => 'New York is a big city.'
    ],
    [
        'categoria' => 'palavra',
        'termo' => 'Country',
        'significado' => 'País - Nação',
        'exemplo' => 'Brazil is my country.'
    ],
    
    // Gírias e expressões em inglês
    [
        'categoria' => 'giria',
        'termo' => 'Cool',
        'significado' => 'Legal, maneiro - Expressão de aprovação',
        'exemplo' => 'That\'s a cool shirt!'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Awesome',
        'significado' => 'Incrível, fantástico - Algo muito bom',
        'exemplo' => 'The concert was awesome!'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'What\'s up?',
        'significado' => 'E aí? Como vai? - Saudação informal',
        'exemplo' => 'Hey, what\'s up?'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'No way!',
        'significado' => 'Não acredito! - Expressão de surpresa',
        'exemplo' => 'You won the lottery? No way!'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Hang out',
        'significado' => 'Sair, passar tempo com alguém',
        'exemplo' => 'Let\'s hang out this weekend.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'OMG',
        'significado' => 'Oh My God - Ai meu Deus! Expressão de surpresa',
        'exemplo' => 'OMG! I can\'t believe it!'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'LOL',
        'significado' => 'Laughing Out Loud - Rindo muito',
        'exemplo' => 'That meme is so funny, LOL!'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'BTW',
        'significado' => 'By The Way - A propósito',
        'exemplo' => 'BTW, did you see the game?'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'IDK',
        'significado' => 'I Don\'t Know - Eu não sei',
        'exemplo' => 'IDK what to do.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Gonna',
        'significado' => 'Going to - Vou (forma informal)',
        'exemplo' => 'I\'m gonna go now.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Wanna',
        'significado' => 'Want to - Querer (forma informal)',
        'exemplo' => 'Do you wanna come?'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Gotta',
        'significado' => 'Got to - Tenho que (forma informal)',
        'exemplo' => 'I gotta go now.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Kinda',
        'significado' => 'Kind of - Tipo, meio que',
        'exemplo' => 'I\'m kinda tired.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Sorta',
        'significado' => 'Sort of - Mais ou menos',
        'exemplo' => 'It\'s sorta complicated.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Yeah',
        'significado' => 'Sim - Forma informal de yes',
        'exemplo' => 'Yeah, I agree.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Nope',
        'significado' => 'Não - Forma informal de no',
        'exemplo' => 'Nope, not today.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Yep',
        'significado' => 'Sim - Forma informal de yes',
        'exemplo' => 'Yep, that\'s right.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Chill out',
        'significado' => 'Relaxar, ficar tranquilo',
        'exemplo' => 'Just chill out, everything is fine.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Awesome sauce',
        'significado' => 'Algo extremamente legal',
        'exemplo' => 'That movie was awesome sauce!'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Beat',
        'significado' => 'Exausto, muito cansado',
        'exemplo' => 'I worked all day, I\'m beat.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Binge watch',
        'significado' => 'Maratonar uma série',
        'exemplo' => 'I binge watched the entire season.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Crush',
        'significado' => 'Paixão, interesse amoroso',
        'exemplo' => 'She is my crush.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Epic fail',
        'significado' => 'Fracasso épico, falha total',
        'exemplo' => 'My attempt to cook was an epic fail.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Facepalm',
        'significado' => 'Gesto de frustração com a mão no rosto',
        'exemplo' => 'When he said that, I did a facepalm.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Ghosting',
        'significado' => 'Sumir, parar de responder mensagens',
        'exemplo' => 'He stopped talking to me, total ghosting.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'GOAT',
        'significado' => 'Greatest Of All Time - Melhor de todos os tempos',
        'exemplo' => 'Michael Jordan is the GOAT.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Hater',
        'significado' => 'Pessoa que critica negativamente',
        'exemplo' => 'Don\'t listen to the haters.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'It\'s lit',
        'significado' => 'Está animado, muito legal',
        'exemplo' => 'The party was lit!'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Netflix and chill',
        'significado' => 'Frase usada para convidar alguém para assistir Netflix (geralmente com segundas intenções)',
        'exemplo' => 'Do you want to Netflix and chill?'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'On point',
        'significado' => 'Perfeito, impecável',
        'exemplo' => 'Your outfit is on point!'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Salty',
        'significado' => 'Amargurado, irritado',
        'exemplo' => 'Why are you so salty today?'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Savage',
        'significado' => 'Alguém sem filtros, que fala o que pensa',
        'exemplo' => 'That response was savage!'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Shade',
        'significado' => 'Desrespeito disfarçado, indireta',
        'exemplo' => 'She was throwing shade at him.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Squad',
        'significado' => 'Grupo de amigos próximos',
        'exemplo' => 'Going out with my squad tonight.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Throwback',
        'significado' => 'Recordação, nostalgia',
        'exemplo' => 'Throwback to our vacation last year.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'YOLO',
        'significado' => 'You Only Live Once - Você só vive uma vez',
        'exemplo' => 'Let\'s go skydiving, YOLO!'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Catch up',
        'significado' => 'Colocar a conversa em dia',
        'exemplo' => 'Let\'s catch up over coffee.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Freak out',
        'significado' => 'Surtar, ficar muito nervoso',
        'exemplo' => 'Don\'t freak out, it\'s not a big deal.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Give a hand',
        'significado' => 'Dar uma mão, ajudar',
        'exemplo' => 'Can you give me a hand?'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Hit the road',
        'significado' => 'Pegar a estrada, sair',
        'exemplo' => 'We should hit the road early.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Keep in touch',
        'significado' => 'Manter contato',
        'exemplo' => 'Let\'s keep in touch after graduation.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Piece of cake',
        'significado' => 'Moleza, algo muito fácil',
        'exemplo' => 'The test was a piece of cake.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Pull an all-nighter',
        'significado' => 'Virar a noite estudando ou trabalhando',
        'exemplo' => 'I had to pull an all-nighter for the exam.'
    ],
    [
        'categoria' => 'giria',
        'termo' => 'Sit tight',
        'significado' => 'Aguardar pacientemente',
        'exemplo' => 'Just sit tight, help is coming.'
    ]
];

// Carregar palavras existentes ou criar novo arquivo com dicionário inicial
$palavras = carregarPalavras();

// FORÇAR ATUALIZAÇÃO: se o arquivo tiver menos de 70 palavras, recria com o dicionário completo
if (empty($palavras) || count($palavras) < 70) {
    $palavras = $dicionarioInicial;
    salvarPalavras($palavras);
    $mensagem = 'Dicionário atualizado com ' . count($palavras) . ' palavras!';
}
// Processar adição de nova palavra
$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['adicionar'])) {
    $categoria = $_POST['categoria'] ?? 'palavra';
    $termo = trim($_POST['termo'] ?? '');
    $significado = trim($_POST['significado'] ?? '');
    $exemplo = trim($_POST['exemplo'] ?? '');
    
    if (empty($termo) || empty($significado)) {
        $erro = 'Por favor, preencha o termo e o significado!';
    } else {
        // Verificar se a palavra já existe
        $existe = false;
        foreach ($palavras as $p) {
            if (strtolower($p['termo']) === strtolower($termo)) {
                $existe = true;
                break;
            }
        }
        
        if ($existe) {
            $erro = 'Esta palavra/gíria já existe no dicionário!';
        } else {
            $novaPalavra = [
                'categoria' => $categoria,
                'termo' => $termo,
                'significado' => $significado,
                'exemplo' => $exemplo
            ];
            
            $palavras[] = $novaPalavra;
            salvarPalavras($palavras);
            $mensagem = 'Palavra adicionada com sucesso!';
        }
    }
}

// Processar exclusão de palavra
if (isset($_GET['excluir'])) {
    $index = (int)$_GET['excluir'];
    if (isset($palavras[$index])) {
        array_splice($palavras, $index, 1);
        salvarPalavras($palavras);
        $mensagem = 'Palavra removida com sucesso!';
    }
    header('Location: dicionario.php');
    exit;
}

// Filtrar por categoria
$categoriaFiltro = $_GET['categoria'] ?? 'todas';
$busca = $_GET['busca'] ?? '';

$palavrasFiltradas = $palavras;
if ($categoriaFiltro !== 'todas') {
    $palavrasFiltradas = array_filter($palavras, function($p) use ($categoriaFiltro) {
        return $p['categoria'] === $categoriaFiltro;
    });
}

if (!empty($busca)) {
    $palavrasFiltradas = array_filter($palavrasFiltradas, function($p) use ($busca) {
        return stripos($p['termo'], $busca) !== false || 
               stripos($p['significado'], $busca) !== false;
    });
}

// Ordenar palavras em ordem alfabética
usort($palavrasFiltradas, function($a, $b) {
    return strcmp($a['termo'], $b['termo']);
});
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Explorer - Dicionário</title>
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
            color: #4A6FA5;
            font-size: 1.9rem;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        
        /* Cards */
        .content-card {
            background: var(--warm-card);
            border-radius: var(--border-radius);
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: var(--shadow-md);
        }
        
        .content-card h2 {
            color: var(--primary);
            margin-bottom: 25px;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Formulário */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--accent);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 40px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        /* Mensagens */
        .message {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            animation: slideDown 0.3s ease;
        }
        
        .success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .error {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Filtros */
        .filters {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .filter-btn {
            background: var(--soft-gray);
            color: var(--text-soft);
            padding: 8px 24px;
            border-radius: 40px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .filter-btn.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
        }
        
        .filter-btn:hover:not(.active) {
            background: #e0e0e0;
            transform: translateY(-2px);
        }
        
        .search-box {
            flex: 1;
            min-width: 250px;
        }
        
        .search-box input {
            width: 100%;
            padding: 8px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 40px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--accent);
        }
        
        /* Stats */
        .stats {
            background: var(--soft-gray);
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            color: var(--text-soft);
            font-weight: 500;
        }
        
        /* Grid de palavras - 3 por linha */
        .dictionary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
        
        .word-card {
            background: var(--warm-card);
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: var(--border-radius-sm);
            padding: 20px;
            transition: all 0.3s ease;
            position: relative;
            box-shadow: var(--shadow-sm);
        }
        
        .word-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }
        
        .word-category {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .category-palavra {
            background: linear-gradient(135deg, #e3f2fd, #bbdef5);
            color: #1976d2;
        }
        
        .category-giria {
            background: linear-gradient(135deg, #fff3e0, #ffe0b5);
            color: #f57c00;
        }
        
        .word-term {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 12px;
            padding-right: 80px;
        }
        
        .word-meaning {
            font-size: 0.95rem;
            color: var(--text-soft);
            margin-bottom: 12px;
            line-height: 1.5;
        }
        
        .word-meaning strong {
            color: var(--text-dark);
        }
        
        .word-example {
            background: var(--soft-gray);
            padding: 12px;
            border-radius: 10px;
            font-style: italic;
            color: var(--text-soft);
            font-size: 0.85rem;
            margin-top: 12px;
        }
        
        .delete-btn {
            display: inline-block;
            margin-top: 15px;
            background: #db9a44ff;
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.8rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .delete-btn:hover {
            background: #ec832cff;
            transform: scale(1.05);
        }
        
        .no-results {
            text-align: center;
            padding: 60px;
            color: var(--text-soft);
            font-size: 1.1rem;
        }
        
        .no-results i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--accent);
        }
        
        /* Responsividade - ajusta para 2 colunas em tablets e 1 em celular */
        @media (max-width: 1024px) {
            .dictionary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .navbar .container {
                flex-direction: column;
                gap: 15px;
            }
            
            .hero {
                margin-top: 140px;
            }
            
            .dictionary-grid {
                grid-template-columns: 1fr;
            }
            
            .filters {
                flex-direction: column;
            }
            
            .filter-btn {
                width: 100%;
                text-align: center;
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
            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar igual ao index e mapa -->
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>📖 Dicionário</h1>
            <p>Speak like a native!</p>
        </div>
    </section>

    <div class="container">
        <?php if ($mensagem): ?>
            <div class="message success">
                <i class="fas fa-check-circle"></i> <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($erro): ?>
            <div class="message error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $erro; ?>
            </div>
        <?php endif; ?>

        <!-- Formulário para adicionar palavra -->
        <div class="content-card">
            <h2>
                <i class="fas fa-plus-circle" style="color: var(--accent);"></i> 
                Adicionar nova palavra ou gíria
            </h2>
            <form method="POST" action="dicionario.php">
                <div class="form-group">
                    <label>Categoria:</label>
                    <select name="categoria" required>
                        <option value="palavra">📖 Palavra</option>
                        <option value="giria">💬 Gíria</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Termo (palavra/gíria):</label>
                    <input type="text" name="termo" required placeholder="Ex: Awesome">
                </div>
                
                <div class="form-group">
                    <label>Significado em Português:</label>
                    <textarea name="significado" required placeholder="Ex: Incrível, fantástico"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Exemplo de uso (opcional):</label>
                    <textarea name="exemplo" placeholder="Ex: That's awesome!"></textarea>
                </div>
                
                <button type="submit" name="adicionar" class="btn-submit">
                    <i class="fas fa-save"></i> Adicionar ao Dicionário
                </button>
            </form>
        </div>

        <!-- Filtros -->
        <div class="content-card">
            <div class="filters">
                <a href="?categoria=todas" class="filter-btn <?php echo $categoriaFiltro === 'todas' ? 'active' : ''; ?>">
                    📚 Todas
                </a>
                <a href="?categoria=palavra" class="filter-btn <?php echo $categoriaFiltro === 'palavra' ? 'active' : ''; ?>">
                    📖 Palavras
                </a>
                <a href="?categoria=giria" class="filter-btn <?php echo $categoriaFiltro === 'giria' ? 'active' : ''; ?>">
                    💬 Gírias
                </a>
                <div class="search-box">
                    <form method="GET" action="dicionario.php">
                        <input type="hidden" name="categoria" value="<?php echo $categoriaFiltro; ?>">
                        <input type="text" name="busca" placeholder="🔍 Buscar palavra ou significado..." 
                               value="<?php echo htmlspecialchars($busca); ?>">
                    </form>
                </div>
            </div>

            <div class="stats">
                <i class="fas fa-chart-bar"></i> Total: <?php echo count($palavrasFiltradas); ?> palavras/gírias encontradas
            </div>

            <div class="dictionary-grid">
                <?php if (empty($palavrasFiltradas)): ?>
                    <div class="no-results">
                        <i class="fas fa-frown"></i><br>
                        Nenhuma palavra encontrada. Que tal adicionar uma nova?
                    </div>
                <?php else: ?>
                    <?php 
                    $indiceReal = 0;
                    foreach ($palavras as $indice => $palavra): 
                        // Verificar se a palavra está nos filtrados
                        $estaNosFiltrados = false;
                        foreach ($palavrasFiltradas as $pf) {
                            if ($pf === $palavra) {
                                $estaNosFiltrados = true;
                                break;
                            }
                        }
                        if (!$estaNosFiltrados) continue;
                    ?>
                        <div class="word-card">
                            <span class="word-category category-<?php echo $palavra['categoria']; ?>">
                                <?php echo $palavra['categoria'] === 'palavra' ? '📖 Palavra' : '💬 Gíria'; ?>
                            </span>
                            <div class="word-term"><?php echo htmlspecialchars($palavra['termo']); ?></div>
                            <div class="word-meaning">
                                <strong>Significado:</strong> <?php echo htmlspecialchars($palavra['significado']); ?>
                            </div>
                            <?php if (!empty($palavra['exemplo'])): ?>
                                <div class="word-example">
                                    <strong>Exemplo:</strong> "<?php echo htmlspecialchars($palavra['exemplo']); ?>"
                                </div>
                            <?php endif; ?>
                            <a href="?excluir=<?php echo $indice; ?>&categoria=<?php echo $categoriaFiltro; ?>&busca=<?php echo urlencode($busca); ?>" 
                               class="delete-btn" 
                               onclick="return confirm('Tem certeza que deseja excluir esta palavra?')">
                                <i class="fas fa-trash-alt"></i> Excluir
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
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
</body>
</html>