<?php
declare(strict_types=1);

function svg(string $icon, ?int $size = 16, ?string $class = null): string {
    $file = is_file($icon) ? $icon : __DIR__.'/../assets/img/icons/'.$icon.'.svg';
    $content = is_file($file) ? trim(file_get_contents($file)) : $icon;

    preg_match('~<svg([^<>]*)>~', $content, $attributes);

    $size_attr = $size !== null ? ' width="'.$size.'" height="'.$size.'"' : '';
    $class_attr = $class !== null ? ' class="'.$class.'"' : '';
    $svg = preg_replace('~<svg([^<>]*)>~', '<svg'.($attributes[1] ?? '').$size_attr.$class_attr.'>', $content);
    $svg = preg_replace('/\s+/', ' ', $svg);

    return str_replace("\n", '', $svg);
}

function get_level(int $level): string {
    return match ($level) {
        1 => 'experienced',
        2 => 'basic-understanding',
    };
}

function inline_file(string $file): string {
    return file_get_contents(__DIR__.'/../assets/'.$file);
}

$skills = [
    'languages'  => [
        'php'    => ['title' => 'PHP', 'level' => 1],
        'sql'    => ['title' => 'SQL', 'level' => 1],
        'js'     => ['title' => 'JavaScript', 'level' => 2],
        'html'   => ['title' => 'HTML', 'level' => 1],
        'css'    => ['title' => 'CSS', 'level' => 1],
        'less'   => ['title' => 'LESS', 'level' => 1],
        'sass'   => ['title' => 'SASS', 'level' => 1],
        'java'   => ['title' => 'Java', 'level' => 2],
        'python' => ['title' => 'Python', 'level' => 2],
        'cpp'    => ['title' => 'C++', 'level' => 2],
    ],
    'frameworks' => [
        'tailwindcss' => ['title' => 'TailwindCSS', 'level' => 1],
        'bootstrap'   => ['title' => 'Bootstrap', 'level' => 1],
        'fomanticui'  => ['title' => 'FomanticUI', 'level' => 1],
        'alpinejs'    => ['title' => 'AlpineJS', 'level' => 2],
        'jquery'      => ['title' => 'jQuery', 'level' => 1],
        'twig'        => ['title' => 'Twig', 'level' => 1],
        'codeigniter' => ['title' => 'CodeIgniter', 'level' => 1],
        'laravel'     => ['title' => 'Laravel', 'level' => 2],
    ],
    'software'   => [
        'illustrator' => 'Adobe Illustrator',
        'photoshop'   => 'Adobe Photoshop',
        'xd'          => 'Adobe XD',
        'docker'      => 'Docker',
        'git'         => 'Git',
        'linux'       => 'Linux',
        'phpstorm'    => 'PHPStorm',
    ],
    'other'      => [
        'redis'     => 'Redis',
        'memcached' => 'Memcached',
        'npm'       => 'NPM',
        'phpunit'   => 'PHPUnit',
        'phpstan'   => 'PHPStan',
    ],
];

$open_source = [
    'phpCacheAdmin'           => 'Web GUI for managing Redis, Memcached, APCu, OPCache and Realpath with data management.',
    'elFinder-Material-Theme' => 'A theme for the elFinder web file manager inspired by Google Material design.',
    'Cache'                   => 'Simple cache for PHP with support for Redis, Memcached, APCu and Files.',
    'SVG-Avatar'              => 'Create a unique avatar for each user based on their name.',
    'PHP-UI-Kit'              => 'A toolkit for developing universal web interfaces with support for multiple CSS frameworks.',
    'phpMDocs'                => 'Simple but powerful Markdown documentation.',
];

?><!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Robert's personal website</title>
    <meta name="description" content="I am a Slovak web developer and contributor to various open-source projects.">
    <meta name="url" content="https://kelcak.com/">
    <meta name="keywords" content="Róbert,RobiNN,Kelčák,PHP,SQL,HTML,CSS,JS,Twig">
    <meta name="robots" content="index, follow">
    <meta property="og:url" content="https://kelcak.com">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Robert's personal website">
    <meta property="og:description" content="I am a Slovak web developer and contributor to various open-source projects.">
    <link rel="canonical" href="https://kelcak.com/">
    <link rel="shortcut icon" href="favicon.ico">
    <style><?php echo inline_file('css/styles.min.css'); ?></style>
</head>
<body class="bg-sky-50 text-sky-900">
<header class="[&>.header]:bg-white/75 [&>.header]:backdrop-blur-lg">
    <div class="fixed z-10 w-full md:bg-transparent bg-white/75" id="header">
        <div class="container px-4 mx-auto max-w-6xl">
            <div class="flex flex-wrap justify-between items-center lg:text-xl">
                <a class="inline-block py-3 hover:text-sky-700" href="/" aria-label="Link to this site">
                    <?php echo svg('logo', 24); ?>
                </a>
                <div class="flex gap-3 items-center py-3 md:order-last md:gap-0">
                    <a class="md:ml-2 hover:text-sky-700" href="https://github.com/RobiNN1" target="_blank">
                        <?php echo svg('github', 24); ?>
                        <span class="sr-only">GitHub</span>
                    </a>

                    <button class="md:hidden" id="toggle-menu" type="button">
                        <?php echo svg('menu', 24); ?>
                        <span class="sr-only">Toggle menu</span>
                    </button>
                </div>

                <div class="hidden w-full md:flex md:w-auto md:gap-2 [&>.active]:font-semibold order-last md:order-0" id="menu">
                    <?php
                    $links = [
                        'About',
                        'Skills',
                        'Open Source',
                        'Contact',
                    ];
                    foreach ($links as $link) {
                        $url = strtolower(str_replace(' ', '-', $link));
                        echo '<a class="block py-2 px-3 md:py-4 hover:font-semibold text-sky-900" href="#'.$url.'">'.$link.'</a>';
                    }
                    ?>
                </div>

            </div>
        </div>
    </div>
</header>

<div class="hidden fixed right-0 top-1/2 z-50 mr-3 -translate-y-1/2 md:block">
    <div class="relative flex flex-col gap-2 [&>.active]:bg-sky-900" id="page-indicators">
        <a class="relative w-4 h-4 rounded-full border-2 border-sky-900" aria-label="About" href="#about"></a>
        <a class="relative w-4 h-4 rounded-full border-2 border-sky-900" aria-label="Skills" href="#skills"></a>
        <a class="relative w-4 h-4 rounded-full border-2 border-sky-900" aria-label="Open Source" href="#open-source"></a>
        <a class="relative w-4 h-4 rounded-full border-2 border-sky-900" aria-label="Contact" href="#contact"></a>
    </div>
</div>

<section class="relative" id="about">
    <?php echo svg(__DIR__.'/../assets/img/triangle.svg', null, 'absolute top-0 right-0 w-64 sm:w-1/3 z-[-1]'); ?>
    <div class="flex justify-center items-center p-4 min-h-screen">
        <div class="text-5xl text-left sm:text-8xl">
            <div>Hey! I am</div>
            <h1 class="font-semibold">Róbert Kelčák</h1>
            <p class="text-2xl text-sky-700">
                I am a Slovak <?php echo svg(__DIR__.'/../assets/img/svk-flag.svg', 16, 'inline-block mb-0.5'); ?>
                web developer and contributor<br> to various open-source projects.
            </p>
        </div>
    </div>
</section>

<section class="flex flex-col justify-center items-center min-h-screen" id="skills">
    <h2 class="py-8 pt-14 text-5xl text-center md:text-7xl lg:pt-20">Skills & Tools</h2>
    <div class="container px-4 mx-auto max-w-6xl">
        <div class="inline-flex gap-2">
            <small class="flex gap-2 items-center"><span class="w-2 h-2 bg-green-500 rounded-full"></span> Experienced</small>
            <small class="flex gap-2 items-center"><span class="w-2 h-2 bg-yellow-500 rounded-full"></span> Basic understanding</small>
        </div>

        <div class="mb-3 text-2xl">Languages</div>
        <div class="space-y-3">
            <?php foreach ($skills['languages'] as $language => $lang) {
                echo '<div class="inline-flex relative gap-2 items-center py-1 px-3 mr-3 text-base rounded-md transition-all duration-300 hover:scale-110 text-sky-800 bg-sky-200 '.get_level($lang['level']).'">'.svg('languages/'.$language).' '.$lang['title'].'</div>';
            } ?>
        </div>
        <div class="mt-5 mb-3 text-2xl">Frameworks / libraries</div>
        <div class="space-y-3">
            <?php foreach ($skills['frameworks'] as $framework => $fw) {
                echo '<div class="inline-flex relative gap-2 items-center py-1 px-3 mr-3 text-base rounded-md transition-all duration-300 hover:scale-110 text-sky-800 bg-sky-200 '.get_level($fw['level']).'">'.svg('frameworks-libraries/'.$framework).' '.$fw['title'].'</div>';
            } ?>
        </div>
        <div class="mt-5 mb-3 text-2xl">Software</div>
        <div class="space-y-3">
            <?php foreach ($skills['software'] as $software => $s_title) {
                echo '<div class="inline-flex gap-2 items-center py-1 px-3 mr-3 text-base rounded-md transition-all duration-300 hover:scale-110 text-sky-800 bg-sky-200">'.svg('software/'.$software).' '.$s_title.'</div>';
            } ?>
        </div>
        <div class="mt-5 mb-3 text-2xl">Other</div>
        <div class="space-y-3">
            <?php foreach ($skills['other'] as $other => $o_title) {
                echo '<div class="inline-flex gap-2 items-center py-1 px-3 mr-3 text-base rounded-md transition-all duration-300 hover:scale-110 text-sky-800 bg-sky-200">'.svg('other/'.$other).' '.$o_title.'</div>';
            } ?>
        </div>
    </div>
</section>

<section class="flex flex-col justify-center items-center pb-5 min-h-screen" id="open-source">
    <h2 class="py-8 pt-14 text-5xl text-center md:text-7xl lg:pt-20">Open Source</h2>
    <div class="container px-4 mx-auto max-w-6xl">
        <p class="mb-3 text-center">
            I often contribute to the open-source community.<br>
            And I've translated many projects and even mobile applications into Slovak (Czech too) as well.
        </p>
        <p class="mb-3 text-lg font-semibold">Some of the open-source projects I've worked on:</p>
        <div class="md:grid md:grid-cols-3 md:gap-6">
            <?php foreach ($open_source as $title => $description) {
                $link = 'https://github.com/RobiNN1/'.$title;

                echo '<a class="flex flex-col justify-between p-4 mb-3 bg-white rounded-lg shadow-lg transition-colors md:mb-0 hover:bg-sky-100" href="'.$link.'" target="_blank">
                    <div>
                        <spam class="block mb-3 text-lg font-semibold">'.$title.'</spam>
                        <p class="text-sm">'.$description.'</p>
                    </div>
                </a>';
            } ?>
        </div>
        <div class="flex justify-end mt-5 mb-3">
            <a class="flex gap-2 items-center hover:text-sky-700" href="https://github.com/RobiNN1" target="_blank" aria-label="See more link">
                See more <?php echo svg('more', 16, '-mb-0.5'); ?>
            </a>
        </div>
        <div class="items-center md:flex md:gap-2">
            <p class="mb-0">If any of my open-source projects have helped you, consider sponsoring me: </p>
            <a class="flex gap-2 items-center px-4 h-8 text-sm font-semibold rounded-md border border-gray-300 bg-slate-50 text-slate-700 hover:bg-slate-100" href="https://www.paypal.me/robertkelcak">
                <?php echo svg('paypal', 16, '-mb-0.5'); ?>
                paypal.me/robertkelcak
            </a>
        </div>
    </div>
</section>

<section class="flex flex-col justify-center items-center pb-5 min-h-screen" id="contact">
    <h2 class="py-8 pt-14 text-5xl text-center md:text-7xl lg:pt-20">Get In Touch</h2>
    <div class="container px-4 mx-auto max-w-6xl">
        <?php echo svg(__DIR__.'/../assets/img/email.svg', null, 'md:w-1/3 mt-8 mx-auto'); ?>
        <script>
            let user = 'robo', domain = 'kelcak.com';
            document.getElementById('email').innerHTML = '<a href="mailto:' + user + '@' + domain + '">' + user + '@' + domain + '</a>';
        </script>
    </div>
</section>

<footer class="p-10 text-center">
    <p>
        &copy; <span id="year"></span>
        <script>document.getElementById('year').innerText = String(new Date().getFullYear());</script>
        <a class="font-semibold" href="https://kelcak.com">Kelcak.com</a>. All Rights Reserved.
    </p>
    <p>Discord: <span class="font-semibold">therobert1</span></p>
</footer>
<script><?php echo inline_file('js/scripts.min.js'); ?></script>
</body>
</html>
