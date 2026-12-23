<?php
/**
 * Anteprime dei link (#1060): Instagram non mostra og:image in WebP.
 * Per le WebP della libreria crea una volta una copia JPEG (-og.jpg, max 1200 px)
 * e la dichiara in og:image con formato e dimensioni veri. Se la copia non riesce,
 * resta l'immagine originale.
 */
if (!defined('ABSPATH')) exit;

function toa_og_jpeg($url) {
    $url = preg_replace('/\?.*$/', '', (string) $url);
    if (!preg_match('/\.webp$/i', $url)) return null;

    $up   = wp_get_upload_dir();
    $base = preg_replace('#^https?:#', '', $up['baseurl']) . '/';
    $rel  = preg_replace('#^https?:#', '', $url);
    if (strpos($rel, $base) !== 0 || strpos($rel, '..') !== false) return null;

    $src = $up['basedir'] . '/' . rawurldecode(substr($rel, strlen($base)));
    if (!is_file($src)) return null;
    $dst = preg_replace('/\.webp$/i', '-og.jpg', $src);

    if (!is_file($dst) || filemtime($dst) < filemtime($src)) {
        $ed = wp_get_image_editor($src);
        if (is_wp_error($ed)) return null;
        $size = $ed->get_size();
        if ($size['width'] > 1200) $ed->resize(1200, null);
        $ed->set_quality(85);
        if (is_wp_error($ed->save($dst, 'image/jpeg'))) return null;
    }
    $size = @getimagesize($dst);
    if (!$size) return null;

    return [
        'url'    => preg_replace('/\.webp$/i', '-og.jpg', $url),
        'width'  => $size[0],
        'height' => $size[1],
        'type'   => 'image/jpeg',
    ];
}

/**
 * Riscrive i tag dell'anteprima a <head> già composto: non conta chi li ha scritti
 * (Yoast, i suoi filtri o un altro plugin), resta un solo punto di controllo.
 */
function toa_og_head_jpeg($html) {
    if (!preg_match_all('#<meta\s+(?:property|name)="(og:image|og:image:secure_url|twitter:image)"\s+content="([^"]+?\.webp(?:\?[^"]*)?)"#i', $html, $found, PREG_SET_ORDER)) {
        return $html;
    }
    foreach ($found as $tag) {
        $jpeg = toa_og_jpeg($tag[2]);
        if (!$jpeg) continue;
        $html = str_replace($tag[0], str_replace($tag[2], $jpeg['url'], $tag[0]), $html);
        if (strtolower($tag[1]) !== 'og:image') continue;
        foreach (['width', 'height', 'type'] as $k) {
            $html = preg_replace('#(<meta\s+property="og:image:' . $k . '"\s+content=")[^"]*#i', '${1}' . $jpeg[$k], $html, 1);
        }
    }
    return $html;
}

add_action('wp_head', function () {
    ob_start();
    $GLOBALS['toa_og_level'] = ob_get_level();
}, -PHP_INT_MAX);

add_action('wp_head', function () {
    if (empty($GLOBALS['toa_og_level']) || ob_get_level() !== $GLOBALS['toa_og_level']) return;
    echo toa_og_head_jpeg(ob_get_clean());
}, PHP_INT_MAX);
