<?php
declare(strict_types=1);

$pages = [
    'index.php',
];

foreach ($pages as $page) {
    $output_file = str_replace('.php', '.html', $page);

    ob_start();
    require __DIR__.'/'.$page;
    $html = ob_get_clean();

    $html = preg_replace('/\s+/', ' ', $html);
    $html = preg_replace('/<!--(?!\[if).*?-->/', '', $html);

    if (file_put_contents(__DIR__.'/../'.$output_file, $html) !== false) {
        echo "Generated: $output_file\n";
    } else {
        echo "ERROR generating: $output_file\n";
        exit(1);
    }
}
