<?php

declare(strict_types=1);

function obrasCatalogoLibros(): array
{
    require __DIR__ . '/../../api/LIBROS/includes/libros.estructura-datos.php';

    $ediciones = [
        'un-manojo-de-llaves' => ['manojo', '1679413988'],
        'preguntas-sabaticas' => ['preguntas', '1679150294'],
        'mis-demonios-mis-angeles' => ['demonios', '1679344242'],
        'el-juego-de-hansik' => ['juego', 'B08N3R7G8N'],
    ];
    $porId = array_column($libros, null, 'nombrejs');
    $catalogo = [];

    foreach ($ediciones as $slug => [$id, $asin]) {
        if (isset($porId[$id])) {
            $catalogo[$slug] = $porId[$id] + ['amazon' => 'https://www.amazon.es/dp/' . $asin];
        }
    }

    return $catalogo;
}

function obrasPortadaLibro(string $archivo): ?string
{
    if (!preg_match('/\A[\w-]+\.webp\z/', $archivo)) {
        return null;
    }

    $ruta = '/LIBROS/libros/' . $archivo;
    return is_file(__DIR__ . '/../..' . $ruta) ? $ruta : null;
}
