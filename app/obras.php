<?php

declare(strict_types=1);

require __DIR__ . '/includes/obras/comun.php';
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

$categorias = ['musica' => 'Música', 'relatos' => 'Relatos', 'libros' => 'Libros'];
$nombreCategoria = $categorias[$categoria] ?? 'Relatos';
$rutaCategoria = '/obras/' . $categoria . '/';
[$nombreObra, $anio] = $obra ? obrasTituloYAnio($obra['nombre']) : [null, null];
$titulo = $nombreObra ?? ($portada ? 'Obras' : ($listado ? $nombreCategoria : 'Página no encontrada'));
$descripcion = match (true) {
    $obra !== null => $obra['descripcion'],
    $portada => 'Explora los álbumes, relatos y libros de Josico Vila.',
    $listado && $esMusica => 'Álbumes de Josico Vila y acceso al catálogo musical en JosicoVila.com.',
    $listado && $esLibro => 'Los libros de Josico Vila: portadas, sinopsis y dónde conseguirlos.',
    $listado => 'Relatos cortos de Josico Vila para leer en línea, escuchar narrados o guardar en PDF.',
    default => null,
};

$esc = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$portadaDe = static fn(array $entrada, string $tipo): ?string => match ($tipo) {
    'libros' => obrasPortadaLibro($entrada['imagen']),
    'musica' => obrasPortadaAlbum($entrada['imagen']),
    default => obrasMedioRelato('portadas', $entrada['imagen']),
};
$miniaturaDe = static function (array $entrada, string $tipo) use ($portadaDe): ?string {
    $original = $portadaDe($entrada, $tipo);
    return $original ? (obrasMiniatura($original) ?? $original) : null;
};

/* El navegador descarga la miniatura; el original queda como src de respaldo. */
$imagen = static function (array $entrada, string $tipo, string $tamano, bool $diferida = true, string $transicion = '') use ($esc, $portadaDe): string {
    $original = $portadaDe($entrada, $tipo);
    if ($original === null) {
        return '';
    }
    $miniatura = obrasMiniatura($original);
    $alto = $tipo === 'musica' ? 480 : 766;
    return '<img src="' . $esc($original) . '"'
        . ($miniatura ? ' srcset="' . $esc($miniatura) . ' 480w" sizes="' . $tamano . '"' : '')
        . ' width="480" height="' . $alto . '"' . ($diferida ? ' loading="lazy"' : '') . ($transicion !== '' ? ' style="view-transition-name:obra-' . $transicion . '"' : '') . ' decoding="async" alt="">';
};
/* Volumen 3D de relatos y libros. El slug enlaza la portada entre listado y ficha;
   va en la imagen porque en el contenedor anularía su transform-style: preserve-3d. */
$tomo = static fn(array $entrada, string $tipo, string $tamano, string $slug = '', bool $diferida = true): string =>
    '<span class="tomo tomo-' . $tipo . '">' . $imagen($entrada, $tipo, $tamano, $diferida, $slug) . '</span>';
/* Funda de álbum con su vinilo. */
$vinilo = static function (array $entrada, string $tamano, bool $diferida = true) use ($esc, $imagen, $miniaturaDe): string {
    $galleta = $miniaturaDe($entrada, 'musica');
    return '<span class="funda"><span class="vinilo"' . ($galleta ? ' style="--galleta:url(\'' . $esc($galleta) . '\')"' : '')
        . '></span>' . $imagen($entrada, 'musica', $tamano, $diferida) . '</span>';
};

$musica = $esMusica && $listado ? $catalogo : ($portada || $obra ? obrasCatalogoMusica() : []);
$relatos = $categoria === 'relatos' && $listado ? $catalogo : ($portada || $obra ? obrasCatalogoRelatos(OBRAS_RELATOS_VISIBLES) : []);
$libros = $esLibro ? $catalogo : ($portada ? obrasCatalogoLibros() : []);
$albumPorId = array_column($musica, null, 'nombrejs');

$relato = $esLibro ? null : $obra;
$audio = $relato ? obrasMedioRelato('audios', $relato['audio']) : null;
$pdf = $relato ? obrasMedioRelato('pdf', $relato['pdf']) : null;
$fondoFicha = $obra ? $miniaturaDe($obra, $categoria) : null;

/* Álbum que comparte mundo con la obra abierta. */
$albumAfin = null;
foreach ($obra ? OBRAS_CONEXIONES : [] as $idAlbum => $conexion) {
    if ($conexion['categoria'] === $categoria && $conexion['slug'] === $slug) {
        $albumAfin = $albumPorId[$idAlbum] ?? null;
    }
}

/* Las obras siguientes del mismo catálogo, en orden circular. */
$siguientes = [];
if ($obra) {
    $hermanas = $esLibro ? $libros : $relatos;
    $posicion = (int) array_search($slug, array_keys($hermanas), true);
    $siguientes = array_slice(array_slice($hermanas, $posicion + 1, null, true) + $hermanas, 0, $esLibro ? 3 : 4, true);
    unset($siguientes[$slug]);
}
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
    <?php if ($descripcion !== null): ?>
    <meta name="description" content="<?= $esc($descripcion) ?>">
    <?php endif; ?>
    <link rel="icon" type="image/png" href="/media/img/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Uncial+Antiqua&family=Almendra:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/blog-styles.css">
    <link rel="stylesheet" href="/css/obras.css?v=<?= filemtime(__DIR__ . '/css/obras.css') ?>">
  <link rel="stylesheet" href="/css/consentimiento.css">
  <script defer src="/js/consentimiento.js"></script>
</head>
<body class="pagina-obras">

<?php if ($relato): ?>
<div id="progress-bar" aria-hidden="true"></div>
<?php endif; ?>

<nav class="site-nav" aria-label="Navegación principal">
    <a class="nav-logo" href="/" aria-label="Inicio JosicoVila.es">
        <img src="/media/img/firma-transparente-blanco.png" alt="Josico Vila" width="120" height="36">
    </a>
    <button class="nav-hamburger" aria-label="Abrir menú" aria-expanded="false" aria-controls="nav-links-menu">
        <span></span><span></span><span></span>
    </button>
    <ul class="nav-links" id="nav-links-menu" role="list">
        <li><a href="/">Blog</a></li>
        <li><a href="/obras/" aria-current="<?= $portada ? 'page' : 'true' ?>">Obras</a></li>
        <li><a href="/mundo3D/">Mundo 3D</a></li>
        <li><a href="/blog/guia-nuevos-jugadores/">Guía</a></li>
        <li><a href="/laboratorio-de-apps/">Laboratorio</a></li>
        <li><a href="/gesture/">Gesture</a></li>
    </ul>
    <a class="nav-cta" href="/mundo3D/" aria-label="Jugar al Mundo 3D de Josico Vila">▶ Jugar ahora</a>
</nav>

<main class="obras">
<?php if ($portada): ?>

    <?php
    /* Muro del hero: todas las portadas repartidas en columnas, mezclando formatos. */
    $piezas = [];
    foreach ([['musica', $musica], ['relatos', $relatos], ['libros', $libros]] as [$tipo, $entradas]) {
        foreach (array_values($entradas) as $i => $entrada) {
            $piezas[] = [($i + .5) / count($entradas), $tipo, $entrada];
        }
    }
    usort($piezas, static fn(array $a, array $b): int => $a[0] <=> $b[0]);
    $columnas = [];
    foreach ($piezas as $i => [, $tipo, $entrada]) {
        $columnas[$i % 5][] = $imagen($entrada, $tipo, '200px', false);
    }
    ?>
    <header class="obras-hero">
        <div class="obras-muro" aria-hidden="true">
            <?php foreach ($columnas as $columna): ?>
            <div><?= implode('', $columna) ?></div>
            <?php endforeach; ?>
        </div>
        <div class="blog-hero-content">
            <span class="hero-tag">Biblioteca</span>
            <h1 class="obras-titular">Obras</h1>
            <p class="blog-hero-excerpt">La música que compongo, los relatos que escribo y los libros que he publicado, en una misma estantería.</p>
            <ul class="obras-cifras">
                <li><strong><?= count($musica) ?></strong> álbumes</li>
                <li><strong><?= count($relatos) ?></strong> relatos</li>
                <li><strong><?= count($libros) ?></strong> libros</li>
            </ul>
        </div>
    </header>

    <nav class="obras-triptico" aria-label="Categorías de Obras">
        <a class="hoja hoja-musica" href="/obras/musica/">
            <span class="escena">
                <?= $vinilo($musica[1], '220px') ?>
                <?= $vinilo($musica[0], '220px') ?>
            </span>
            <span class="hoja-texto">
                <strong>Música</strong>
                <span>Explora los álbumes y escúchalos en JosicoVila.com.</span>
                <em>Ver los álbumes <i aria-hidden="true">→</i></em>
            </span>
        </a>
        <a class="hoja hoja-relatos" href="/obras/relatos/">
            <span class="escena">
                <?php foreach (['corre-neko', 'bruja', 'el-explorador', 'phibo-y-nachi', 'el-circo'] as $clave): ?>
                <?= $imagen($relatos[$clave], 'relatos', '150px') ?>
                <?php endforeach; ?>
            </span>
            <span class="hoja-texto">
                <strong>Relatos</strong>
                <span>Lee los textos completos o escucha su narración.</span>
                <em>Leer los relatos <i aria-hidden="true">→</i></em>
            </span>
        </a>
        <a class="hoja hoja-libros" href="/obras/libros/">
            <span class="escena">
                <?php foreach ($libros as $libro): ?>
                <?= $tomo($libro, 'libros', '150px') ?>
                <?php endforeach; ?>
            </span>
            <span class="hoja-texto">
                <strong>Libros</strong>
                <span>Descubre las portadas, sinopsis y fichas de Amazon.</span>
                <em>Abrir los libros <i aria-hidden="true">→</i></em>
            </span>
        </a>
    </nav>

    <section class="obras-cruces" aria-labelledby="cruces">
        <h2 id="cruces">Obras que se cruzan</h2>
        <p class="obras-entradilla">Algunos discos nacieron dentro de una historia. Puedes entrar por la puerta que prefieras.</p>
        <?php foreach (OBRAS_CONEXIONES as $idAlbum => $conexion): ?>
        <?php
        $album = $albumPorId[$idAlbum];
        $historia = ($conexion['categoria'] === 'libros' ? $libros : $relatos)[$conexion['slug']];
        ?>
        <article class="cruce">
            <div class="cruce-escena" aria-hidden="true">
                <?= $tomo($historia, $conexion['categoria'], '220px') ?>
                <?= $vinilo($album, '260px') ?>
            </div>
            <div class="cruce-texto">
                <h3><?= $esc($conexion['titular']) ?></h3>
                <p><?= $esc($conexion['texto']) ?></p>
                <p class="obras-acciones">
                    <a class="obras-boton" href="/obras/<?= $conexion['categoria'] ?>/<?= $conexion['slug'] ?>/"><?= $esc(obrasTituloYAnio($historia['nombre'])[0]) ?></a>
                    <a class="obras-boton secundario" href="/obras/musica/#<?= $esc($idAlbum) ?>"><?= $esc($album['nombre']) ?></a>
                </p>
            </div>
        </article>
        <?php endforeach; ?>
    </section>

<?php elseif ($listado): ?>

    <header class="obras-cabecera">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="/">Inicio</a><span class="sep">›</span>
            <a href="/obras/">Obras</a><span class="sep">›</span>
            <span class="current" aria-current="page"><?= $esc($nombreCategoria) ?></span>
        </nav>
        <h1><?= $esc($nombreCategoria) ?></h1>
        <?php if ($esMusica): ?>
        <p class="obras-entradilla"><?= count($catalogo) ?> álbumes instrumentales. Pulsa un título para escuchar el álbum o abre la lista para elegir un tema.</p>
        <p class="obras-acciones"><a class="obras-boton" href="https://josicovila.com/">Escuchar en JosicoVila.com</a></p>
        <?php elseif ($esLibro): ?>
        <p class="obras-entradilla"><?= count($catalogo) ?> libros publicados, disponibles en Amazon.</p>
        <?php else: ?>
        <p class="obras-entradilla"><?= count($catalogo) ?> historias cortas para leer aquí mismo, escuchar narradas o guardar en PDF.</p>
        <?php endif; ?>
    </header>

    <nav class="filter-bar" aria-label="Categorías de Obras">
        <div class="filter-inner">
            <?php foreach ($categorias as $clave => $nombre): ?>
            <a class="filter-btn<?= $clave === $categoria ? ' active' : '' ?>" href="/obras/<?= $clave ?>/"<?= $clave === $categoria ? ' aria-current="page"' : '' ?>><?= $nombre ?></a>
            <?php endforeach; ?>
        </div>
    </nav>

    <?php if ($esMusica): ?>
    <ul class="obras-albumes">
        <?php foreach ($catalogo as $indice => $album): ?>
        <li class="album" id="<?= $esc($album['nombrejs']) ?>">
            <?= $vinilo($album, $indice === 0 ? '(max-width: 760px) 80vw, 420px' : '260px', $indice > 0) ?>
            <div class="album-texto">
                <p class="album-numero">Disco <?= count($catalogo) - $indice ?><?= $indice === 0 ? ' · El más reciente' : '' ?></p>
                <h2><a class="obras-reproducir-album" data-reproducir-album href="<?= $esc(obrasUrlPista($album['canciones'][0]['ruta'], $esLocal)) ?>" aria-label="Reproducir álbum <?= $esc($album['nombre']) ?>"><?= $esc($album['nombre']) ?></a></h2>
                <p><?= $esc(html_entity_decode(strip_tags($album['texto']), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?></p>
                <details<?= $indice === 0 ? ' open' : '' ?>>
                    <summary><?= count($album['canciones']) ?> temas</summary>
                    <ol>
                        <?php foreach ($album['canciones'] as $cancion): ?>
                        <li><a data-pista href="<?= $esc(obrasUrlPista($cancion['ruta'], $esLocal)) ?>"><?= $esc($cancion['nombre']) ?></a></li>
                        <?php endforeach; ?>
                    </ol>
                </details>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>
    <script defer src="/js/obras-musica.js?v=<?= filemtime(__DIR__ . '/js/obras-musica.js') ?>"></script>

    <?php elseif ($esLibro): ?>
    <ul class="obras-libros">
        <?php foreach ($catalogo as $clave => $entrada): ?>
        <?php [$nombre, $anioEntrada] = obrasTituloYAnio($entrada['nombre']); ?>
        <li class="libro">
            <?= $tomo($entrada, 'libros', '260px', $clave, false) ?>
            <div>
                <?php if ($anioEntrada): ?>
                <p class="album-numero"><?= $anioEntrada ?></p>
                <?php endif; ?>
                <h2><a href="<?= $esc($rutaCategoria . $clave . '/') ?>"><?= $esc($nombre) ?></a></h2>
                <p><?= $esc($entrada['descripcion']) ?></p>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>

    <?php else: ?>
    <div class="obras-ratos" role="group" aria-label="Filtrar por tiempo de lectura" hidden>
        <span>¿Cuánto rato tienes?</span>
        <button type="button" data-rato="todos" aria-pressed="true">El que haga falta</button>
        <button type="button" data-rato="corto" aria-pressed="false">Hasta 4 min</button>
        <button type="button" data-rato="medio" aria-pressed="false">De 5 a 10 min</button>
        <button type="button" data-rato="largo" aria-pressed="false">Más de 10 min</button>
    </div>
    <ul class="obras-relatos">
        <?php foreach ($catalogo as $clave => $entrada): ?>
        <?php $minutos = obrasMinutosLectura($entrada['texto']); ?>
        <li class="relato" data-rato="<?= $minutos < 5 ? 'corto' : ($minutos <= 10 ? 'medio' : 'largo') ?>">
            <?= $tomo($entrada, 'relatos', '260px', $clave) ?>
            <h2><a href="<?= $esc($rutaCategoria . $clave . '/') ?>"><?= $esc($entrada['nombre']) ?></a></h2>
            <p><?= $esc($entrada['descripcion']) ?></p>
            <p class="relato-datos"><?= $minutos ?> min de lectura<?= obrasMedioRelato('audios', $entrada['audio']) ? ' · Narrado' : '' ?></p>
        </li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>

<?php elseif ($obra): ?>

    <article>
        <header class="obras-ficha"<?= $fondoFicha ? ' style="--fondo:url(\'' . $esc($fondoFicha) . '\')"' : '' ?>>
            <div class="obras-ficha-interior">
                <?= $tomo($obra, $categoria, '(max-width: 760px) 190px, 300px', $slug, false) ?>
                <div>
                    <nav class="breadcrumb" aria-label="Ruta de navegación">
                        <a href="/">Inicio</a><span class="sep">›</span>
                        <a href="/obras/">Obras</a><span class="sep">›</span>
                        <a href="<?= $esc($rutaCategoria) ?>"><?= $esc($nombreCategoria) ?></a>
                    </nav>
                    <h1><?= $esc($titulo) ?></h1>
                    <p><?= $esc($obra['descripcion']) ?></p>
                    <div class="post-meta">
                        <span>por <strong>Josico Vila</strong></span>
                        <span class="dot">·</span>
                        <?php if ($relato): ?>
                        <span><?= obrasMinutosLectura($relato['texto']) ?> min de lectura</span>
                        <?php else: ?>
                        <span><?= $anio ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($esLibro): ?>
                    <p class="obras-acciones"><a class="obras-boton" href="<?= $esc($obra['amazon']) ?>">Ver en Amazon España</a></p>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <?php if ($audio || $pdf): ?>
        <section class="obras-formatos" aria-label="Otros formatos">
            <div>
                <?php if ($audio): ?>
                <span class="obras-formatos-rotulo">Escúchalo mientras lees</span>
                <audio controls preload="none" aria-label="Narración de <?= $esc($titulo) ?>" src="<?= $esc($audio) ?>">
                    <a href="<?= $esc($audio) ?>">Escuchar la narración (MP3)</a>
                </audio>
                <?php endif; ?>
                <?php if ($pdf): ?>
                <a class="obras-boton secundario" href="<?= $esc($pdf) ?>" aria-label="Abrir el relato en PDF">PDF</a>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if ($relato): ?>
        <?php $texto = obrasTextoEditorial($relato['texto']); ?>
        <div class="obras-lectura<?= obrasAdmiteCapitular($texto) ? ' con-capitular' : '' ?>">
            <div class="post-body obras-texto"><?= $texto ?></div>
        </div>
        <?php endif; ?>
    </article>

    <?php if ($albumAfin): ?>
    <aside class="obras-afin" aria-labelledby="afin">
        <?= $vinilo($albumAfin, '220px') ?>
        <div>
            <h2 id="afin"><?= $esLibro ? 'Este mundo también suena' : 'Este relato tiene banda sonora' ?></h2>
            <p><?= $esc(html_entity_decode(strip_tags($albumAfin['texto']), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?></p>
            <p class="obras-acciones"><a class="obras-boton secundario" href="/obras/musica/#<?= $esc($albumAfin['nombrejs']) ?>">Ver el álbum <?= $esc($albumAfin['nombre']) ?></a></p>
        </div>
    </aside>
    <?php endif; ?>

    <section class="obras-siguientes" aria-labelledby="siguientes">
        <h2 id="siguientes"><?= $esLibro ? 'Otros libros' : 'Sigue leyendo' ?></h2>
        <ul>
            <?php foreach ($siguientes as $clave => $entrada): ?>
            <li>
                <?= $tomo($entrada, $categoria, '220px', (string) $clave) ?>
                <h3><a href="<?= $esc($rutaCategoria . $clave . '/') ?>"><?= $esc(obrasTituloYAnio($entrada['nombre'])[0]) ?></a></h3>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>

<?php else: ?>

    <header class="obras-cabecera obras-perdida">
        <span class="hero-tag">Error 404</span>
        <h1>Página no encontrada</h1>
        <p class="obras-entradilla">Esta obra no está en la estantería. Puede que el enlace esté mal escrito.</p>
        <p class="obras-acciones">
            <?php if ($categoria !== ''): ?>
            <a class="obras-boton" href="<?= $esc($rutaCategoria) ?>">Volver a <?= $esc($nombreCategoria) ?></a>
            <?php else: ?>
            <a class="obras-boton" href="/obras/">Volver a Obras</a>
            <?php endif; ?>
        </p>
    </header>

<?php endif; ?>
</main>

<footer class="site-footer">
    <div class="footer-logo">
        <img src="/media/img/firma-transparente-blanco.png" alt="Josico Vila" width="100" height="30">
    </div>
    <p>© <?= date('Y') ?> <a href="/">JosicoVila.es</a> · Blog personal sobre el <a href="/mundo3D/">Pueblo de los Dragones</a></p>
    <?php if ($listado && $esMusica): ?>
    <section class="obras-reproductor" aria-label="Reproductor de música" hidden>
        <div class="obras-plato" aria-hidden="true">
            <div class="obras-plato-disco"><span class="vinilo"></span></div>
            <svg class="obras-plato-brazo" viewBox="0 0 24 106" fill="none">
                <circle cx="12" cy="12" r="11" fill="#2a2e38"/>
                <circle cx="12" cy="12" r="5.5" fill="#d9dbe0"/>
                <path d="M12 12v76" stroke="#d9dbe0" stroke-width="3" stroke-linecap="round"/>
                <path d="M8 84h8l-1.5 17h-5z" fill="#e8a33d"/>
            </svg>
        </div>
        <div class="obras-reproductor-info" role="status">
            <p data-titulo></p>
            <p data-album-activo></p>
            <p data-error></p>
        </div>
        <div class="obras-reproductor-controles">
            <button type="button" data-salto="album-anterior" aria-label="Álbum anterior" title="Álbum anterior"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14L3 12zM21 5v14l-9-7z"/></svg></button>
            <button type="button" data-salto="pista-anterior" aria-label="Tema anterior" title="Tema anterior"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5h2.5v14H5zM19 5v14L8.5 12z"/></svg></button>
            <button type="button" data-reproducir aria-label="Reproducir" title="Reproducir"><svg data-icono="play" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4v16l13-8z"/></svg><svg data-icono="pausa" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4h4.5v16H6zM13.5 4H18v16h-4.5z"/></svg></button>
            <button type="button" data-salto="pista-siguiente" aria-label="Tema siguiente" title="Tema siguiente"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16.5 5H19v14h-2.5zM5 5v14l10.5-7z"/></svg></button>
            <button type="button" data-salto="album-siguiente" aria-label="Álbum siguiente" title="Álbum siguiente"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5v14l9-7zM12 5v14l9-7z"/></svg></button>
        </div>
        <div class="obras-reproductor-tiempo">
            <span data-transcurrido aria-hidden="true">0:00</span>
            <input type="range" min="0" max="0" value="0" step="1" aria-label="Posición de reproducción" disabled>
            <span data-duracion aria-hidden="true">–:––</span>
        </div>
        <audio preload="metadata"></audio>
    </section>
    <?php endif; ?>
</footer>

<script>
/* Menú móvil, igual que en el blog */
(function () {
    const btn = document.querySelector('.nav-hamburger');
    const links = document.querySelector('.nav-links');
    const alternar = (abrir) => {
        btn.setAttribute('aria-expanded', String(abrir));
        btn.setAttribute('aria-label', abrir ? 'Cerrar menú' : 'Abrir menú');
        links.classList.toggle('is-open', abrir);
    };
    btn.addEventListener('click', () => alternar(btn.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('click', (e) => {
        if (!e.target.closest('nav.site-nav')) alternar(false);
    });
})();

/* Filtro de relatos por tiempo de lectura */
(function () {
    const grupo = document.querySelector('.obras-ratos');
    if (!grupo) return;
    const botones = grupo.querySelectorAll('button');
    const relatos = document.querySelectorAll('.relato');
    const sinMovimiento = matchMedia('(prefers-reduced-motion: reduce)').matches;
    grupo.hidden = false;
    grupo.addEventListener('click', (e) => {
        const boton = e.target.closest('button');
        if (!boton) return;
        const aplicar = () => {
            botones.forEach((b) => b.setAttribute('aria-pressed', String(b === boton)));
            relatos.forEach((r) => {
                r.hidden = boton.dataset.rato !== 'todos' && r.dataset.rato !== boton.dataset.rato;
            });
        };
        if (document.startViewTransition && !sinMovimiento) document.startViewTransition(aplicar);
        else aplicar();
    });
})();

/* Al llegar desde una obra relacionada, el álbum se muestra ya abierto */
(function () {
    const abrir = () => {
        const album = location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)));
        const temas = album && album.querySelector('details');
        if (temas) temas.open = true;
    };
    abrir();
    addEventListener('hashchange', abrir);
})();

/* Progreso de lectura, medido sobre el texto del relato */
(function () {
    const barra = document.getElementById('progress-bar');
    const texto = document.querySelector('.obras-lectura');
    if (!barra || !texto) return;
    const medir = () => {
        const caja = texto.getBoundingClientRect();
        const leido = -caja.top / Math.max(caja.height - innerHeight, 1);
        barra.style.width = Math.max(0, Math.min(leido, 1)) * 100 + '%';
    };
    addEventListener('scroll', medir, { passive: true });
    medir();
})();
</script>
</body>
</html>
