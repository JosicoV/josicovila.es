<?php

declare(strict_types=1);

require __DIR__ . '/includes/obras/relatos.php';
require __DIR__ . '/includes/obras/libros.php';
require __DIR__ . '/includes/obras/musica.php';

$ruta = explode('?', $_SERVER['REQUEST_URI'] ?? '', 2)[0];
$portada = in_array($ruta, ['/obras', '/obras/'], true);
preg_match('~\A/obras/(relatos|libros|musica)(?:/([a-z0-9]+(?:-[a-z0-9]+)*))?/?\z~', $ruta, $partes);
$categoria = $partes[1] ?? '';
$slug = $partes[2] ?? '';
$esLibro = $categoria === 'libros';
$esMusica = $categoria === 'musica';
$listado = $categoria !== '' && $slug === '';
$catalogo = match ($categoria) {
    'libros' => obrasCatalogoLibros(),
    'relatos' => $listado ? obrasCatalogoRelatos(OBRAS_RELATOS_VISIBLES) : [],
    'musica' => $listado ? obrasCatalogoMusica() : [],
    default => [],
};
$obra = $catalogo[$slug] ?? null;
if ($categoria === 'relatos' && !$listado) {
    $obra = obrasLeerRelato($slug, OBRAS_RELATOS_VISIBLES);
}

$encontrada = $portada || $listado || $obra !== null;
$esLocal = getenv('OBRAS_PILOTO_LOCAL') === '1';
if (!$encontrada) {
    http_response_code(404);
}
if ($esLocal || !$encontrada) {
    header('X-Robots-Tag: noindex, nofollow');
}
if ($esLocal) {
    header('Cache-Control: no-store');
}

$canonical = $encontrada ? 'https://josicovila.es' . rtrim($ruta, '/') . '/' : null;

$nombreCategoria = match ($categoria) {
    'libros' => 'Libros',
    'musica' => 'Música',
    default => 'Relatos',
};
$rutaCategoria = '/obras/' . $categoria . '/';
$titulo = $obra['nombre'] ?? ($portada ? 'Obras' : ($listado ? $nombreCategoria : 'Página no encontrada'));
$esc = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$portadaDe = static fn(array $entrada): ?string => match ($categoria) {
    'libros' => obrasPortadaLibro($entrada['imagen']),
    'musica' => obrasPortadaAlbum($entrada['imagen']),
    default => obrasMedioRelato('portadas', $entrada['imagen']),
};
$cubierta = $obra ? $portadaDe($obra) : null;
$relato = $esLibro ? null : $obra;
$audio = $relato ? obrasMedioRelato('audios', $relato['audio']) : null;
$pdf = $relato ? obrasMedioRelato('pdf', $relato['pdf']) : null;
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ($esLocal || !$encontrada): ?>
    <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>
    <title><?= $esc($titulo) ?> · Josico Vila</title>
    <?php if ($canonical !== null): ?>
    <link rel="canonical" href="<?= $esc($canonical) ?>">
    <?php endif; ?>
    <?php if ($obra): ?>
    <meta name="description" content="<?= $esc($obra['descripcion']) ?>">
    <?php elseif ($portada): ?>
    <meta name="description" content="Explora los álbumes, relatos y libros de Josico Vila.">
    <?php elseif ($listado && $esMusica): ?>
    <meta name="description" content="Álbumes de Josico Vila y acceso al catálogo musical en JosicoVila.com.">
    <?php endif; ?>
    <link rel="stylesheet" href="/css/blog-styles.css">
    <link rel="stylesheet" href="/css/obras.css">
</head>
<body>
<main class="obras">
    <?php if ($obra): ?>
    <nav class="obras-nav" aria-label="Biblioteca"><a href="<?= $esc($rutaCategoria) ?>">← Volver a <?= $esc($nombreCategoria) ?></a></nav>
    <article>
        <header class="obras-ficha">
            <?php if ($cubierta): ?>
            <img class="obras-cubierta" src="<?= $esc($cubierta) ?>" alt="">
            <?php endif; ?>
            <div>
                <h1><?= $esc($titulo) ?></h1>
                <p><?= $esc($obra['descripcion']) ?></p>
            </div>
        </header>
        <?php if ($audio || $pdf): ?>
        <section class="obras-formatos" aria-labelledby="formatos">
            <h2 id="formatos">Otros formatos</h2>
            <?php if ($audio): ?>
            <audio controls preload="none" aria-label="Narración de <?= $esc($titulo) ?>" src="<?= $esc($audio) ?>">
                <a href="<?= $esc($audio) ?>">Escuchar la narración (MP3)</a>
            </audio>
            <?php endif; ?>
            <?php if ($pdf): ?>
            <a href="<?= $esc($pdf) ?>">Abrir el relato en PDF</a>
            <?php endif; ?>
        </section>
        <?php endif; ?>
        <?php if ($relato): ?>
        <div class="post-body obras-texto"><?= obrasTextoEditorial($relato['texto']) ?></div>
        <?php else: ?>
        <p class="obras-formatos"><a href="<?= $esc($obra['amazon']) ?>">Ver en Amazon España</a></p>
        <?php endif; ?>
    </article>
    <?php elseif ($portada): ?>
    <nav class="obras-nav" aria-label="Biblioteca"><a href="/">← Volver al blog</a></nav>
    <h1>Obras</h1>
    <p class="obras-presentacion">Música instrumental, relatos y libros de Josico Vila.</p>
    <nav aria-label="Categorías de Obras">
        <ul class="obras-catalogo obras-lista obras-accesos">
            <li><a href="/obras/musica/"><strong>Música</strong><span>Explora los álbumes y escúchalos en JosicoVila.com.</span></a></li>
            <li><a href="/obras/relatos/"><strong>Relatos</strong><span>Lee los textos completos o escucha su narración.</span></a></li>
            <li><a href="/obras/libros/"><strong>Libros</strong><span>Descubre las portadas, sinopsis y fichas de Amazon.</span></a></li>
        </ul>
    </nav>
    <?php elseif ($listado): ?>
    <nav class="obras-nav" aria-label="Biblioteca"><a href="/obras/">← Volver a Obras</a></nav>
    <h1><?= $esc($nombreCategoria) ?></h1>
    <?php if ($esMusica): ?>
    <p class="obras-formatos"><a href="https://josicovila.com/">Escuchar en JosicoVila.com</a></p>
    <?php endif; ?>
    <ul class="obras-catalogo obras-lista<?= $esMusica ? ' obras-albumes' : '' ?>">
        <?php foreach ($catalogo as $slug => $entrada): ?>
        <?php $portadaEntrada = $portadaDe($entrada); ?>
        <li class="obras-tarjeta">
            <?php if ($portadaEntrada): ?>
            <img src="<?= $esc($portadaEntrada) ?>" loading="lazy" decoding="async" alt="">
            <?php endif; ?>
            <div>
                <?php if ($esMusica): ?>
                <h2><?= $esc($entrada['nombre']) ?></h2>
                <?php else: ?>
                <h2><a href="<?= $esc($rutaCategoria . $slug . '/') ?>"><?= $esc($entrada['nombre']) ?></a></h2>
                <p><?= $esc($entrada['descripcion']) ?></p>
                <?php endif; ?>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <h1>Página no encontrada</h1>
    <?php if ($categoria !== ''): ?>
    <p><a href="<?= $esc($rutaCategoria) ?>">Volver a <?= $esc($nombreCategoria) ?></a></p>
    <?php else: ?>
    <p><a href="/obras/">Volver a Obras</a></p>
    <?php endif; ?>
    <?php endif; ?>
</main>
</body>
</html>
