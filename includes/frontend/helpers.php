<?php
/**
 * Frontend-only view helpers.
 */

if (!function_exists('post_url')) {
    function post_url(array $post): string {
        return base_url('frontend/singleBlog.php?id=' . (int)$post['id']);
    }
}

if (!function_exists('read_time')) {
    function read_time(?string $html): int {
        $words = str_word_count(strip_tags((string)$html));
        return max(1, (int)ceil($words / 200));
    }
}

if (!function_exists('post_date')) {
    function post_date(?string $date, string $format = 'M j, Y'): string {
        return $date ? date($format, strtotime($date)) : '';
    }
}

if (!function_exists('initials')) {
    function initials(?string $name): string {
        $parts = preg_split('/\s+/', trim((string)$name)) ?: [];
        $out = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $out .= mb_strtoupper(mb_substr($p, 0, 1));
        }
        return $out ?: '?';
    }
}

if (!function_exists('post_thumb')) {
    /** Thumbnail URL or null when the post has no usable image. */
    function post_thumb(array $post): ?string {
        $file = $post['thumbnail'] ?? '';
        if ($file && file_exists(__DIR__ . '/../../assets/uploads/blogs/' . $file)) {
            return asset('uploads/blogs/' . $file);
        }
        return null;
    }
}

if (!function_exists('render_pagination')) {
    /**
     * @param array $query extra query-string params to keep (e.g. ['slug' => 'x'])
     */
    function render_pagination(int $current, int $total, array $query = []): void {
        if ($total <= 1) return;
        $link = fn(int $p) => '?' . http_build_query($query + ['page' => $p]);
        echo '<nav class="pager" aria-label="Pagination">';
        if ($current > 1) {
            echo '<a class="pager-btn" href="' . e($link($current - 1)) . '"><i class="bi bi-arrow-left"></i><span>Newer</span></a>';
        } else {
            echo '<span class="pager-btn is-disabled"><i class="bi bi-arrow-left"></i><span>Newer</span></span>';
        }
        echo '<div class="pager-pages">';
        for ($i = 1; $i <= $total; $i++) {
            $cls = $i === $current ? 'pager-num is-active' : 'pager-num';
            echo '<a class="' . $cls . '" href="' . e($link($i)) . '">' . $i . '</a>';
        }
        echo '</div>';
        if ($current < $total) {
            echo '<a class="pager-btn" href="' . e($link($current + 1)) . '"><span>Older</span><i class="bi bi-arrow-right"></i></a>';
        } else {
            echo '<span class="pager-btn is-disabled"><span>Older</span><i class="bi bi-arrow-right"></i></span>';
        }
        echo '</nav>';
    }
}
