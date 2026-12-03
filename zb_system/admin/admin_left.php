<?php if (!defined('ZBP_PATH')) {
    exit('Access denied');
} ?>
<!-- 左侧导航：Basecoat .sidebar 组件。宽屏（>=768px）常驻，窄屏为 off-canvas 抽屉，
     遮罩由 aside 自身承担，行为全部由 zb_system/script/basecoat/sidebar.js 驱动。 -->
<aside id="adminSidebar" class="sidebar left" data-side="left" aria-hidden="false">
  <nav aria-label="<?php echo $lang['msg']['admin']; ?>">
    <header class="sidebar-brand">
      <div class="logo">
        <?php if (CheckIsMobile()) { ?>
          <a href="<?php echo $zbp->cmdurl . '?act=admin'; ?>" title="<?php echo $zbp->lang['msg']['dashboard']; ?>">
        <?php } else { ?>
            <a href="<?php echo $bloghost; ?>" title="<?php echo htmlspecialchars($blogname); ?>" target="_blank">
        <?php } ?>
        <img src="<?php echo $bloghost; ?>zb_system/image/admin/none.gif" alt="Z-Blog" /></a>
      </div>
    </header>

    <section class="app-nav">
      <div id="leftmenu">
<?php ResponseAdmin_LeftMenu(); ?>
      </div>
    </section>

    <footer class="sidebar-foot">
      <img src="<?php echo $zbp->user->Avatar; ?>" alt="" class="avatar" width="32" height="32" />
      <div class="min-w-0 flex-1 leading-tight">
        <div class="name"><?php echo $zbp->user->StaticName; ?></div>
        <div class="role"><?php echo $zbp->user->LevelName; ?></div>
      </div>
      <a href="<?php echo BuildSafeCmdURL('act=logout'); ?>" class="btn-icon" title="<?php echo $lang['msg']['logout']; ?>">
        <i class="icon-power"></i>
      </a>
    </footer>
  </nav>
</aside>