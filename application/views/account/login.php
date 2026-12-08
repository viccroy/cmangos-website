<? include('./application/views/header.php'); ?>
                <link rel="stylesheet" href="<?=website_base_path('/public/css/account.css')?>">
                <div class="section login">
                    <div class="header"><?=$subtitle?></div>
                    <form method='post'>
                        <div class="input<?=strlen($errors['username']) ? " error" : ""?>">
                            <div class="element">
                                <label for="username">Username</label>
                                <input type='text' id="username" name='username' maxlength='16' value='<?=$values['username']?>' autocorrect='off' autocapitalize='off'>
                            </div>
                            <div class="info">Between 4-16 alphanumeric characters.<br/>Allowed characters: . _</div>
                            <div class="warning"><?=$errors['username']?></div>
                        </div>
                        <div class="input<?=strlen($errors['password']) ? " error" : ""?>">
                            <div class="element">
                                <label for="password">Password</label>
                                <input type='password' id="password" name='password' maxlength='16' value='<?=$values['password']?>' autocorrect='off' autocapitalize='off'>
                            </div>
                            <div class="info">Between 4-16 alphanumeric characters.<br/>Allowed characters: . ! @ # $ % ^ & * _ - +</div>
                            <div class="warning"><?=$errors['password']?></div>
                        </div>
                        <div class="input<?=strlen($errors['captcha']) ? " error" : ""?>">
                            <div class="element">
                                <label for="captcha">Captcha</label>
                                <input type='text' id="captcha" name='captcha' maxlength='6' value='<?=$values['captcha']?>' autocorrect='off' autocapitalize='off'>
                            </div>
                            <div class="captcha"><img src="<?=website_base_path('/account/captcha')?>" draggable="false"/></div>
                        </div>
<? if ($errors['mfa']) { ?>
                        <div class="input<?=strlen($errors['code']) ? " error" : ""?>">
                            <div class="element">
                                <label for="code">OTP / RECOVERY KEY</label>
                                <input type='text' id="code" name='code' maxlength='<?=OTP_TOKEN_LENGTH?>' value='' autocorrect='off' autocapitalize='off' autofocus>
                            </div>
                            <div class="info">Exactly <?=OTP_TOKEN_LENGTH?> numeric / alphanumeric characters.</div>
                            <div class="warning"><?=$errors['code']?></div>
                        </div>
<? } ?>
                        <div class="input">
                            <div class="button">
                                <input type='submit' value='Login'/>
                            </div>
                        </div>
                    </form>
                </div>
<? include('./application/views/footer.php'); ?>