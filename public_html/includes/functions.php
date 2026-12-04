<?php
/**
 * Small helpers shared by the header, the footer, the form and the blog theme.
 * Always load this file with require_once.
 */

/** Make text safe to print inside HTML. */
function keach_e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Fill in anything a page did not set. Used by both the header and the footer. */
function keach_page(array $page): array
{
    return $page + [
        'title'       => 'Keach Digital Agency',
        'description' => '',
        'path'        => '/',
        'robots'      => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
        'preload'     => '',      // an image to load early, for example /assets/img/face-ruth.jpg
        'body_class'  => '',      // 'lp' hides the menu on the audit landing page
        'schema'      => '',      // the page's structured data (JSON-LD), without the script tags
        'script'      => 'site',  // 'home' on the homepage, 'site' everywhere else
        'book'        => true,    // false when the page has no booking form of its own
        'wordpress'   => false,   // true only when the blog theme prints the page
    ];
}

/** Marks the menu link of the page being viewed. */
function keach_current(string $href, array $page): string
{
    return rtrim($href, '/') === rtrim($page['path'], '/') ? ' aria-current="page"' : '';
}

/** A link to a file in /assets with a version on the end, so browsers fetch it again after an edit. */
function keach_asset(string $file): string
{
    $full = KEACH_ROOT . '/assets/' . ltrim($file, '/');
    $ver  = is_file($full) ? filemtime($full) : 1;
    return '/assets/' . ltrim($file, '/') . '?v=' . $ver;
}

/** Where "Book a free audit call" buttons in the header and the phone bar should go. */
function keach_book_href(array $page): string
{
    return $page['book'] ? '#book' : '/free-growth-audit/#book';
}
