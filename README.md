# centraldeprojetos
CENTRAL DE PROJETOS - PHP + MYSQL - INSTALAÇÃO NO CPANEL

REQUISITOS
- PHP 8.0 ou superior (recomendado 8.1+)
- MySQL/MariaDB
- Extensões PDO, pdo_mysql e fileinfo habilitadas

INSTALAÇÃO
1. No cPanel, crie um banco MySQL e um usuário em "Bancos de dados MySQL".
2. Associe o usuário ao banco e conceda TODOS os privilégios.
3. Abra config.php e preencha DB_NAME, DB_USER e DB_PASS com os nomes completos fornecidos pelo cPanel (normalmente incluem o prefixo da conta). DB_HOST geralmente é localhost.
4. Envie o conteúdo desta pasta para public_html (ou para uma subpasta do domínio).
5. Confira se a pasta uploads tem permissão de escrita pelo PHP. Normalmente 755 funciona; se necessário, peça orientação à hospedagem antes de alterar permissões.
6. Acesse https://SEU-DOMINIO/install.php e crie o primeiro administrador. A senha deve ter pelo menos 10 caracteres.
7. APAGUE install.php pelo Gerenciador de Arquivos do cPanel após a instalação.
8. Entre em https://SEU-DOMINIO/admin/login.php.

USO
- No painel, clique em Novo projeto para publicar.
- Você pode adicionar título, descrição, categoria, link, imagem e marcar destaque.
- Em Configurações, altere nome do site, apresentação, texto Sobre mim e WhatsApp.
- O site público é a página inicial do domínio.

SEGURANÇA
- Use HTTPS/SSL no domínio.
- Não compartilhe config.php nem a senha administrativa.
- Mantenha PHP atualizado e faça backup do banco e da pasta uploads.
- O upload aceita JPG, PNG, WEBP e GIF até 4 MB. A pasta uploads bloqueia execução de scripts PHP via .htaccess.
- Não deixe install.php no servidor após concluir a instalação.

Se seu cPanel oferecer seletor de versão PHP, escolha PHP 8.1 ou superior.
