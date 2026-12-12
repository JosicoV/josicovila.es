<?php

declare(strict_types=1);

/**
 * Obras que comparten mundo. La relación procede de los textos de los propios
 * álbumes en CRISTAL. La clave es el identificador legado del álbum.
 */
const OBRAS_CONEXIONES = [
    'pathmaker' => [
        'categoria' => 'relatos',
        'slug' => 'el-explorador',
        'titular' => 'Un relato con banda sonora',
        'texto' => 'Cruza la puerta astral leyendo y vuelve a cruzarla con los nueve temas del álbum de fondo.',
    ],
    'Istoccar' => [
        'categoria' => 'libros',
        'slug' => 'el-juego-de-hansik',
        'titular' => 'Un mundo que también suena',
        'texto' => 'Istoccar es el continente por el que viajan Hansik y sus compañeros. Este disco le pone música.',
    ],
];

/** Miniatura ligera (480 px) de una portada, o null si no se ha generado. */
function obrasMiniatura(string $ruta): ?string
{
    $miniatura = '/media/img/obras/' . pathinfo(rawurldecode($ruta), PATHINFO_FILENAME) . '.jpg';
    return is_file(__DIR__ . '/../..' . $miniatura) ? $miniatura : null;
}

/** Los títulos de LIBROS llevan el año pegado: «El juego de Hansik(2020)». */
function obrasTituloYAnio(string $nombre): array
{
    return preg_match('/\A(.+?)\s*\((\d{4})\)\z/u', $nombre, $partes)
        ? [$partes[1], $partes[2]]
        : [$nombre, null];
}

/** Minutos de lectura a 200 palabras por minuto, como en el blog. */
function obrasMinutosLectura(string $html): int
{
    $texto = strip_tags(str_replace('<', ' <', $html));
    $palabras = preg_split('/\s+/u', $texto, -1, PREG_SPLIT_NO_EMPTY);
    return max(1, (int) round(count($palabras) / 200));
}

/** La capitular solo encaja si el texto arranca con un párrafo de prosa. */
function obrasAdmiteCapitular(string $html): bool
{
    $primero = trim(strip_tags(explode('</p>', $html, 2)[0]));
    return mb_strlen($primero) > 60 && preg_match('/\A\p{L}/u', $primero) === 1;
}
