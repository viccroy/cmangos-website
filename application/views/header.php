<!doctype html>
<html lang="en">
    <head>
        <title><?=WEBSITE_TITLE?></title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <link rel="icon" href="<?=website_base_path('/favicon.ico')?>">
        <link rel="stylesheet" href="<?=website_base_path('/public/css/style.css')?>">
        <script>window.WEBSITE_BASE_PATH = <?=json_encode(rtrim(website_base_path(''), '/'))?>;</script>
        <script type="text/javascript" src="<?=website_base_path('/public/js/jquery-3.5.1.min.js')?>"></script>
        <script type="text/javascript" src="<?=website_base_path('/public/js/theme.js')?>"></script>
        <script type="text/javascript" src="<?=website_base_path('/public/js/tooltip.js')?>"></script>
    </head>
    <body>
        <div class="header"></div>
        <div class="body">
            <div class="menu">
                <div class="button" id="m1">
                    <div class="text">NEWS</div>
                    <div class="icon news"></div>
                    <div class="status"></div>
                    <div class="sub-menu">
                        <a href="<?=website_base_path('/news/latest')?>" class="item">Latest</a>
                        <a href="<?=website_base_path('/news/archived')?>" class="item">Archived</a>
                    </div>
                </div>
                <div class="button" id="m2">
                    <div class="text">ACCOUNT</div>
                    <div class="icon account"></div>
                    <div class="status"></div>
                    <div class="sub-menu">
<? if ($authenticated) { ?>
                        <a href="<?=website_base_path('/account/manage')?>" class="item">Manage</a>
                        <a id="logout" href="<?=website_base_path('/account/logout')?>" class="item">Logout</a>
<? } else { ?>
                        <!-- <a href="<?=website_base_path('/account/create')?>" class="item">Create</a> -->
                        <a href="<?=website_base_path('/account/login')?>" class="item">Login</a>
                        <!-- <a href="<?=website_base_path('/account/recover')?>" class="item">Recover</a> -->
<? } ?>
                    </div>
                </div>
                <div class="button" id="m3">
                    <div class="text">GUIDE</div>
                    <div class="icon guide"></div>
                    <div class="status"></div>
                    <div class="sub-menu">
                        <a href="<?=website_base_path('/guide/races')?>" class="item">Races</a>
                        <a href="<?=website_base_path('/guide/classes')?>" class="item">Classes</a>
                        <a href="<?=website_base_path('/guide/professions')?>" class="item">Professions</a>
                        <a href="<?=website_base_path('/guide/factions')?>" class="item">Factions</a>
                        <a href="<?=website_base_path('/guide/locations')?>" class="item">Locations</a>
                        <a href="<?=website_base_path('/guide/dungeons')?>" class="item">Dungeons</a>
                        <a href="<?=website_base_path('/guide/instances')?>" class="item">Instances</a>
                    </div>
                </div>
                <div class="button" id="m4">
                    <div class="text">STORY</div>
                    <div class="icon story"></div>
                    <div class="status"></div>
                    <div class="sub-menu">
                        <a href="<?=website_base_path('/story/history')?>" class="item">History</a>
                        <a href="<?=website_base_path('/story/lore')?>" class="item">Lore</a>
                    </div>
                </div>
                <div class="button" id="m5">
                    <div class="text">REALMS</div>
                    <div class="icon realms"></div>
                    <div class="status"></div>
                    <div class="sub-menu">
                        <a href="<?=website_base_path('/realms/status')?>" class="item">Status</a>
                        <a href="<?=website_base_path('/realms/players')?>" class="item">Players</a>
                        <a href="<?=website_base_path('/realms/statistics')?>" class="item">Statistics</a>
                        <a href="<?=website_base_path('/realms/guilds')?>" class="item">Guilds</a>
                        <a href="<?=website_base_path('/realms/honor')?>" class="item">Honor</a>
                        <a href="<?=website_base_path('/realms/arena')?>" class="item">Arena</a>
                        <a href="<?=website_base_path('/realms/battlegrounds')?>" class="item">Battlegrounds</a>
                    </div>
                </div>
            </div>
            <div class="page">
                <div onclick="change_theme()" class="title"><?=WEBSITE_TITLE . ' • ' . $title?></div>
                <div class="banner" style="--banner: url(<?=website_base_path($banner)?>);"></div>
