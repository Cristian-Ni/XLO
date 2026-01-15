<html lang="ro">
    <head>
        <title><?= $page_title ?></title>
        <meta name="description" content="<?= $page_desc ?>" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Open+Sans:ital,wght@0,300;0,400;0,700;0,800;1,300;1,400&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="/css/main.css" type="text/css" media="all">
    </head>

    <body>
        
        <div class="wrapper">
            <header>
                <div class="logo"><a href="#">XLO</a></div>
                <nav>
                    <ul>
                        <?php if(is_logged_in() == true): ?>
                            <li><a href="/dashboard">Contul meu</a></li>
                            <li><a href="/logout">Ieșire din cont</a></li>
                        <?php else: ?>
                            <li><a href="/cont-nou">Crează-ți un cont nou</a></li>
                            <li><a href="/login">Log in</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </header>

            <main>

            