<?php

declare(strict_types=1);

const OBRAS_RELATOS_VISIBLES = [
    'phibo-y-nachi' => 'phibo',
    'practicamente-inutiles' => 'practicamente',
    'omirp-rey-de-modrolimpa' => 'omirp',
    'su-regalo' => 'suRegalo',
    'la-temida-hoja-en-blanco' => 'hojaBlanco',
    'el-sueno-de-un-angel' => 'suenoAngel',
    'el-explorador' => 'explorador',
    'el-circo' => 'elCirco',
    'corre-neko' => 'correNeko',
    'bruja' => 'bruja',
    '4-microrrelatos' => '4Microrrelatos',
    '3-folios' => '3Folios',
    '0010-dos' => '0010Dos',
];

function obrasCatalogoRelatos(array $visibles): array
{
    require __DIR__ . '/../../api/RELATOS/includes/relatos.estructura-datos.php';

    $porId = array_column($relatos, null, 'nombrejs');
    $catalogo = [];
    foreach ($visibles as $slug => $id) {
        if (isset($porId[$id])) {
            $catalogo[$slug] = $porId[$id];
        }
    }

    return $catalogo;
}

function obrasLeerRelato(string $slug, array $visibles): ?array
{
    if (!preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $slug) || !isset($visibles[$slug])) {
        return null;
    }

    return obrasCatalogoRelatos([$slug => $visibles[$slug]])[$slug] ?? null;
}

function obrasTextoEditorial(string $html): string
{
    $documento = new DOMDocument();
    $documento->loadHTML('<!doctype html><html><head><meta charset="UTF-8"></head><body>' . $html,
        LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    $cuerpo = $documento->getElementsByTagName('body')->item(0);
    $permitidas = ['p', 'br', 'em', 'strong', 'i', 'b', 'blockquote', 'ul', 'ol', 'li'];

    foreach (iterator_to_array($cuerpo->getElementsByTagName('*')) as $elemento) {
        if (!in_array($elemento->tagName, $permitidas, true)) {
            $elemento->parentNode->removeChild($elemento);
            continue;
        }

        while ($elemento->hasAttributes()) {
            $elemento->removeAttributeNode($elemento->attributes->item(0));
        }
    }

    $fragmento = '';
    foreach ($cuerpo->childNodes as $nodo) {
        if ($nodo->nodeType !== XML_COMMENT_NODE) {
            $fragmento .= $documento->saveHTML($nodo);
        }
    }

    // Los originales pueden ser texto con saltos o envolverlo en un solo párrafo.
    $prosa = trim($fragmento);
    if (str_starts_with($prosa, '<p>') && str_ends_with($prosa, '</p>')) {
        $prosa = substr($prosa, 3, -4);
    }

    if (!str_contains(str_replace('<br>', '', $prosa), '<')) {
        $parrafos = array_filter(array_map('trim', explode('<br>', $prosa)), 'strlen');
        return '<p>' . implode("</p>\n<p>", $parrafos) . '</p>';
    }

    return $fragmento;
}

function obrasMedioRelato(string $carpeta, string $archivo): ?string
{
    if (!preg_match('/\A[\w.-]+\z/', $archivo) || in_array($archivo, ['.', '..'], true)) {
        return null;
    }

    $directorio = '/RELATOS/relatos/' . $carpeta . '/';
    return is_file(__DIR__ . '/../..' . $directorio . $archivo)
        ? $directorio . rawurlencode($archivo)
        : null;
}
