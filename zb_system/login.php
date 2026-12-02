<?php

/**
 * Z-Blog with PHP.
 *
 * @author Z-BlogPHP Team
 */

require 'function/c_system_base.php';

$zbp->Load();
if ($zbp->CheckRights('admin')) {
    Redirect302('cmd.php?act=admin');
}
?><!DOCTYPE HTML>
<html lang="<?php echo $lang['lang_bcp47']; ?>">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="robots" content="none" />
    <meta name="viewport" content="width=device-width,viewport-fit=cover" />
    <meta name="generator" content="<?php echo $option['ZC_BLOG_PRODUCT_FULL']; ?>" />
    <meta name="renderer" content="webkit" />
    <link rel="stylesheet" href="css/admin-modern.css?v=<?php echo filemtime(ZBP_PATH . "zb_system/css/admin-modern.css"); ?>" type="text/css" media="screen" />
    <script src="script/jquery-latest.min.js?<?php echo $blogversion; ?>"></script>
    <script src="script/zblogphp.js?<?php echo $blogversion; ?>"></script>
    <script src="script/md5.js?<?php echo $blogversion; ?>"></script>
    <script src="script/c_admin_js_add.php?hash=<?php echo $zbp->html_js_hash; ?>&<?php echo $blogversion; ?>"></script>
    <title><?php echo $blogname . '-' . $lang['msg']['login']; ?></title>
<?php
HookFilterPlugin('Filter_Plugin_Login_Header');
?>
</head>
<body class="body-login">
<div class="bg"></div>
<div id="wrapper">
  <div class="logo"><img src="image/admin/none.gif" title="<?php echo htmlspecialchars($blogname); ?>" alt="<?php echo htmlspecialchars($blogname); ?>"/></div>
  <div class="login">
    <form method="post" action="#">
    <input type="hidden" name="csrfToken" value="<?php echo $zbp->GetCSRFToken('login', 'minute'); ?>">
    <div class="space-y-5">
      <div>
        <label for="edtUserName" class="mb-1.5 block text-sm font-medium text-admin-text"><?php echo $lang['msg']['username']; ?></label>
        <input type="text" id="edtUserName" name="edtUserName" size="20" value="<?php echo GetVars('username', 'COOKIE'); ?>" tabindex="1" class="w-full rounded-admin border border-admin-border bg-admin-bg/50 px-3.5 py-2.5 text-sm text-admin-text transition-colors focus:border-admin-primary focus:bg-admin-surface focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
      </div>
      <div>
        <label for="edtPassWord" class="mb-1.5 block text-sm font-medium text-admin-text"><?php echo $lang['msg']['password']; ?></label>
        <input type="password" id="edtPassWord" name="edtPassWord" size="20" tabindex="2" class="w-full rounded-admin border border-admin-border bg-admin-bg/50 px-3.5 py-2.5 text-sm text-admin-text transition-colors focus:border-admin-primary focus:bg-admin-surface focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
      </div>

      <?php if ($zbp->option['ZC_LOGIN_VERIFY_ENABLE']) : ?>
      <div>
        <label for="edtValidcode" class="mb-1.5 block text-sm font-medium text-admin-text"><?php echo $lang['msg']['validcode']; ?></label>
        <div class="flex items-center gap-3">
          <input type="text" maxlength="<?php echo $zbp->option['ZC_VERIFYCODE_LENGTH']; ?>" id="edtValidcode" name="verify" size="20" tabindex="10" class="min-w-0 flex-1 rounded-admin border border-admin-border bg-admin-bg/50 px-3.5 py-2.5 text-sm text-admin-text transition-colors focus:border-admin-primary focus:bg-admin-surface focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
          <img src="script/c_validcode.php?id=login&time=m" onClick="javascript:this.src='<?php echo $zbp->host; ?>zb_system/script/c_validcode.php?id=login&time=m&tm='+Math.random();" alt="validcode" class="h-9 w-[90px] shrink-0 cursor-pointer rounded-admin border border-admin-border" />
        </div>
      </div>
      <?php endif; ?>

      <div class="flex items-center justify-between pt-1">
        <span class="flex items-center gap-2">
          <input type="checkbox" name="chkRemember" id="chkRemember" tabindex="98" class="checkbox" />
          <label for="chkRemember" class="text-sm text-admin-muted"><?php echo $lang['msg']['stay_signed_in']; ?></label>
        </span>
      </div>
      <input id="btnPost" name="btnPost" type="submit" value="<?php echo $lang['msg']['login']; ?>" tabindex="99" class="w-full cursor-pointer rounded-admin bg-admin-primary px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-admin-primary/90 focus:outline-none focus:ring-2 focus:ring-admin-primary/30" />
    </div>
    <input type="hidden" name="username" id="username" value="" />
    <input type="hidden" name="password" id="password" value="" />
    <input type="hidden" name="savedate" id="savedate" value="1" />
    </form>
  </div>
</div>
<script>
$("#btnPost").click(function(){

    var strUserName=$("#edtUserName").val();
    var strPassWord=$("#edtPassWord").val();
    var strSaveDate=$("#savedate").val()

    if (strUserName=== "" || strPassWord === ""){
        alert("<?php echo $lang['error']['66']; ?>");
        return false;
    }

    <?php if ($zbp->option['ZC_LOGIN_VERIFY_ENABLE']) : ?>
    if ($("#edtValidcode").val() === ""){
        alert("<?php echo $lang['error']['66']; ?>");
        return false;
    }
    <?php endif; ?>
    $("form").attr("action","cmd.php?act=verify");
    $("#edtUserName").val("");
    $("#edtPassWord").val("");
    $("#username").val(strUserName);
    $("#password").val(MD5(strPassWord));
    $("#savedate").val(strSaveDate);
})

$("#chkRemember").click(function(){
    $("#savedate").attr("value", $("#chkRemember").prop("checked") == true ? 30 : 1);
})

</script>
</body>
</html>
<?php
RunTime();

