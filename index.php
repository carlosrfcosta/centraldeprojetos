<?php
require __DIR__ . '/config.php';
try {
    $projects = db()->query('SELECT * FROM projects ORDER BY featured DESC, created_at DESC')->fetchAll();
    $siteTitle = setting('site_title', SITE_NAME);
    $intro = setting('site_intro', 'Um espaço para apresentar meus projetos, ideias e trabalhos digitais.');
    $about = setting('about_text', 'Sou apaixonado por tecnologia, inovação e desenvolvimento de projetos.');
    $whatsapp = setting('whatsapp', '');
} catch (Throwable $ex) {
    http_response_code(500);
    exit('O site ainda não foi instalado. Configure o banco em config.php e acesse install.php.');
}
$categories = array_values(array_unique(array_map(fn($p) => $p['category'], $projects)));
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="<?=e($intro)?>"><title><?=e($siteTitle)?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="topbar"><a class="brand" href="#inicio"><?=e($siteTitle)?></a><nav><a href="#inicio">Início</a><a href="#projetos">Projetos</a><a href="#sobre">Sobre</a><a href="#contato">Contato</a></nav></header>
<section class="hero" id="inicio"><span class="eyebrow">PORTFÓLIO DIGITAL</span><h1>Ideias que se transformam em <span>projetos.</span></h1><p><?=e($intro)?></p><a class="btn" href="#projetos">Explorar projetos</a></section>
<main><section class="section" id="projetos"><div class="section-heading"><div><span class="eyebrow">MEU TRABALHO</span><h2>Projetos em destaque</h2></div><p>Conheça alguns dos trabalhos publicados.</p></div>
<?php if ($projects): ?><div class="filters"><button class="filter active" data-filter="*">Todos</button><?php foreach ($categories as $cat): ?><button class="filter" data-filter="<?=e($cat)?>"><?=e($cat)?></button><?php endforeach; ?></div><div class="project-grid" id="projectGrid">
<?php foreach ($projects as $p): ?><article class="project-card" data-category="<?=e($p['category'])?>"><?php if ($p['image']): ?><img src="<?=e($p['image'])?>" alt="<?=e($p['title'])?>" loading="lazy"><?php else: ?><div class="image-placeholder">PROJETO</div><?php endif; ?><div class="project-body"><span class="pill"><?=e($p['category'])?></span><?php if ($p['featured']): ?><span class="pill featured">Destaque</span><?php endif; ?><h3><?=e($p['title'])?></h3><p><?=nl2br(e($p['description']))?></p><?php if ($p['project_url']): ?><a class="text-link" href="<?=e($p['project_url'])?>" target="_blank" rel="noopener noreferrer">Ver projeto ↗</a><?php endif; ?></div></article><?php endforeach; ?></div>
<?php else: ?><div class="empty"><h3>Seus projetos aparecerão aqui.</h3><p>Entre no painel administrativo para publicar o primeiro projeto.</p><a class="btn" href="admin/login.php">Acessar painel</a></div><?php endif; ?></section>
<section class="about" id="sobre"><div class="about-inner"><span class="eyebrow">QUEM SOU</span><h2>Sobre mim</h2><p><?=nl2br(e($about))?></p></div></section>
<section class="section contact" id="contato"><span class="eyebrow">VAMOS CONVERSAR?</span><h2>Tem uma ideia ou proposta?</h2><p>Entre em contato para conversar sobre projetos e oportunidades.</p><?php if ($whatsapp): ?><a class="btn" href="https://wa.me/<?=e(preg_replace('/\D+/', '', $whatsapp))?>" target="_blank" rel="noopener noreferrer">Falar pelo WhatsApp</a><?php endif; ?></section></main>
<footer>© <?=date('Y')?> <?=e($siteTitle)?>. Todos os direitos reservados. <a href="admin/login.php">Área administrativa</a></footer>
<script>
document.querySelectorAll('.filter').forEach(button=>button.addEventListener('click',()=>{document.querySelectorAll('.filter').forEach(b=>b.classList.remove('active'));button.classList.add('active');document.querySelectorAll('.project-card').forEach(card=>{card.hidden=button.dataset.filter!=='*'&&card.dataset.category!==button.dataset.filter;});}));
</script></body></html>
