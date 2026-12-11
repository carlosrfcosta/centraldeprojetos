<?php
require __DIR__ . '/config.php';
$error = '';
$done = false;
try {
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(190) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS projects (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(180) NOT NULL,
        description TEXT NOT NULL,
        category VARCHAR(80) NOT NULL DEFAULT 'Outros',
        project_url VARCHAR(500) DEFAULT NULL,
        image VARCHAR(255) DEFAULT NULL,
        featured TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        setting_key VARCHAR(100) PRIMARY KEY,
        setting_value TEXT NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $count = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        check_csrf();
        if ($count > 0) {
            $done = true;
        } else {
            $name = trim($_POST['name'] ?? '');
            $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? '';
            if ($name === '' || !$email || strlen($password) < 10) {
                $error = 'Preencha o nome, informe um e-mail válido e use uma senha com pelo menos 10 caracteres.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO admins (name,email,password_hash) VALUES (?,?,?)');
                $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $done = true;
            }
        }
    }
} catch (Throwable $ex) {
    $error = 'Não foi possível instalar. Confira os dados do banco no config.php e se o banco/usuário foram criados no cPanel.';
}
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Instalação</title><link rel="stylesheet" href="assets/style.css"></head><body class="admin-bg"><main class="form-box"><h1>Instalar Central de Projetos</h1>
<?php if ($done): ?><div class="notice">Instalação concluída ou administrador já cadastrado. Por segurança, apague o arquivo <b>install.php</b> e acesse <a href="admin/login.php">o painel administrativo</a>.</div>
<?php else: ?>
<p>Crie o primeiro acesso administrativo.</p><?php if ($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Seu nome</label><input name="name" required><label>E-mail</label><input type="email" name="email" required><label>Senha (mínimo 10 caracteres)</label><input type="password" name="password" minlength="10" required><button class="btn" type="submit">Instalar e criar administrador</button></form>
<?php endif; ?></main></body></html>
