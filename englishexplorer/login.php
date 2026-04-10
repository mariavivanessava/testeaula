<?php
session_start();

// Arquivo para armazenar os usuários
$arquivoUsuarios = 'usuarios.json';

// Função para carregar usuários
function carregarUsuarios() {
    global $arquivoUsuarios;
    if (file_exists($arquivoUsuarios)) {
        $json = file_get_contents($arquivoUsuarios);
        return json_decode($json, true);
    }
    return [];
}

// Função para salvar usuários
function salvarUsuarios($usuarios) {
    global $arquivoUsuarios;
    $json = json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($arquivoUsuarios, $json);
}

// Inicializar array de usuários se não existir
$usuarios = carregarUsuarios();

$mensagem = '';
$erro = '';
$modo = $_GET['modo'] ?? 'login';

// Processar cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar'])) {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $apelido = trim($_POST['apelido'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';
    
    if (empty($nome)) {
        $erro = 'Por favor, informe seu nome completo.';
    } elseif (empty($email)) {
        $erro = 'Por favor, informe seu e-mail.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Por favor, informe um e-mail válido (deve conter @).';
    } elseif (empty($apelido)) {
        $erro = 'Por favor, escolha um apelido.';
    } elseif (empty($senha)) {
        $erro = 'Por favor, crie uma senha.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirmar_senha) {
        $erro = 'As senhas não coincidem.';
    } else {
        $email_existe = false;
        foreach ($usuarios as $usuario) {
            if ($usuario['email'] === $email) {
                $email_existe = true;
                break;
            }
        }
        
        if ($email_existe) {
            $erro = 'Este e-mail já está cadastrado.';
        } else {
            $apelido_existe = false;
            foreach ($usuarios as $usuario) {
                if ($usuario['apelido'] === $apelido) {
                    $apelido_existe = true;
                    break;
                }
            }
            
            if ($apelido_existe) {
                $erro = 'Este apelido já está em uso. Escolha outro.';
            } else {
                $novo_usuario = [
                    'id' => count($usuarios) + 1,
                    'nome' => $nome,
                    'email' => $email,
                    'apelido' => $apelido,
                    'senha' => password_hash($senha, PASSWORD_DEFAULT),
                    'data_cadastro' => date('Y-m-d H:i:s'),
                    'pontuacao' => 0,
                    'nivel' => 1
                ];
                
                $usuarios[] = $novo_usuario;
                salvarUsuarios($usuarios);
                
                $mensagem = 'Cadastro realizado com sucesso! Faça login para continuar.';
                $modo = 'login';
                $_POST = [];
            }
        }
    }
}

// Processar login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['entrar'])) {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    
    if (empty($email) || empty($senha)) {
        $erro = 'Por favor, preencha e-mail e senha.';
    } else {
        $usuario_encontrado = null;
        
        foreach ($usuarios as $usuario) {
            if ($usuario['email'] === $email && password_verify($senha, $usuario['senha'])) {
                $usuario_encontrado = $usuario;
                break;
            }
        }
        
        if ($usuario_encontrado) {
            $_SESSION['usuario_id'] = $usuario_encontrado['id'];
            $_SESSION['usuario_nome'] = $usuario_encontrado['nome'];
            $_SESSION['usuario_apelido'] = $usuario_encontrado['apelido'];
            $_SESSION['usuario_email'] = $usuario_encontrado['email'];
            $_SESSION['logado'] = true;
            $_SESSION['apelido'] = $usuario_encontrado['apelido'];
            
            header('Location:index.php');
            exit;
        } else {
            $erro = 'E-mail ou senha incorretos.';
        }
    }
}

// Processar logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Explorer - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #37598bff;
            --primary-light: #6B8CBE;
            --accent: #d49561ff;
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
            --success: #27ae60;
            --error: #e74c3c;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-image: linear-gradient(
                rgba(255, 249, 240, 0.85),
                rgba(255, 249, 240, 0.40)
            ), url('https://tse3.mm.bing.net/th/id/OIP.xOWIE5eOwnuIh2bm326xTAHaDr?w=768&h=381&rs=1&pid=ImgDetMain&o=7&rm=3');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        h1, h2, h3, .logo {
            font-family: 'Poppins', sans-serif;
        }

        /* Container principal */
        .login-container {
            max-width: 500px;
            width: 100%;
        }

        /* Logo */
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: 700;
        }

        .logo span {
            background: linear-gradient(135deg, var(--accent) 0%, var(--primary) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .logo p {
            color: var(--text-soft);
            margin-top: 10px;
            font-size: 1rem;
        }

        /* Card */
        .login-card {
            background: var(--warm-card);
            border-radius: var(--border-radius);
            padding: 40px;
            box-shadow: var(--shadow-md);
            animation: fadeInUp 0.5s ease;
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

        /* Tabs */
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            background: var(--soft-gray);
            padding: 5px;
            border-radius: 60px;
        }

        .tab-btn {
            flex: 1;
            background: transparent;
            border: none;
            padding: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            color: var(--text-soft);
            transition: all 0.3s;
            border-radius: 50px;
            font-family: 'Inter', sans-serif;
        }

        .tab-btn i {
            margin-right: 8px;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            box-shadow: var(--shadow-sm);
        }

        .tab-btn:hover:not(.active) {
            background: rgba(74,111,165,0.1);
            color: var(--primary);
        }

        /* Tab Content */
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
            font-size: 0.9rem;
        }

        .form-group label i {
            margin-right: 8px;
            color: var(--primary);
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #E8E0D5;
            border-radius: var(--border-radius-sm);
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
            background: var(--warm-bg);
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(232, 184, 107, 0.1);
        }

        .form-group input.error {
            border-color: var(--error);
        }

        /* Form Row */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        /* Botões */
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
            font-family: 'Inter', sans-serif;
        }

        .btn-submit i {
            margin-right: 8px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* Mensagens */
        .message {
            padding: 12px 15px;
            border-radius: var(--border-radius-sm);
            margin-bottom: 20px;
            animation: slideDown 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .message i {
            font-size: 1.1rem;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid var(--success);
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid var(--error);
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

        /* Ajuda de texto */
        .help-text {
            font-size: 0.75rem;
            color: var(--text-soft);
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .help-text i {
            font-size: 0.7rem;
            color: var(--accent);
        }

        /* Link voltar */
        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(74,111,165,0.1);
            border-radius: 50px;
        }

        .back-link a:hover {
            background: rgba(74,111,165,0.2);
            transform: translateX(-5px);
        }

        /* Responsividade */
        @media (max-width: 480px) {
            .login-card {
                padding: 25px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .logo h1 {
                font-size: 2rem;
            }

            .tab-btn {
                font-size: 0.9rem;
                padding: 10px;
            }

            .tab-btn i {
                margin-right: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1>English <span>Explorer</span></h1>
            <p>Sua jornada para fluência começa aqui!</p>
        </div>

        <div class="login-card">
            <!-- Tabs -->
            <div class="tabs">
                <button class="tab-btn <?php echo $modo === 'login' ? 'active' : ''; ?>" onclick="switchTab('login')">
                    <i class="fas fa-sign-in-alt"></i> Entrar
                </button>
                <button class="tab-btn <?php echo $modo === 'cadastro' ? 'active' : ''; ?>" onclick="switchTab('cadastro')">
                    <i class="fas fa-user-plus"></i> Cadastrar
                </button>
            </div>

            <?php if ($mensagem): ?>
                <div class="message success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo $mensagem; ?></span>
                </div>
            <?php endif; ?>
            
            <?php if ($erro): ?>
                <div class="message error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $erro; ?></span>
                </div>
            <?php endif; ?>

            <!-- Login Tab -->
            <div id="login-tab" class="tab-content <?php echo $modo === 'login' ? 'active' : ''; ?>">
                <form method="POST" action="login.php">
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> E-mail</label>
                        <input type="email" name="email" required 
                               placeholder="seu@email.com"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Senha</label>
                        <input type="password" name="senha" required 
                               placeholder="Digite sua senha">
                    </div>
                    
                    <button type="submit" name="entrar" class="btn-submit">
                        <i class="fas fa-arrow-right"></i> Entrar
                    </button>
                </form>
            </div>

            <!-- Cadastro Tab -->
            <div id="cadastro-tab" class="tab-content <?php echo $modo === 'cadastro' ? 'active' : ''; ?>">
                <form method="POST" action="login.php?modo=cadastro" id="formCadastro">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nome Completo</label>
                        <input type="text" name="nome" required 
                               placeholder="Digite seu nome completo"
                               value="<?php echo htmlspecialchars($_POST['nome'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> E-mail</label>
                        <input type="email" name="email" required 
                               placeholder="seu@email.com"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        <div class="help-text">
                            <i class="fas fa-info-circle"></i> O e-mail deve conter @
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user-tag"></i> Apelido</label>
                        <input type="text" name="apelido" required 
                               placeholder="Como quer ser chamado?"
                               value="<?php echo htmlspecialchars($_POST['apelido'] ?? ''); ?>">
                        <div class="help-text">
                            <i class="fas fa-info-circle"></i> Seu nome de exibição no site
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-key"></i> Senha</label>
                        <input type="password" name="senha" id="senha" required 
                               placeholder="Crie uma senha">
                        <div class="help-text">
                            <i class="fas fa-info-circle"></i> A senha deve ter pelo menos 6 caracteres
                        </div>
                    </div>
                    
                    <button type="submit" name="cadastrar" class="btn-submit">
                        <i class="fas fa-user-plus"></i> Criar Conta
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Alternar entre abas
        function switchTab(tab) {
            const url = new URL(window.location.href);
            url.searchParams.set('modo', tab);
            window.history.pushState({}, '', url);
            
            document.getElementById('login-tab').classList.remove('active');
            document.getElementById('cadastro-tab').classList.remove('active');
            document.getElementById(`${tab}-tab`).classList.add('active');
            
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            if (tab === 'login') {
                buttons[0].classList.add('active');
            } else {
                buttons[1].classList.add('active');
            }
        }
        
        // Validação de senha em tempo real
        const senhaInput = document.getElementById('senha');
        const confirmarInput = document.getElementById('confirmar_senha');
        
        if (senhaInput && confirmarInput) {
            function validarSenha() {
                const senha = senhaInput.value;
                const confirmar = confirmarInput.value;
                
                if (confirmar.length > 0 && senha !== confirmar) {
                    confirmarInput.setCustomValidity('As senhas não coincidem');
                } else {
                    confirmarInput.setCustomValidity('');
                }
                
                if (senha.length > 0 && senha.length < 6) {
                    senhaInput.setCustomValidity('A senha deve ter pelo menos 6 caracteres');
                } else {
                    senhaInput.setCustomValidity('');
                }
            }
            
            senhaInput.addEventListener('input', validarSenha);
            confirmarInput.addEventListener('input', validarSenha);
        }
        
        // Validação de e-mail
        const emailInput = document.querySelector('input[name="email"]');
        if (emailInput) {
            emailInput.addEventListener('input', function() {
                if (this.value && !this.value.includes('@')) {
                    this.setCustomValidity('O e-mail deve conter @');
                } else {
                    this.setCustomValidity('');
                }
            });
        }
    </script>
</body>
</html>