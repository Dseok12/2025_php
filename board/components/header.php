<?php
$menu = [
    '홈' => '/board/main.php',
    '레퍼런스' => '/board/pages/refer.php',
    '게시물' => '/board/pages/about.php',
    '문의' => '/board/pages/contact.php'
];
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<header class="header">
    <nav class="header-nav">
        <ul class="header-menu">
            <?php foreach ($menu as $name => $url): ?>
                <li class="header-menu__list <?php if ($currentPage == basename($url)) echo 'active'; ?>">
                    <a href="<?= $url ?>" class="header-menu__list--link"><?= $name ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
