<?php
// Art commissions: one entry per landing page. Prices are "from" prices in USD.

$postage = ['Can You Post It Overseas?', 'Yes, anywhere the post goes. Letter post is the cheaper option. Tracked post costs more, and I’ll quote both before you pay.'];
$people = ['Can You Draw A Real Person?', 'Yes, as long as they’ve agreed to it. That includes you!'];
$rights = ['Can I Use It Commercially?', 'The price covers personal use: your walls, your profile, your character page. Commercial use doubles the price, so tell me up front.'];
$rush = ['Can You Do It Faster?', 'Sometimes. If I have room, a rush adds 50% to the price. Ask, and I’ll be honest.'];

return [
    'clone-oc-sheets' => [
        'title' => 'Clone OC Sheets', 'name' => 'Clone OC Sheet', 'price' => 70, 'time' => 'About four weeks', 'medium' => 'Digital',
        'seo' => 'Clone Trooper OC Sheet Commissions',
        'desc' => 'Commission a character sheet for your clone trooper OC: full armor, helmet, and character notes, drawn by hand. From $70 USD.',
        'card' => 'Your clone trooper, in full painted armor, with their helmet and their story beside them.',
        'lead' => 'You know their number, their nickname, and what they paint on their armor. Let’s get them on the page.',
        'img' => 'oc-nishant', 'alt' => 'Character sheet for ARC Trooper Nishant: a clone trooper in blue and yellow armor, his helmet, and handwritten notes',
        'samples' => [['oc-mesuumika', 'Character sheet for ARC Trooper Mesuumika, with armor, helmet, and notes'], ['oc-alyan', 'Character sheet for ARC Trooper Alyan, with armor, helmet, and notes'], ['oc-nico', 'Character sheet for Captain Nico, with armor, helmet, and notes'], ['oc-quinn', 'Character sheet for Padawan Quinn Carell, with notes'], ['oc-zaarla', 'Character sheet for Jedi Knight Zaarla Tizeen, with notes']],
        'get' => ['A full figure in armor, painted to your markings', 'Their helmet, drawn on its own', 'Their name, era, and up to eight short notes', 'A 2000 × 2000 pixel file, ready to share'],
        'prices' => [['Sheet on my standard pose', 70], ['Sheet with a redrawn pose or body', 115]],
        'note' => 'The samples share one base pose. If your clone needs their own stance, build, or gear, choose the redrawn version.',
        'send' => ['Their name, rank, and era', 'Armor colors and markings, with sketches or screenshots if you have them', 'Hair, scars, tattoos, and anything else that makes them them', 'The notes you’d like written beside them'],
        'faq' => [['Can You Draw A Jedi Or Another Character?', 'Yes. Padawan Quinn and Knight Zaarla are both mine. Tell me who you have in mind.'], ['Is This Official?', 'No. This is unofficial fan art, not made with or endorsed by Lucasfilm or Disney. It’s for personal use only: no logos, no film stills, no resale.'], $rush],
        'options' => ['Standard pose ($70)', 'Redrawn pose or body ($115)'], 'post' => false,
    ],
    'headshots' => [
        'title' => 'Digital Headshots', 'name' => 'Digital Headshot', 'price' => 25, 'time' => 'About two weeks', 'medium' => 'Digital',
        'seo' => 'Digital Headshot Portrait Commissions',
        'desc' => 'Commission a digital headshot of yourself or your character, in full color or black-and-white sketch. From $25 USD.',
        'card' => 'You or your character, in full color or black-and-white sketch.',
        'lead' => 'A face worth looking at twice. Yours, a friend’s, or someone you made up.',
        'img' => 'head-rayla', 'alt' => 'Full-color headshot of Rayla, a white-haired elf with horns, against a violet background',
        'samples' => [['head-braid', 'Black-and-white sketch of a person with a long braid'], ['head-sabine', 'Full-color headshot of Sabine Wren'], ['head-wisdom', 'Black-and-white sketch portrait titled Wisdom'], ['head-sad', 'Black-and-white sketch portrait titled Sad Eyes'], ['head-cobb', 'Full-color portrait of Cobb Vanth']],
        'get' => ['A head-and-shoulders portrait', 'Full-color line art or a black-and-white sketch', 'A simple textured background', 'A high-resolution file for screens and small prints'],
        'prices' => [['Black-and-white sketch', 25], ['Full-color line art', 38]],
        'note' => 'Each extra person adds 75% of the price.',
        'send' => ['Two or three clear photos, or references for your character', 'The style you’d like', 'Colors or a mood for the background', 'Anything I should be careful to get right'],
        'faq' => [$people, $rights, $rush],
        'options' => ['Black-and-white sketch ($25)', 'Full-color line art ($38)'], 'post' => false,
    ],
    'collage-art' => [
        'title' => 'Collage Art', 'name' => 'Collage', 'price' => 50, 'time' => 'About four weeks', 'medium' => 'Collage',
        'seo' => 'Custom Collage Art Commissions',
        'desc' => 'Commission an original handmade collage in cut paper, ink, and found text, posted worldwide. From $50 USD.',
        'card' => 'Cut paper, ink, and found text, layered into a one-off original.',
        'lead' => 'A place you miss. A year you survived. A person you love. I’ll build it from paper, and there will only ever be one.',
        'img' => 'collage-mildura', 'alt' => 'Collage of a winding teal river through leaves, flowers, and a photograph of a bird',
        'samples' => [],
        'get' => ['One original, made by hand', 'Printed images, drawn pattern, and found text', 'My signature on the front', 'A digital photo of the finished piece'],
        'prices' => [['A5, about 6 × 8 inches', 50], ['A4, about 8 × 12 inches', 85]],
        'note' => 'Postage is extra. Letter post is cheaper, and tracked post costs more.',
        'send' => ['What the piece is about, in a sentence or a page', 'Colors you love, and any you can’t stand', 'Words, places, plants, or animals to include', 'Paper scraps of your own, if you’d like to post some'],
        'faq' => [$postage, ['Will I See It First?', 'You’ll see a rough layout before I glue anything down. That’s the time to move things. Glue is forever.'], $rights],
        'options' => ['A5 ($50)', 'A4 ($85)'], 'post' => true,
    ],
    'abstract-art' => [
        'title' => 'Abstract Art', 'name' => 'Abstract', 'price' => 30, 'time' => 'About four weeks', 'medium' => 'Marker or digital',
        'seo' => 'Custom Abstract Art Commissions',
        'desc' => 'Commission bright, pattern-packed abstract art: an original in marker and ink, or a digital piece. From $30 USD.',
        'card' => 'Bright, pattern-packed pieces on paper, or made digitally.',
        'lead' => 'Zigzags, waves, stripes, and far too many colors. Tell me the feeling, and I’ll find the pattern.',
        'img' => 'abstract-river', 'alt' => 'Abstract marker drawing: a teal zigzag frame around orange waves and red strokes',
        'samples' => [['abstract-green', 'Abstract marker drawing with a green scalloped border'], ['abstract-glass', 'Marker drawing of colored triangles divided by black lines'], ['abstract-zig', 'Pen drawing of a dark blue zigzag over green hatching']],
        'get' => ['An original in marker and ink, or a digital piece', 'Colors chosen with you', 'My signature', 'A high-resolution file, whichever you choose'],
        'prices' => [['Digital', 30], ['A5 original', 35], ['A4 original', 65]],
        'note' => 'Postage for originals is extra. Letter post is cheaper, and tracked post costs more.',
        'send' => ['A feeling, a song, or a memory to start from', 'Colors you’d like', 'Where it will live, so it suits the room', 'Any pieces in the gallery you keep going back to'],
        'faq' => [$postage, ['What If I Don’t Know What I Want?', 'That’s fine. Point at two or three pieces you like, and I’ll take it from there.'], $rights],
        'options' => ['Digital ($30)', 'A5 original ($35)', 'A4 original ($65)'], 'post' => true,
    ],
];
