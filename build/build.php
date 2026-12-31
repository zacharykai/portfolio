<?php
// Builds every page of lunaseeker.com. Run: php build/build.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

const SITE = 'https://lunaseeker.com';
const OPEN = true;              // Are commissions open?
define('ROOT', dirname(__DIR__));
$commissions = require __DIR__ . '/data/commissions.php';
$services = require __DIR__ . '/data/services.php';
$catalog = require __DIR__ . '/data/catalog.php';
$gallery = json_decode(file_get_contents(__DIR__ . '/data/gallery.json'), true);
$work = json_decode(file_get_contents(__DIR__ . '/data/work.json'), true);
$urls = [];

// Helpers
function e($t) { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8', false); }
function title($t) { return html_entity_decode(strip_tags($t), ENT_QUOTES, 'UTF-8'); }
function day($d) { return $d ? '<time datetime="' . $d . '">' . date('j M Y', strtotime($d)) . '</time>' : ''; }
function pic($name, $alt, $lazy = true, $small = true, $sizes = '(max-width: 700px) 92vw, 25vw') {
    global $work;
    $s = $work[$name]; $full = end($s);
    $set = count($s) > 1 ? ' srcset="/assets/imgs/work/' . $name . '-600.webp ' . $s[0][0] . 'w, /assets/imgs/work/' . $name . '.webp ' . $full[0] . 'w" sizes="' . $sizes . '"' : '';
    return '<img src="/assets/imgs/work/' . $name . (count($s) > 1 && $small ? '-600' : '') . '.webp"' . $set . ' width="' . $full[0] . '" height="' . $full[1] . '" alt="' . e($alt) . '"' . ($lazy ? ' loading="lazy"' : ' fetchpriority="high"') . '>';
}
function crumbs($trail) {
    $h = '<nav class="crumbs" aria-label="Breadcrumbs"><a href="/">Homepage</a>';
    foreach ($trail as $u => $t) $h .= ' • ' . (is_int($u) ? '<span aria-current="page">' . $t . '</span>' : '<a href="' . $u . '">' . $t . '</a>');
    return $h . '</nav>';
}
function crumbdata($trail, $path) {
    $i = 1; $l = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Homepage', 'item' => SITE . '/']];
    foreach ($trail as $u => $t) $l[] = ['@type' => 'ListItem', 'position' => ++$i, 'name' => title($t), 'item' => SITE . (is_int($u) ? $path : $u)];
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $l];
}
function faqs($list) {
    $h = '';
    foreach ($list as [$q, $a]) $h .= "<details><summary>$q</summary><p>$a</p></details>\n";
    return $h;
}
function faqdata($list) {
    return ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => title($f[0]), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => title($f[1])]], $list)];
}
$person = ['@type' => 'Person', '@id' => SITE . '/#zachary', 'name' => 'Zachary Kai', 'url' => SITE . '/artist/', 'jobTitle' => 'Artist, writer, and zinemaker', 'sameAs' => ['https://zacharykai.net/']];

// Write one page
function page($path, $o) {
    global $urls;
    $title = title($o['title']); $full = $path === '/' ? $title : "$title | Lunaseeker Press";
    $img = SITE . '/assets/imgs/work/' . ($o['img'] ?? 'abstract-river') . '.webp';
    $url = SITE . $path;
    $nav = '';
    foreach (['/offerings/' => 'Commissions', '/gallery/' => 'Gallery', '/catalog/' => 'Books &amp; Zines', '/artist/' => 'About'] as $u => $t)
        $nav .= '<a href="' . $u . '"' . (str_starts_with($path, $u) ? ' aria-current="true"' : '') . ">$t</a>";
    $data = empty($o['data']) ? '' : '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@graph' => $o['data']], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . "</script>\n";
    $index = $o['index'] ?? true;
    $html = '<!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>' . e($full) . '</title>
<meta name="description" content="' . e(title($o['desc'])) . '">
' . ($index ? '<link rel="canonical" href="' . $url . '">' : '<meta name="robots" content="noindex">') . (empty($o['date']) ? '' : '
<meta name="date" content="' . $o['date'] . '">
<meta name="last-modified" content="' . ($o['modified'] ?: $o['date']) . '">') . '
<meta property="og:type" content="' . (empty($o['date']) ? 'website' : 'article') . '">
<meta property="og:site_name" content="Lunaseeker Press">
<meta property="og:title" content="' . e($title) . '">
<meta property="og:description" content="' . e(title($o['desc'])) . '">
<meta property="og:url" content="' . $url . '">
<meta property="og:image" content="' . $img . '">
<meta name="twitter:card" content="summary_large_image">
<link rel="shortcut icon" href="/assets/icon.ico" type="image/x-icon">
<link rel="preload" href="/assets/fonts/barriecito.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/site.css">
<link rel="alternate" type="application/rss+xml" title="Lunaseeker Press" href="/assets/rss.xml">
<link rel="webmention" href="https://webmention.io/lunaseeker.com/webmention">
' . ($o['headextra'] ?? '') . $data . '</head>
<body>
<a class="skip" href="#main">Skip To Content</a>
<header class="top"><a class="name" href="/">Lunaseeker Press</a><nav aria-label="Main">' . $nav . '<a class="button" href="/book"' . ($path === '/book' ? ' aria-current="page"' : '') . '>Book Now</a></nav></header>
<main id="main">
' . $o['body'] . '
</main>
<footer class="band wave">
<div class="cols">
<section><h2>Lunaseeker Press</h2><p>Art, zines, and stories by Zachary Kai. Est. 2019.</p><p><a href="mailto:hi@zacharykai.net">hi@zacharykai.net</a></p></section>
<nav aria-label="Commissions"><h2>Commissions</h2><ul><li><a href="/offerings/">All Offerings</a></li><li><a href="/offerings/how-it-works">How It Works</a></li><li><a href="/offerings/terms">Terms</a></li><li><a href="/book">Book Now</a></li></ul></nav>
<nav aria-label="Artist"><h2>Artist</h2><ul><li><a href="/artist/">About Zachary</a></li><li><a href="/artist/statement">Artist’s Statement</a></li><li><a href="/artist/cv">Artist CV</a></li><li><a href="/cv">Work CV</a></li><li><a href="/press">Press</a></li></ul></nav>
<nav aria-label="Everything else"><h2>Everything Else</h2><ul><li><a href="/about">About The Press</a></li><li><a href="/events/">Events</a></li><li><a href="/newsletter/">Newsletter</a></li><li><a href="/notes/">Notes</a></li><li><a href="/tools/">Tools</a></li><li><a href="/elsewhere">Elsewhere</a></li><li><a href="/colophon">Colophon</a></li><li><a href="/changelog">Changelog</a></li><li><a href="/redesigns">Redesign History</a></li><li><a href="/sitemap">Sitemap</a></li></ul></nav>
</div>
<p>I owe my existence to the <a href="https://kht.org.au/" rel="noopener">Koori people’s</a> lands: tended for millennia by the traditional owners and storytellers. What a legacy. May it prevail.</p>
<p>The art here is mine, and not free to reuse. <a href="/offerings/terms#rights">Read more about rights</a>.</p>
<p>•--♡--•</p>
</footer>
</body>
</html>
';
    $file = $o['file'] ?? ROOT . (str_ends_with($path, '/') ? $path . 'index.html' : $path . '.html');
    if (!is_dir(dirname($file))) mkdir(dirname($file), 0755, true);
    file_put_contents($file, $html);
    if ($index) $urls[$path] = ['title' => $title, 'modified' => ($o['modified'] ?? '') ?: ($o['date'] ?? ''), 'section' => $o['section'] ?? 'Pages'];
}

// Request form for an art commission
function artform($slug, $c) {
    $opts = ''; foreach ($c['options'] as $x) $opts .= "<option>$x</option>";
    $post = $c['post'] ? '<div class="field"><label for="postage">How should I post it?</label><select id="postage" name="postage"><option>Letter post (cheaper)</option><option>Tracked post (costs more)</option><option>Not sure yet</option>' . ($slug === 'abstract-art' ? '<option>No postage: digital</option>' : '') . '</select></div>
<div class="field"><label for="country">Which country are you in?</label><input id="country" name="country" autocomplete="country-name"></div>' : '';
    return '<form action="/assets/scripts/submissions.php" method="POST">
<input type="hidden" name="form_type" value="art"><input type="hidden" name="offering" value="' . $slug . '">
<div class="field"><label for="name">What should I call you?*</label><input id="name" name="name" required autocomplete="name"></div>
<div class="field"><label for="email">Your email*</label><input type="email" id="email" name="email" required autocomplete="email"></div>
<div class="field"><label for="option">Which one would you like?*</label><select id="option" name="option" required><option value="">Choose one</option>' . $opts . '</select></div>
<div class="field"><label for="deadline">Is there a date you need it by?</label><input id="deadline" name="deadline"></div>
' . $post . '
<div class="field wide"><label for="idea">Tell me what you’re picturing*</label><textarea id="idea" name="idea" required aria-describedby="idea-hint"></textarea><p class="hint" id="idea-hint">Paste links to any reference pictures here, or email them to me afterwards.</p></div>
<div class="field"><label for="captcha">Type this page’s title: ' . $c['title'] . '*</label><input id="captcha" name="captcha" required autocomplete="off"></div>
<div class="wide actions"><button type="submit">Send My Request</button><span>You pay nothing until we’ve agreed on a plan.</span></div>
</form>';
}
$steps = '<ol class="steps"><li><h3>Send A Request</h3><p>A short form: what you’d like, any references, and when you need it.</p></li><li><h3>Say Yes To The Plan</h3><p>I reply by email with the price and a date, then send an invoice. You see a sketch before I finish.</p></li><li><h3>Meet Your Piece</h3><p>Files arrive by email. Originals travel by letter post, or tracked for a little extra.</p></li></ol>';
$status = OPEN ? 'Commissions are open. I take a few at a time.' : 'Commissions are full right now. Send a request, and I’ll write when a spot opens.';

function artcards($commissions) {
    $h = '<div class="cards">';
    foreach ($commissions as $s => $c) $h .= '<article class="card">' . pic($c['img'], $c['alt']) . '<h3><a href="/offerings/' . $s . '">' . $c['title'] . '</a></h3><p>' . $c['card'] . '</p><p class="price">From $' . $c['price'] . '</p><a class="more" href="/offerings/' . $s . '">See ' . $c['title'] . '</a></article>';
    return $h . '</div>';
}
function servicelinks($services) {
    $h = '<ul class="links">';
    foreach ($services as $s => [$t, $p, $d]) $h .= '<li><a href="/offerings/' . $s . '">' . e($t) . '</a><span>' . $d . '</span><span><strong>From ' . $p . '</strong></span></li>';
    return $h . '</ul>';
}

// Genres
$genres = [
    'characters' => ['Characters & Fan Art', 'Clone troopers, Jedi, heroes, and people I made up.', 'oc-zaarla', 'clone-oc-sheets'],
    'portraits' => ['Portraits', 'Faces, mostly in pencil-style black and white.', 'head-braid', 'headshots'],
    'abstract' => ['Abstract', 'Zigzags, waves, stripes, and every marker I own.', 'abstract-zig', 'abstract-art'],
    'collage' => ['Collage', 'Cut paper, glue, found text, and pressed leaves.', 'collage-mildura', 'collage-art'],
    'drawing' => ['Drawing', 'Animals, plants, places, and small odd things.', null, 'abstract-art'],
    'fiber' => ['Fiber', 'Gods’ eyes woven from yarn and found sticks.', null, null],
    'cosplay' => ['Cosplay', 'Being someone else for the day.', null, null],
    'photography' => ['Photography', 'Flowers, trees, paths, views, and water.', null, null],
];
$bygenre = [];
foreach ($gallery as $g) foreach ($genres as $s => $v) if ($v[0] === $g['genre']) $bygenre[$s][] = $g;
function thumb($g, $lazy = true) { return '<img src="/assets/imgs/gallery/' . $g['slug'] . '-600.webp" width="' . $g['w'] . '" height="' . $g['h'] . '" alt="' . e(title($g['alt'])) . '"' . ($lazy ? ' loading="lazy"' : '') . '>'; }
$covers = ['drawing' => '20241111-160206'];
function tiles($genres, $bygenre) {
    global $covers; $h = '<div class="tiles torn">';
    foreach ($genres as $s => $v) {
        $first = $bygenre[$s][0];
        foreach ($bygenre[$s] as $g) if ($g['slug'] === ($covers[$s] ?? '')) $first = $g;
        $h .= '<a href="/gallery/' . $s . '">' . ($v[2] ? pic($v[2], '') : str_replace(' alt="' . e(title($first['alt'])) . '"', ' alt=""', thumb($first))) . '<span>' . e($v[0]) . '</span><small>' . count($bygenre[$s]) . ' pieces</small></a>';
    }
    return $h . '</div>';
}
function shelf($list) {
    $h = '<div class="shelf">';
    foreach ($list as $z) $h .= '<a href="/catalog/' . $z[0] . '">' . pic('cover-' . $z[0], '') . '<strong>' . $z[1] . '</strong><span>' . $z[2] . (strlen($z[2]) < 15 ? ' zine' : '') . '</span></a>';
    return $h . '</div>';
}

// Homepage
$old = file_get_contents(__DIR__ . '/data/webrings.html');
[$ringhead, $rings] = explode('<!-- body -->', $old);
page('/', ['title' => 'Lunaseeker Press: Art Commissions, Zines, And Stories', 'desc' => 'Commission original art from Zachary Kai: clone OC sheets, headshots, collage, and abstract art. Plus a gallery, zines, and space fantasy.', 'headextra' => $ringhead,
'data' => [$person, ['@type' => 'Organization', '@id' => SITE . '/#press', 'name' => 'Lunaseeker Press', 'url' => SITE . '/', 'logo' => SITE . '/assets/icon.png', 'foundingDate' => '2019', 'founder' => ['@id' => SITE . '/#zachary'], 'email' => 'hi@zacharykai.net'], ['@type' => 'WebSite', 'name' => 'Lunaseeker Press', 'url' => SITE . '/', 'publisher' => ['@id' => SITE . '/#press']]],
'body' => '<section class="hero sun"><div><h1>Original Art, Zines, And Stories By Zachary Kai</h1><p class="lead">Commission a piece made for you. Wander the gallery. Take a zine home.</p><p class="actions"><a class="button" href="/offerings/">Commission Some Art</a><a class="more" href="/gallery/">See The Gallery</a></p></div><div class="pic">' . pic('abstract-river', $commissions['abstract-art']['alt'], false, false, '(max-width: 700px) 92vw, 45vw') . '</div></section>
<section class="band magenta wave"><div class="head"><h2>Commission Some Art</h2><p>' . $status . ' Everything happens by email. No calls needed.</p></div>' . artcards($commissions) . '</section>
<section class="band sun zig"><h2>Booking Takes Three Steps</h2>' . $steps . '<p class="actions"><a class="button" href="/book">Start A Request</a><a class="more" href="/offerings/how-it-works">How It Works</a></p></section>
<section class="band paper wave"><div class="head"><h2>The Gallery</h2><p>Years of making things, sorted by what they are.</p></div>' . tiles($genres, $bygenre) . '</section>
<section class="band leaf zig"><div class="head"><h2>Books, Stories, And Zines</h2><p>Space fantasy, short fiction, and small folded things.</p></div>' . shelf(array_merge($catalog['books'], array_slice(array_values(array_filter($catalog['zines'], fn($z) => in_array($z[0], ['gg', 'im', 'ptcl']))), 0, 3))) . '<p class="actions"><a class="button" href="/catalog/">Browse Every Title</a></p></section>
<section class="band sun wave"><h2>Words And Web, Too</h2>' . servicelinks($services) . '</section>
<section class="band magenta zig"><div class="two"><div class="torn">' . pic('collage-mildura', 'I Have Travelled A Good Deal In Mildura, a collage by Zachary Kai', true, false, '(max-width: 700px) 92vw, 45vw') . '</div><div><h2>One Person, Many Places</h2><p>I’m Zachary Kai: artist, writer, and zinemaker. I come from north-west Victoria, and I’ve since traveled through 16 countries. I make things with what’s at hand: cut paper and glue, ink and marker, a camera, yarn and found wood.</p><p>My collage <cite>I Have Travelled A Good Deal In Mildura</cite> is in <cite>Connected</cite> at Mildura Arts Centre until 14 Feb 2027.</p><p class="actions"><a class="more" href="/artist/statement">Artist’s Statement</a><a class="more" href="/artist/cv">Artist CV</a></p></div></div></section>
<section class="band paper wave"><h2>Webrings</h2>' . $rings . '</section>']);

// Offerings
page('/offerings/', ['title' => 'Commissions And Offerings', 'section' => 'Offerings', 'desc' => 'Art commissions, editing, ghostwriting, websites, zines, and workshops by Zachary Kai. Clear prices, and everything by email.', 'data' => [crumbdata(['Commissions'], '/offerings/')],
'body' => '<section class="hero plain sun">' . crumbs(['Commissions']) . '<h1>What Can I Make For You?</h1><p class="lead">Art, words, websites, and workshops. Clear prices, and everything by email.</p><p><strong>' . $status . '</strong></p></section>
<section class="band magenta wave"><h2>Art</h2>' . artcards($commissions) . '</section>
<section class="band paper zig"><h2>Words And Web</h2>' . servicelinks($services) . '</section>
<section class="band leaf wave"><h2>Booking Takes Three Steps</h2>' . $steps . '<p class="actions"><a class="button" href="/book">Start A Request</a><a class="more" href="/offerings/terms">Read The Terms</a></p></section>']);

foreach ($commissions as $slug => $c) {
    $path = "/offerings/$slug"; $trail = ['/offerings/' => 'Commissions', $c['title']];
    $li = fn($a) => '<ul>' . implode('', array_map(fn($x) => "<li>$x</li>", $a)) . '</ul>';
    $rates = ''; $offers = [];
    foreach ($c['prices'] as [$n, $p]) { $rates .= "<li><span>$n</span><span>From \$$p</span></li>"; $offers[] = ['@type' => 'Offer', 'name' => title($n), 'priceCurrency' => 'USD', 'price' => $p, 'url' => SITE . $path, 'availability' => 'https://schema.org/' . (OPEN ? 'InStock' : 'OutOfStock')]; }
    $samples = ''; foreach ($c['samples'] as [$n, $a]) $samples .= '<figure><a href="/assets/imgs/work/' . $n . '.webp">' . pic($n, $a) . '</a></figure>';
    $genre = array_key_first(array_filter($genres, fn($g) => $g[3] === $slug));
    $deposit = $c['prices'][0][1] < 50 ? 'All of it under $50, half above' : 'Half, and half at the end';
    page($path, ['title' => $c['seo'], 'section' => 'Offerings', 'desc' => $c['desc'], 'img' => $c['img'],
    'data' => [crumbdata($trail, $path), faqdata($c['faq']), ['@type' => 'Service', 'name' => $c['seo'], 'serviceType' => $c['title'], 'description' => title($c['desc']), 'provider' => ['@type' => 'Person', 'name' => 'Zachary Kai', 'url' => SITE . '/artist/'], 'areaServed' => 'Worldwide', 'image' => SITE . '/assets/imgs/work/' . $c['img'] . '.webp', 'offers' => $offers]],
    'body' => '<section class="hero sun"><div>' . crumbs($trail) . '<h1>' . $c['title'] . '</h1><p class="lead">' . $c['lead'] . '</p><p class="price">From $' . $c['price'] . ' USD</p><p class="actions"><a class="button" href="#book">Request Yours</a><a class="more" href="#prices">See Prices</a></p></div><div class="pic">' . pic($c['img'], $c['alt'], false, false, '(max-width: 700px) 92vw, 45vw') . '</div></section>
<section class="band magenta wave"><dl class="facts"><div><dt>From</dt><dd>$' . $c['price'] . ' USD</dd></div><div><dt>Ready in</dt><dd>' . $c['time'] . '</dd></div><div><dt>You pay upfront</dt><dd>' . $deposit . '</dd></div><div><dt>Changes</dt><dd>Two rounds at the sketch</dd></div></dl></section>
<section class="band paper zig"><div class="two"><div><h2>What You Get</h2>' . $li($c['get']) . '</div><div id="prices"><h2>Prices</h2><ul class="rates">' . $rates . '</ul><p>' . $c['note'] . '</p></div></div></section>
' . ($samples ? '<section class="band leaf wave"><h2>Some I’ve Made</h2><div class="samples">' . $samples . '</div>' . ($genre ? '<p><a class="more" href="/gallery/' . $genre . '">See more in the gallery</a></p>' : '') . '</section>' : '<section class="band leaf wave"><h2>See More</h2><p>' . count($bygenre[$genre]) . ' pieces are waiting in the <a href="/gallery/' . $genre . '">collage gallery</a>.</p></section>') . '
<section class="band sun zig"><div class="two"><div><h2>What To Send Me</h2>' . $li($c['send']) . '</div><div><h2>Questions</h2>' . faqs($c['faq']) . '<p><a class="more" href="/offerings/terms">Read The Full Terms</a></p></div></div></section>
<section class="band paper wave" id="book"><h2>Request Yours</h2><p>' . $status . '</p>' . artform($slug, $c) . '</section>']);
}

// Words and web offerings: split the page text into bands
function source($rel) {
    $t = file_get_contents(__DIR__ . "/pages/$rel.html");
    preg_match('/^<!-- (.*?) -->\n(.*)$/s', $t, $m);
    return [json_decode($m[1], true), $m[2]];
}
$band = ['paper zig', 'leaf wave', 'sun zig', 'paper wave', 'leaf zig', 'sun wave', 'paper zig', 'leaf wave'];
foreach ($services as $slug => [$name, $from, $line, $seo]) {
    [$m, $body] = source("offerings/$slug"); $path = "/offerings/$slug"; $trail = ['/offerings/' => 'Commissions', e($name)];
    preg_match('/<form.*?<\/form>/s', $body, $f);
    $form = preg_replace(['/<br\s*\/?>/', '/<label for="([^"]+)">(.*?)<\/label>\s*(<(input|select|textarea).*?(?:<\/select>|<\/textarea>|>))(?=\s*(?:<label|<input type="hidden"|<button))/s'], ['', '<div class="field">' . '<label for="$1">$2</label>$3</div>'], $f[0]);
    $form = preg_replace_callback('/<div class="field">(?=<label[^>]*>[^<]*<\/label><textarea)/', fn($x) => '<div class="field wide">', $form);
    $form = str_replace(['Type in this page’s name:*', '<button type="submit">Submit Your Inquiry!</button>'], ['Type this page’s title: ' . e($name) . '*', '<div class="wide"><button type="submit">Send My Request</button></div>'], $form);
    $rest = preg_replace('/<\/?section[^>]*>/', '', str_replace($f[0], '', $body));
    $parts = preg_split('/(?=<h2)/', $rest); $intro = array_shift($parts); $end = array_pop($parts);
    $h = ''; $i = 0;
    foreach (array_chunk($parts, 2) as $pair) $h .= '<section class="band ' . $band[$i++] . '"><div class="' . (count($pair) > 1 ? 'two' : 'prose') . '">' . implode('', array_map(fn($p) => "<div>$p</div>", $pair)) . '</div></section>' . "\n";
    page($path, ['title' => $seo, 'section' => 'Offerings', 'desc' => $m['desc'], 'modified' => $m['modified'], 'data' => [crumbdata($trail, $path), ['@type' => 'Service', 'name' => $seo, 'serviceType' => title($name), 'description' => title($m['desc']), 'areaServed' => 'Worldwide', 'provider' => ['@type' => 'Person', 'name' => 'Zachary Kai', 'url' => SITE . '/artist/']]],
    'body' => '<section class="hero plain sun">' . crumbs($trail) . '<h1>' . e($name) . '</h1><p class="lead">' . $line . '</p><p class="price">From ' . $from . '</p><p class="actions"><a class="button" href="#book">Start A Request</a></p></section>
<section class="band magenta wave"><div class="prose">' . $intro . '</div></section>
' . $h . '<section class="band ' . $band[$i] . '" id="book">' . $end . $form . '</section>']);
}

// Hand-written pages
foreach (['offerings/how-it-works' => ['/offerings/' => 'Commissions'], 'offerings/terms' => ['/offerings/' => 'Commissions'], 'artist/index' => [], 'artist/statement' => ['/artist/' => 'About'], 'artist/cv' => ['/artist/' => 'About'], 'catalog/tmf' => ['/catalog/' => 'Books &amp; Zines'], 'catalog/eods' => ['/catalog/' => 'Books &amp; Zines']] as $rel => $trail) {
    [$m, $body] = source("new/$rel"); $path = '/' . preg_replace('/index$/', '', $rel); $trail[] = $m['name'];
    $body = preg_replace_callback('/\{\{(\w+)(?: ([^}]*))?\}\}/', fn($x) => match ($x[1]) { 'crumbs' => crumbs($trail), 'steps' => $steps, 'status' => $status, 'pic' => pic(...explode('|', $x[2])), 'faqs' => faqs($m['faq'] ?? []), 'cards' => artcards($commissions) }, $body);
    $d = [crumbdata($trail, $path)];
    if (!empty($m['faq'])) $d[] = faqdata($m['faq']);
    if (!empty($m['schema'])) $d[] = $m['schema'] === 'person' ? $person + ['description' => title($m['desc'])] : $m['schema'];
    page($path, ['title' => $m['title'], 'desc' => $m['desc'], 'img' => $m['img'] ?? null, 'section' => explode('/', $rel)[0] === 'catalog' ? 'Books' : ucfirst(explode('/', $rel)[0]), 'data' => $d, 'body' => $body]);
}

// Book now
page('/book', ['title' => 'Book A Commission', 'section' => 'Offerings', 'desc' => 'Pick what you’d like, send a short request, and pay nothing until we’ve agreed on a plan.', 'data' => [crumbdata(['Book Now'], '/book')],
'body' => '<section class="hero plain sun">' . crumbs(['Book Now']) . '<h1>What Would You Like?</h1><p class="lead">Pick one. Each has its own short form.</p><p><strong>' . $status . '</strong></p></section><section class="band magenta wave"><h2>Art</h2><ul class="links">' . implode('', array_map(fn($s, $c) => '<li><a href="/offerings/' . $s . '#book">' . $c['title'] . '</a><span>From $' . $c['price'] . '. ' . $c['time'] . '.</span></li>', array_keys($commissions), $commissions)) . '</ul></section><section class="band paper zig"><h2>Words And Web</h2><ul class="links">' . implode('', array_map(fn($s, $c) => '<li><a href="/offerings/' . $s . '#book">' . e($c[0]) . '</a><span>From ' . $c[1] . '</span></li>', array_keys($services), $services)) . '</ul></section><section class="band leaf wave"><h2>None Of These?</h2><p>Email me at <a href="mailto:hi@zacharykai.net">hi@zacharykai.net</a> and tell me what you’re after. I like an odd request.</p></section>']);

// Gallery
page('/gallery/', ['title' => 'Art Gallery', 'section' => 'Gallery', 'desc' => 'The art of Zachary Kai: characters, portraits, abstracts, collage, drawing, fiber, cosplay, and photography.', 'data' => [crumbdata(['Gallery'], '/gallery/')],
'body' => '<section class="hero plain sun">' . crumbs(['Gallery']) . '<h1>The Gallery</h1><p class="lead">' . count($gallery) . ' pieces, sorted by what they are. Pick a door.</p></section><section class="band paper wave">' . tiles($genres, $bygenre) . '</section><section class="band magenta zig"><h2>Want One Of Your Own?</h2>' . artcards($commissions) . '</section>']);
foreach ($genres as $slug => [$name, $line, , $offer]) {
    $path = "/gallery/$slug"; $trail = ['/gallery/' => 'Gallery', e($name)]; $wall = ''; $n = 0;
    foreach ($bygenre[$slug] as $g) {
        $cap = trim(e(title($g['title'])) . ($g['medium'] ? ($g['title'] ? ', ' : '') . ($g['title'] ? strtolower($g['medium']) : $g['medium']) : ''));
        $wall .= '<figure><a href="/assets/imgs/gallery/' . $g['slug'] . '.webp">' . thumb($g, $n++ > 5) . '</a><figcaption>' . $cap . '</figcaption></figure>' . "\n";
    }
    $links = ''; foreach ($genres as $s => $v) $links .= '<a href="/gallery/' . $s . '"' . ($s === $slug ? ' aria-current="page"' : '') . '>' . e($v[0]) . '</a>';
    page($path, ['title' => "$name By Zachary Kai", 'section' => 'Gallery', 'desc' => "$line " . count($bygenre[$slug]) . ' pieces by Zachary Kai.', 'data' => [crumbdata($trail, $path), ['@type' => 'ImageGallery', 'name' => "$name By Zachary Kai", 'url' => SITE . $path, 'creator' => ['@type' => 'Person', 'name' => 'Zachary Kai'], 'copyrightNotice' => '© Zachary Kai']],
    'body' => '<section class="hero plain sun">' . crumbs($trail) . '<h1>' . e($name) . '</h1><p class="lead">' . $line . '</p><nav class="genres" aria-label="Genres">' . $links . '</nav></section><section class="band paper wave"><div class="wall">' . $wall . '</div></section>' . ($offer ? '<section class="band magenta zig"><h2>Want One Of Your Own?</h2><p>' . $commissions[$offer]['card'] . ' From $' . $commissions[$offer]['price'] . '.</p><p><a class="button" href="/offerings/' . $offer . '">See ' . $commissions[$offer]['title'] . '</a></p></section>' : '')]);
}

// Catalog
$zinetext = json_decode(file_get_contents(__DIR__ . '/data/zines.json'), true);
$stories = []; foreach ($catalog['stories'] as $s) $stories[$s] = source("catalog/$s");
$storylist = '<ul class="links">'; foreach ($stories as $s => [$m]) $storylist .= '<li><a href="/catalog/' . $s . '">' . $m['title'] . '</a><span>' . $m['desc'] . '</span></li>'; $storylist .= '</ul>';
$books = ''; foreach ($catalog['books'] as [$s, $t, $k, $d]) $books .= '<article class="book"><a href="/catalog/' . $s . '">' . pic("cover-$s", "Cover of $t") . '</a><div><h3><a href="/catalog/' . $s . '">' . $t . '</a></h3><p><strong>' . $k . '</strong></p><p>' . $d . '</p><a class="more" href="/catalog/' . $s . '">See ' . $t . '</a></div></article>';
page('/catalog/', ['title' => 'Books, Stories, And Zines', 'section' => 'Books', 'desc' => 'Everything Lunaseeker Press publishes: space fantasy books, free short stories, and handmade zines.', 'data' => [crumbdata(['Books &amp; Zines'], '/catalog/')],
'body' => '<section class="hero plain sun">' . crumbs(['Books &amp; Zines']) . '<h1>Books, Stories, And Zines</h1><p class="lead">Three shelves. Take your time.</p><nav class="genres" aria-label="Shelves"><a href="#books">Books</a><a href="#stories">Stories</a><a href="#zines">Zines</a></nav></section>
<section class="band paper wave" id="books"><h2>Books</h2><div class="two">' . $books . '</div></section>
<section class="band leaf zig" id="zines"><div class="head"><h2>Zines</h2><p>Folded, glued, scribbled on. From $2.</p></div>' . shelf($catalog['zines']) . '<p><a class="more" href="/catalog/zines">Where To Find The Zines</a></p></section>
<section class="band sun wave" id="stories"><div class="head"><h2>Stories</h2><p>Free to read, right here.</p></div>' . $storylist . '</section>']);
page('/catalog/stories', ['title' => 'Free Short Stories', 'section' => 'Stories', 'desc' => 'Free science fiction and space fantasy short stories by Zachary Kai.', 'body' => '<section class="hero plain sun">' . crumbs(['/catalog/' => 'Books &amp; Zines', 'Stories']) . '<h1>Stories</h1><p class="lead">Small ships, big skies, people finding each other. All free.</p></section><section class="band paper wave">' . $storylist . '</section>']);
page('/catalog/zines', ['title' => 'Zines', 'section' => 'Zines', 'desc' => 'Every Lunaseeker Press zine: handmade minis and a quarter-size fanzine, in print and as PDFs from $2.', 'body' => '<section class="hero plain sun">' . crumbs(['/catalog/' => 'Books &amp; Zines', 'Zines']) . '<h1>Zines</h1><p class="lead">Media recommendations, short essays, and one love letter to a band.</p></section><section class="band paper wave">' . shelf($catalog['zines']) . '</section><section class="band leaf zig"><div class="prose"><h2>Where To Find Them</h2><p>In print, from <a href="https://www.etsy.com/au/shop/ZineGangDistro?section_id=53310650" rel="noopener">Zine Gang Distro</a> online, and from <a href="https://stickyinstitute.com/" rel="noopener">Sticky Institute</a> and <a href="https://geelongzines.wordpress.com" rel="noopener">G:Zines</a> in Australia.</p><p>They’re also held by Glasgow Zine Library, National Library Of Australia, and State Library Victoria.</p></div></section><section class="band magenta wave"><h2>Want Your Own Zine Made?</h2><p>I lay out digital zines, and I make them by hand.</p><p><a class="button" href="/offerings/zines">See Zine-Making</a></p></section>']);
$zslugs = array_column($catalog['zines'], 0);

// Everything else, from build/pages
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/pages', FilesystemIterator::SKIP_DOTS));
$files = []; foreach ($it as $f) $files[] = substr($f->getPathname(), strlen(__DIR__ . '/pages/'), -5); sort($files);
foreach ($files as $rel) {
    if (preg_match('#^(new|offerings)/#', $rel)) continue;
    [$m, $body] = source($rel); $path = '/' . preg_replace('/index$/', '', $rel); $slug = basename($rel);
    $dir = explode('/', $rel)[0]; $trail = []; $section = 'Pages'; $after = ''; $data = [];
    $error = preg_match('/^(\d{3}|successful)$/', $rel);
    if ($dir === 'catalog') {
        $trail['/catalog/'] = 'Books &amp; Zines';
        if (in_array($slug, $zslugs)) {
            $trail['/catalog/zines'] = 'Zines'; $section = 'Zines'; $i = array_search($slug, $zslugs); $nx = $catalog['zines'][($i + 1) % count($zslugs)];
            $z = $zinetext[$slug];
            page($path, ['title' => $m['title'] . ' (Zine)', 'section' => $section, 'desc' => $m['desc'], 'date' => $m['date'], 'modified' => $m['modified'], 'img' => "cover-$slug", 'data' => [crumbdata([...$trail, $m['title']] , $path), ['@type' => 'CreativeWork', 'additionalType' => 'https://schema.org/Book', 'name' => title($m['title']), 'author' => ['@type' => 'Person', 'name' => 'Zachary Kai'], 'publisher' => ['@type' => 'Organization', 'name' => 'Lunaseeker Press'], 'description' => title($z[0])]],
            'body' => '<section class="hero sun"><div>' . crumbs([...$trail, $m['title']]) . '<h1>' . $m['title'] . '</h1><p class="lead">' . $z[0] . '</p><p><strong>' . $catalog['zines'][$i][2] . ' zine</strong>, ' . $z[1] . '. ' . $z[2] . '</p><p class="price">PDFs from $2</p></div><div class="pic">' . pic("cover-$slug", 'Cover of ' . $m['title'], false) . '</div></section><section class="band paper wave"><div class="prose">' . $body . '</div></section><section class="band magenta zig"><h2>Next On The Shelf</h2><p><a class="button" href="/catalog/' . $nx[0] . '">' . $nx[1] . '</a></p></section>']);
            continue;
        }
        $trail['/catalog/stories'] = 'Stories'; $section = 'Stories'; $k = array_search($slug, $catalog['stories']); $nx = $catalog['stories'][($k + 1) % count($catalog['stories'])];
        $after = '<section class="band magenta zig"><h2>Read Another</h2><p>' . $stories[$nx][0]['desc'] . '</p><p><a class="button" href="/catalog/' . $nx . '">' . $stories[$nx][0]['title'] . '</a></p></section>';
        $data[] = ['@type' => 'ShortStory', 'name' => title($m['title']), 'author' => ['@type' => 'Person', 'name' => 'Zachary Kai'], 'datePublished' => $m['date'], 'description' => title($m['desc']), 'isAccessibleForFree' => true];
    } elseif (str_contains($rel, '/')) { $section = ucfirst($dir); if ($slug !== 'index') $trail["/$dir/"] = $section; }
    $t2 = [...$trail, $m['title']]; if (!$error) $data[] = crumbdata($t2, $path);
    page($path, ['title' => $m['title'], 'desc' => $m['desc'] ?: $m['title'], 'date' => $error ? '' : $m['date'], 'modified' => $m['modified'], 'section' => $section, 'index' => !$error, 'data' => $data,
    'body' => '<section class="hero plain sun">' . ($error ? '' : crumbs($t2)) . '<h1>' . $m['title'] . '</h1>' . ($error || !$m['date'] ? '' : '<p class="dates">By <a href="/artist/">Zachary Kai</a>. Published ' . day($m['date']) . '.' . ($m['modified'] > $m['date'] ? ' Updated ' . day($m['modified']) . '.' : '') . '</p>') . '</section><section class="band paper wave"><div class="prose">' . $body . '</div></section>' . $after]);
}

// Tools: keep each script's own code, and wrap its page in the site's header and footer
foreach (glob(ROOT . '/tools/*.php') as $file) {
    $t = file_get_contents($file); $s = basename($file, '.php');
    if (!str_contains($t, '<!-- tool -->')) continue;
    [$code, $head] = explode('<!DOCTYPE', $t, 2);
    $body = explode('<!-- /tool -->', explode('<!-- tool -->', $head, 2)[1], 2)[0];
    $get = fn($re) => preg_match($re, $head, $m) ? html_entity_decode($m[1], ENT_QUOTES, 'UTF-8') : '';
    $name = str_replace(' | Lunaseeker Press', '', $get('/<title>(.*?)<\/title>/')); $date = $get('/name="date" content="(.*?)"/');
    $trail = ['/tools/' => 'Tools', e($name)];
    page("/tools/$s", ['title' => $name, 'desc' => $get('/name="description" content="(.*?)"/'), 'date' => $date, 'modified' => $get('/name="last-modified" content="(.*?)"/'), 'section' => 'Tools', 'file' => $file, 'data' => [crumbdata($trail, "/tools/$s")],
    'body' => '<section class="hero plain sun">' . crumbs($trail) . '<h1>' . e($name) . '</h1><p class="dates">By <a href="/artist/">Zachary Kai</a>.' . ($date ? ' Published ' . day($date) . '.' : '') . '</p></section><section class="band paper wave"><div class="prose tool"><!-- tool -->' . $body . '<!-- /tool --></div></section>']);
    file_put_contents($file, $code . file_get_contents($file));
}

// Sitemaps
$sections = []; foreach ($urls as $u => $v) $sections[$v['section']][$u] = $v; ksort($sections);
$h = ''; foreach ($sections as $s => $l) { $h .= '<h2 id="' . strtolower($s) . '">' . $s . '</h2><ul>'; foreach ($l as $u => $v) $h .= '<li><a href="' . $u . '">' . e($v['title']) . '</a></li>'; $h .= '</ul>'; }
page('/sitemap', ['title' => 'Sitemap', 'desc' => 'Every page on lunaseeker.com.', 'body' => '<section class="hero plain sun">' . crumbs(['Sitemap']) . '<h1>Sitemap</h1><p class="lead">Every page, in one place.</p></section><section class="band paper wave"><div class="prose">' . $h . '</div></section>']);
$x = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u => $v) $x .= '<url><loc>' . SITE . $u . '</loc>' . ($v['modified'] ? '<lastmod>' . $v['modified'] . '</lastmod>' : '') . "</url>\n";
file_put_contents(ROOT . '/sitemap.xml', $x . "</urlset>\n");
echo count($urls) . " pages in the sitemap.\n";
