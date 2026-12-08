<? include('./application/views/header.php'); ?>
                <link rel="stylesheet" href="<?=website_base_path('/public/css/news.css')?>">
<? foreach ($archived_news as $news) { ?>
                <div class="section news" id="<?=$news['id']?>">
                    <div class="header">
                        <div class="title" title="<?=$news['title']?>"><?=$news['title']?></div>
                        <div class="date"><?=date('d-m-y, h:i', $news['time'])?></div>
                    </div>
                    <div class="content">
                        <div class="author">
                            <div class="avatar" <?=$news['avatar'] && !NEWS_SPOTLIGHT_AVATAR ? 'style="--image: url(' . website_base_path('/public/img/avatar/' . $news['avatar'] . '.webp') . ');"' : 'style="--image: url(' . website_base_path('/public/img/avatar/spotlight.webp') . ');"'?>></div>
                            <div class="nickname" title="<?=$news['nickname']?>"><?=$news['nickname']?></div>
                        </div>
                        <div class="message"><?=bbcode_to_html($news['message'])?></div>
                    </div>
                </div>
<? } ?>
<? include('./application/views/footer.php'); ?>