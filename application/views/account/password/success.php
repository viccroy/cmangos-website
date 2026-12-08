<? include('./application/views/header.php'); ?>
                <link rel="stylesheet" href="<?=website_base_path('/public/css/account.css')?>">
                <div class="section password">
                    <div class="header"><?=$subtitle?></div>
                    <div class="content">
                        <div class="info">
                            <p>“I've spoken with the gnomes, and they've successfully scribed your new credentials!”</p>
                            <p>“You should definitely visit the <a href="<?=website_base_path('/account/login')?>">login</a> page again.”</p>
                        </div>
                        <div class="orc"></div>
                    </div>
                </div>
<? include('./application/views/footer.php'); ?>