<?php
declare(strict_types=1);

function odpc_reference_match(string $text): bool {
    return (bool) preg_match('~cengiz|g(?:ü|ue)nana|atrium[ -]?191|bahnhof[ -]grenzau~iu', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}

function odpc_reference_cleanup(string $text): string {
    $text = preg_replace_callback('~<article\b[^>]*\bclass=["\x27](?:ob-reference|odpc-live-card|odpcPort-item)["\x27][^>]*>.*?</article>~is', static function ($card) {
        return odpc_reference_match($card[0]) ? '' : $card[0];
    }, $text);
    $matches = '~<a\b[^>]*\bhref=["\x27]https?://(?:www\.)?(?:atrium191(?:-rb\.odpc)?|bahnhof-grenzau|guenana-bsv)\.(?:de|com)(?:/[^"\x27]*)?["\x27][^>]*>[^<]*</a>~iu';
    $text = preg_replace('~\s*·\s*(' . substr($matches, 1, -3) . ')~iu', '', $text);
    $text = preg_replace('~(' . substr($matches, 1, -3) . ')\s*·\s*~iu', '', $text);
    $project_link = substr($matches, 1, -3);
    $text = preg_replace('~(?:' . $project_link . ')\s*,\s*~iu', '', $text);
    $text = preg_replace('~\s+und\s+(?:' . $project_link . ')(?=\.)~iu', '', $text);
    $text = preg_replace('~#odpc-home\.ob\s+#ref-(?:atrium191|bahnhof-grenzau|guenana(?:-bsv)?)\s*\{[^}]*\}~i', '', $text);
    return str_ireplace([
        'Bahnhof Grenzau, ATRIUM 191, die Anwaltskanzlei Anne-Kathrin Justen und Günana BSV',
        'Zu meinen betreuten Live-Websites gehören die <a',
        ', ATRIUM 191 und Campingplatz Runkel',
        'Immobilienvermarktung wie ATRIUM 191 strukturieren',
        'Für Projekte wie ATRIUM 191 entwickle ich',
        'Kanzlei Justen, Café Tante Lenchen, ATRIUM 191 und weitere Referenzen',
    ], [
        'die Anwaltskanzlei Anne-Kathrin Justen',
        'Zu den von mir betreuten Websites gehört die Website der <a',
        ' und Campingplatz Runkel',
        'Immobilienvermarktung strukturieren',
        'Für Immobilienprojekte entwickle ich',
        'Kanzlei Justen und Café Tante Lenchen',
    ], $text);
}

function odpc_save_reference_post(array $edits) {
    $has_kses = has_filter('content_save_pre', 'wp_filter_post_kses') !== false;
    // The source is existing administrator-authored WordPress content.
    // Preserve its custom CSS, SVG and block markup through the restricted release endpoint.
    if ($has_kses) {
        kses_remove_filters();
    }
    try {
        return wp_update_post(wp_slash($edits), true);
    } finally {
        if ($has_kses) {
            kses_init_filters();
        }
    }
}

function odpc_restore_reference_markup(): array {
    $pages = [3085, 3344, 1610, 1185, 1172, 2571, 1066, 3053, 3056];
    $result = ['restored' => [], 'review' => []];
    $normalized = static function (string $content): string {
        return trim(preg_replace('~\s+~u', ' ', wp_kses_post($content)));
    };
    foreach ($pages as $id) {
        $post = get_post($id);
        if (!$post || $post->post_status !== 'publish') {
            continue;
        }
        $current = $post->post_content;
        $existing = $normalized($current);
        $revisions = wp_get_post_revisions($id, ['check_enabled' => false, 'posts_per_page' => 80]);
        $found = false;
        $diagnostics = [];
        foreach ($revisions as $revision) {
            $source = $revision->post_content;
            if ($revision->post_modified_gmt >= '2026-12-05 13:40:27' || !odpc_reference_match($source)) {
                continue;
            }
            $clean = odpc_reference_cleanup($source);
            if (count($diagnostics) < 4) {
                $diagnostics[] = [$revision->ID, strlen($source), substr_count($source, '<style'), strlen($normalized($clean))];
            }
            if (odpc_reference_match($clean) || $normalized($clean) !== $existing) {
                continue;
            }
            $found = true;
            if ($clean !== $current) {
                $saved = odpc_save_reference_post(['ID' => $id, 'post_content' => $clean]);
                if (is_wp_error($saved) || !$saved || get_post($id)->post_content !== $clean) {
                    throw new RuntimeException('restore_failed_' . $id);
                }
                $result['restored'][] = [$id, $revision->ID];
            }
            break;
        }
        if (!$found) {
            $result['review'][] = [$id, strlen($current), substr_count($current, '<style'), strlen($existing), $diagnostics];
        }
    }
    return $result;
}

function odpc_reference_apply(): array {
    if (rtrim(home_url(), '/') !== 'https://odpc.de') {
        throw new RuntimeException('unexpected_site');
    }
    $result = ['updated' => [], 'remaining' => []];
    $fields = ['post_title', 'post_excerpt', 'post_content'];
    $seo_fields = ['rank_math_title', 'rank_math_description', 'rank_math_facebook_title', 'rank_math_facebook_description', 'rank_math_facebook_image', 'rank_math_twitter_title', 'rank_math_twitter_description', 'rank_math_twitter_image'];
    $posts = get_posts([
        'post_type' => ['post', 'page', 'wp_block', 'wp_navigation'],
        'post_status' => 'publish',
        'numberposts' => -1,
        'suppress_filters' => true,
    ]);
    foreach ($posts as $post) {
        $edits = [];
        foreach ($fields as $field) {
            $before = $post->$field;
            if (!odpc_reference_match($before)) {
                continue;
            }
            $after = $post->ID === 3344 && $field === 'post_excerpt'
                ? 'Ausgewählte Kundenprojekte von ODPC, darunter die Kanzlei Justen und Café Tante Lenchen.'
                : odpc_reference_cleanup($before);
            if ($after !== $before) {
                $edits[$field] = $after;
            }
            if (odpc_reference_match($after)) {
                $result['remaining'][] = [$post->ID, $post->post_name, $field];
            }
        }
        if ($edits) {
            wp_save_post_revision($post->ID);
            $updated = odpc_save_reference_post(['ID' => $post->ID] + $edits);
            if (is_wp_error($updated) || !$updated) {
                throw new RuntimeException('post_update_failed_' . $post->ID);
            }
            $result['updated'][] = [$post->ID, $post->post_name, array_keys($edits)];
        }
        foreach ($seo_fields as $field) {
            $before = get_post_meta($post->ID, $field, true);
            if (!is_string($before) || !odpc_reference_match($before)) {
                continue;
            }
            $after = str_ends_with($field, '_image') ? '' : odpc_reference_cleanup($before);
            if ($after === $before) {
                $result['remaining'][] = [$post->ID, $post->post_name, $field];
                continue;
            }
            update_post_meta($post->ID, $field, wp_slash($after), $before);
            $result['updated'][] = [$post->ID, $post->post_name, [$field]];
        }
    }
    $logo = get_post(3149);
    if ($logo && $logo->post_type === 'attachment' && $logo->post_name === 'atrium191-original-logo' && $logo->post_status !== 'private') {
        $updated = wp_update_post(['ID' => $logo->ID, 'post_status' => 'private'], true);
        if (is_wp_error($updated) || !$updated) {
            throw new RuntimeException('attachment_update_failed');
        }
        $result['updated'][] = [$logo->ID, $logo->post_name, ['post_status']];
    }
    $result['markup'] = odpc_restore_reference_markup();
    if (class_exists('WpFastestCache')) {
        $cache = new WpFastestCache();
        if (method_exists($cache, 'deleteCache')) {
            $cache->deleteCache(true);
        }
    }
    return $result;
}
