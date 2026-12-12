<?php

declare(strict_types=1);

$raiz = '/var/www/html';
require $raiz . '/includes/obras/comun.php';
require $raiz . '/includes/obras/relatos.php';
require $raiz . '/includes/obras/libros.php';
require $raiz . '/includes/obras/musica.php';
require $raiz . '/api/RELATOS/includes/relatos.estructura-datos.php';
require $raiz . '/api/LIBROS/includes/libros.estructura-datos.php';

function comprobar(bool $condicion, string $mensaje): void
{
    if (!$condicion) {
        throw new RuntimeException($mensaje);
    }
}

function consultar(string $ruta, array $cabeceras = [], string $metodo = 'GET'): array
{
    $contexto = stream_context_create(['http' => [
        'method' => $metodo,
        'header' => $cabeceras,
        'ignore_errors' => true,
        'timeout' => 10,
    ]]);
    $html = file_get_contents('http://127.0.0.1' . $ruta, false, $contexto);
    return [$html, implode("\n", $http_response_header)];
}

$visibles = ['phibo-y-nachi' => 'phibo'];
$seleccion = obrasLeerRelato('phibo-y-nachi', $visibles);
$original = array_column($relatos, null, 'nombrejs')['phibo'];
comprobar($seleccion === $original, 'El adaptador debe devolver el registro de la fuente exacta.');
comprobar(obrasLeerRelato('../phibo', $visibles) === null, 'Se aceptó un slug inválido.');
comprobar(obrasLeerRelato('practicamente-inutiles', $visibles) === null, 'Se aceptó un relato fuera de la lista.');
comprobar(obrasLeerRelato('ausente', ['ausente' => 'sin-id']) === null, 'Se aceptó un ID inexistente.');
comprobar(count(array_unique(OBRAS_RELATOS_VISIBLES)) === 13, 'Se esperaban trece identificadores únicos.');
comprobar(count(obrasCatalogoRelatos(OBRAS_RELATOS_VISIBLES)) === 13, 'Falta algún relato en el catálogo.');
comprobar(obrasMedioRelato('audios', '../relato.mp3') === null, 'Se aceptó una ruta de medio inválida.');
comprobar(
    obrasTextoEditorial('<p onclick="alert(1)">Hola <strong style="color:red">mundo</strong><script>alert(1)</script></p>')
        === '<p>Hola <strong>mundo</strong></p>',
    'El saneado debe conservar énfasis y retirar scripts y atributos.'
);

$normalizar = static function (string $html): string {
    $separado = preg_replace('~<br\s*/?>|</p>~i', ' ', $html);
    return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($separado), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
};

foreach (OBRAS_RELATOS_VISIBLES as $slug => $id) {
    $registro = array_column($relatos, null, 'nombrejs')[$id];
    [$ficha, $cabeceras] = consultar('/obras/relatos/' . $slug . '/');
    comprobar(str_contains($cabeceras, '200 OK'), 'La ficha no responde HTTP 200.');
    comprobar(preg_match('~<div class="post-body obras-texto">(.*?)</div>~s', $ficha, $texto) === 1, 'No aparece el texto.');
    comprobar($normalizar($texto[1]) === $normalizar($registro['texto']), 'El texto visible difiere del original: ' . $slug);
    comprobar(substr_count($texto[1], '<p>') > 1, 'Los saltos originales deben producir párrafos de lectura.');
    comprobar(!str_contains($ficha, '<video'), 'No debe aparecer vídeo.');

    foreach (['portadas' => 'imagen', 'audios' => 'audio', 'pdf' => 'pdf'] as $carpeta => $campo) {
        $medio = obrasMedioRelato($carpeta, $registro[$campo]);
        $rutaDeclarada = '/RELATOS/relatos/' . $carpeta . '/' . rawurlencode($registro[$campo]);
        if ($medio === null) {
            comprobar($carpeta !== 'portadas', 'Falta la portada versionada.');
            comprobar(!str_contains($ficha, $rutaDeclarada), 'Se enlazó un medio ausente.');
            continue;
        }
        comprobar(str_contains($ficha, $medio), 'Falta el medio disponible en la ficha.');
        [, $respuesta] = $carpeta === 'audios'
            ? consultar($medio, ['Range: bytes=0-63'])
            : consultar($medio, [], 'HEAD');
        comprobar(str_contains($respuesta, $carpeta === 'audios' ? '206 Partial Content' : '200 OK'), 'No responde el medio: ' . $medio);
    }
}

[$portada, $cabeceras] = consultar('/obras/');
comprobar(str_contains($cabeceras, '200 OK') && str_contains($portada, 'href="/obras/relatos/"'), 'La portada debe enlazar a Relatos.');
foreach (['/blog/', '/laboratorio-de-apps/', '/obras/', '/obras/relatos/', '/obras/relatos/bruja/'] as $rutaMenu) {
    [$paginaMenu, $respuestaMenu] = consultar($rutaMenu);
    comprobar(str_contains($respuestaMenu, '200 OK'), 'No responde la página con el menú: ' . $rutaMenu);
    comprobar(preg_match('~<nav class="site-nav".*?</nav>~s', $paginaMenu, $menu) === 1, 'No aparece el menú principal.');
    comprobar(str_contains($menu[0], 'href="/obras/"'), 'Falta Obras en el menú principal.');
    comprobar(str_contains($menu[0], 'id="nav-links-menu"') && str_contains($menu[0], 'aria-controls="nav-links-menu"'), 'El botón debe controlar la lista.');
}
[$listado, $cabeceras] = consultar('/obras/relatos/');
comprobar(str_contains($cabeceras, '200 OK'), 'El listado debe responder HTTP 200.');
preg_match_all('~href="/obras/relatos/([a-z0-9-]+)/"~', $listado, $enlaces);
comprobar($enlaces[1] === array_keys(OBRAS_RELATOS_VISIBLES), 'El listado debe incluir las trece fichas sin duplicados.');

$destinosAmazon = [
    'un-manojo-de-llaves' => '1679413988',
    'preguntas-sabaticas' => '1679150294',
    'mis-demonios-mis-angeles' => '1679344242',
    'el-juego-de-hansik' => 'B08N3R7G8N',
];
comprobar(array_keys(obrasCatalogoLibros()) === array_keys($destinosAmazon), 'El catálogo debe tener los cuatro libros previstos.');
[$listaLibros, $cabeceras] = consultar('/obras/libros/');
comprobar(str_contains($cabeceras, '200 OK'), 'El listado de Libros debe responder HTTP 200.');
comprobar(str_contains($portada, 'href="/obras/libros/"'), 'La portada debe enlazar a Libros.');
preg_match_all('~href="/obras/libros/([a-z0-9-]+)/"~', $listaLibros, $enlaces);
comprobar($enlaces[1] === array_keys($destinosAmazon), 'El listado debe incluir los cuatro enlaces de ficha.');
foreach (array_combine(array_keys($destinosAmazon), $libros) as $slug => $libro) {
    [$ficha, $cabeceras] = consultar('/obras/libros/' . $slug . '/');
    comprobar(str_contains($cabeceras, '200 OK'), 'La ficha debe responder HTTP 200.');
    [$tituloLibro, $anioLibro] = obrasTituloYAnio($libro['nombre']);
    comprobar($anioLibro !== null && str_contains($ficha, '<span>' . $anioLibro . '</span>'), 'No aparece el año: ' . $slug);
    comprobar(str_contains($ficha, '<h1>' . htmlspecialchars($tituloLibro, ENT_QUOTES, 'UTF-8') . '</h1>'), 'No coincide el título: ' . $slug);
    comprobar(str_contains($ficha, '<p>' . htmlspecialchars($libro['descripcion'], ENT_QUOTES, 'UTF-8') . '</p>'), 'No coincide la sinopsis: ' . $slug);
    comprobar(str_contains($ficha, 'href="https://www.amazon.es/dp/' . $destinosAmazon[$slug] . '"'), 'El enlace de Amazon no coincide: ' . $slug);
    comprobar(str_contains($ficha, 'href="/obras/libros/"'), 'Falta el regreso al listado.');
    $cubierta = '/LIBROS/libros/' . $libro['imagen'];
    comprobar(str_contains($ficha, 'src="' . $cubierta . '"') && str_contains($listaLibros, 'src="' . $cubierta . '"'), 'Falta la portada: ' . $slug);
    [, $respuestaCubierta] = consultar($cubierta, [], 'HEAD');
    comprobar(str_contains($respuestaCubierta, '200 OK') && str_contains($respuestaCubierta, 'image/webp'), 'No se sirve la portada original.');
}

[$listaMusica, $cabeceras] = consultar('/obras/musica/');
comprobar(str_contains($cabeceras, '200 OK'), 'Música debe responder HTTP 200.');
comprobar(str_contains($portada, 'href="/obras/musica/"'), 'La portada debe enlazar a Música.');
comprobar(str_contains($listaMusica, 'href="https://josicovila.com/"'), 'Falta el enlace al catálogo musical.');
comprobar(preg_match_all('/<audio\b[^>]*>/', $listaMusica, $reproductores) === 1 &&
    !str_contains($reproductores[0][0], 'autoplay') && str_contains($reproductores[0][0], 'preload="metadata"'),
    'Debe haber un solo reproductor con precarga de metadatos y sin inicio automático.');
comprobar(!preg_match('/<(video|iframe)\b/i', $listaMusica), 'El listado no debe incrustar vídeo.');
preg_match_all('~<h2><a[^>]+data-reproducir-album[^>]*>(.*?)</a></h2>~', $listaMusica, $nombres);
$albumes = obrasCatalogoMusica();
comprobar(count($albumes) === 15 && array_map('html_entity_decode', $nombres[1]) === array_column($albumes, 'nombre'), 'El listado debe coincidir con los quince álbumes originales.');
preg_match_all('~<a data-pista href="([^"]+)">~', $listaMusica, $pistas);
$esperadas = [];
foreach ($albumes as $album) {
    foreach ($album['canciones'] as $cancion) {
        $esperadas[] = obrasUrlPista($cancion['ruta'], getenv('OBRAS_PILOTO_LOCAL') === '1');
    }
}
comprobar(count($esperadas) === 115 && $pistas[1] === $esperadas, 'Las 115 pistas deben enlazar a los MP3 originales en orden.');
comprobar(obrasUrlPista('DragonRage/6Wind_in_my wings.mp3', false) === '/CRISTAL/musica/DragonRage/6Wind_in_my%20wings.mp3',
    'La URL del MP3 debe codificar espacios y conservar las carpetas.');
foreach ($albumes as $album) {
    $cubierta = obrasPortadaAlbum($album['imagen']);
    if ($cubierta === null) {
        comprobar(!str_contains($listaMusica, $album['imagen']), 'No se debe enlazar una portada ausente.');
        continue;
    }
    comprobar(str_contains($listaMusica, 'src="' . $cubierta . '"'), 'Falta una portada disponible.');
    [, $respuestaCubierta] = consultar($cubierta, [], 'HEAD');
    comprobar(str_contains($respuestaCubierta, '200 OK') && str_contains($respuestaCubierta, 'Content-Type: image/'), 'La portada existente no se sirve como imagen.');
}

foreach (['/obras/relatos/no-existe/', '/obras/musica/dragon-rage/', '/obras/libros/no-existe/', '/obras/libros/phibo-y-nachi/',
    '/obras.php?slug=phibo-y-nachi', '/obras/relatos/no-existe/?slug=phibo-y-nachi'] as $ruta) {
    [$respuesta, $cabeceras] = consultar($ruta);
    comprobar(str_contains($cabeceras, '404 Not Found') && !str_contains($respuesta, $original['descripcion']), 'La ruta expone contenido: ' . $ruta);
    comprobar(!str_contains($respuesta, 'rel="canonical"'), 'Una ruta inexistente no debe declarar canonical.');
}

$origen = 'https://josicovila.es';
$rutasObras = ['/obras/', '/obras/musica/', '/obras/relatos/', '/obras/libros/'];
foreach (array_keys(OBRAS_RELATOS_VISIBLES) as $slug) {
    $rutasObras[] = '/obras/relatos/' . $slug . '/';
}
foreach (array_keys($destinosAmazon) as $slug) {
    $rutasObras[] = '/obras/libros/' . $slug . '/';
}

[$xml, $cabeceras] = consultar('/sitemap.xml');
comprobar(str_contains($cabeceras, '200 OK'), 'El sitemap debe responder HTTP 200.');
$sitemap = simplexml_load_string($xml);
comprobar($sitemap !== false, 'El sitemap debe ser XML válido.');
$sitemap->registerXPathNamespace('sm', 'http://www.sitemaps.org/schemas/sitemap/0.9');
$obrasEnSitemap = [];
foreach ($sitemap->xpath('/sm:urlset/sm:url/sm:loc') as $loc) {
    if (str_starts_with(parse_url((string) $loc, PHP_URL_PATH) ?? '', '/obras/')) {
        $obrasEnSitemap[] = (string) $loc;
    }
}
comprobar($obrasEnSitemap === array_map(static fn(string $ruta): string => $origen . $ruta, $rutasObras),
    'El sitemap debe listar las 21 URL canónicas de Obras sin duplicados.');

$esLocal = getenv('OBRAS_PILOTO_LOCAL') === '1';
foreach ($rutasObras as $ruta) {
    foreach (['josicovila.es', 'www.josicovila.es'] as $host) {
        [$pagina, $cabeceras] = consultar($ruta, ['Host: ' . $host, 'X-Forwarded-Proto: http']);
        comprobar(str_contains($cabeceras, '200 OK'), 'Ruta no disponible: ' . $ruta);
        comprobar(substr_count($pagina, 'rel="canonical"') === 1 &&
            str_contains($pagina, '<link rel="canonical" href="' . $origen . $ruta . '">'), 'Canonical incorrecto: ' . $ruta);
        comprobar(str_contains($cabeceras, 'X-Robots-Tag: noindex, nofollow') === $esLocal &&
            str_contains($pagina, 'name="robots" content="noindex, nofollow"') === $esLocal, 'Directiva de robots incorrecta: ' . $ruta);
        comprobar(str_contains($cabeceras, 'Cache-Control: no-store') === $esLocal, 'Política de caché incorrecta: ' . $ruta);
    }
}
[$variante, $cabeceras] = consultar('/obras/relatos/phibo-y-nachi?utm_source=prueba');
comprobar(str_contains($cabeceras, '200 OK') &&
    str_contains($variante, 'rel="canonical" href="' . $origen . '/obras/relatos/phibo-y-nachi/"'), 'La variante debe normalizarse en el canonical.');
echo "Obras validada: 21 canonical HTTPS en ambos hosts. Modo " . ($esLocal ? 'local' : 'producción simulada') . ".\n";
