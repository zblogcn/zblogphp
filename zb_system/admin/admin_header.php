<?php if (!defined('ZBP_PATH')) {
    exit('Access denied');
}
if ($zbp->option['ZC_ADDITIONAL_SECURITY']) {
    header('X-Frame-Options: SAMEORIGIN?');
    header('X-XSS-Protection: 1; mode=block');
    header('Content-Security-Policy: ' . GetBackendCSPHeader());
    if ($zbp->isHttps) {
        header('Upgrade-Insecure-Requests: 1');
    }
}
?><!doctype html>
<html lang="<?php echo $lang['lang_bcp47']; ?>">
<head>
<meta charset="utf-8" />
<meta http-equiv="X-UA-Compatible" content="ie=edge" />
<meta name="generator" content="Z-BlogPHP <?php echo ZC_VERSION_DISPLAY; ?>" />
<meta name="robots" content="none" />
<meta name="renderer" content="webkit" />
<meta name="viewport" content="width=device-width,viewport-fit=cover" />
<meta name="csrfToken" content="<?php echo $zbp->GetCSRFToken(); ?>" />
<meta name="csrfExpiration" content="<?php echo $zbp->csrfExpiration; ?>" />
<meta name="color-scheme" content="light dark" />
<title><?php echo $blogname . ' - ' . $blogtitle; ?></title>
<script>
/* 主题（亮/暗）在首帧前落地，避免闪白。与 basecoat 的 theme API 共用 themeMode 键。 */
(function () {
  try {
    var mode = localStorage.getItem('themeMode');
    var dark = mode ? mode === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
    if (dark) { document.documentElement.classList.add('dark'); }
  } catch (e) {}
})();
</script>
<link href="<?php echo $bloghost; ?>zb_system/css/admin-modern.css?v=<?php echo filemtime(ZBP_PATH . 'zb_system/css/admin-modern.css'); ?>" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="<?php echo $bloghost; ?>zb_system/css/jquery-ui.custom.css?v=<?php echo $blogversion; ?>"/>
<link rel="stylesheet" type="text/css" href="<?php echo $bloghost; ?>zb_system/image/icon/icon.css?v=<?php echo $blogversion; ?>"/>
<script src="<?php echo $bloghost; ?>zb_system/script/jquery-latest.min.js?v=<?php echo $blogversion; ?>"></script>
<script src="<?php echo $bloghost; ?>zb_system/script/zblogphp.js?v=<?php echo $blogversion; ?>"></script>
<script src="<?php echo $bloghost; ?>zb_system/script/c_admin_js_add.php?hash=<?php echo $zbp->admin_js_hash; ?>&v=<?php echo $blogversion; ?>"></script>
<script src="<?php echo $bloghost; ?>zb_system/script/jquery-ui.custom.min.js?v=<?php echo $blogversion; ?>"></script>
<!-- Basecoat 组件脚本（核心注册表必须最先加载；顺序由 defer 保证） -->
<script src="<?php echo $bloghost; ?>zb_system/script/basecoat/basecoat.min.js?v=<?php echo $blogversion; ?>" defer></script>
<script src="<?php echo $bloghost; ?>zb_system/script/basecoat/sidebar.min.js?v=<?php echo $blogversion; ?>" defer></script>
<script src="<?php echo $bloghost; ?>zb_system/script/basecoat/dropdown-menu.min.js?v=<?php echo $blogversion; ?>" defer></script>
<script src="<?php echo $bloghost; ?>zb_system/script/basecoat/tabs.min.js?v=<?php echo $blogversion; ?>" defer></script>
<script src="<?php echo $bloghost; ?>zb_system/script/basecoat/popover.min.js?v=<?php echo $blogversion; ?>" defer></script>
<script src="<?php echo $bloghost; ?>zb_system/script/basecoat/toast.min.js?v=<?php echo $blogversion; ?>" defer></script>
<script src="<?php echo $bloghost; ?>zb_system/script/basecoat/accordion.min.js?v=<?php echo $blogversion; ?>" defer></script>
<script src="<?php echo $bloghost; ?>zb_system/script/admin-modern.js?v=<?php echo $blogversion; ?>" defer></script>
<script>if (!window.bloghost && window.confirm("<?php echo $lang['msg']['error_load_js']; ?>")) window.open('<?php echo str_replace('{%message%}', '', str_replace('{%id%}', 89, $lang['offical_urls']['more_help'])); ?>');</script>
<?php
HookFilterPlugin('Filter_Plugin_Admin_Header');