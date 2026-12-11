<?php

declare(strict_types=1);

function obrasCatalogoMusica(): array
{
    require __DIR__ . '/../../api/CRISTAL/includes/musica.estructura-datos.php';

    return $disco;
}

function obrasPortadaAlbum(string $archivo): ?string
{
    if (!preg_match('/\A[\w.-]+\.(?:jpg|webp)\z/i', $archivo)) {
        return null;
    }

    $ruta = '/CRISTAL/musica/DISCOS/' . $archivo;
    return is_file(__DIR__ . '/../..' . $ruta) ? $ruta : null;
}
