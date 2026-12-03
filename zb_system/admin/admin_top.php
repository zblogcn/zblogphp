<?php if (!defined('ZBP_PATH')) {
    exit('Access denied');
} ?>
</head>

<body class="body-admin admin-<?php echo $action; ?>">
<div class="admin-app">
<?php require ZBP_PATH . 'zb_system/admin/admin_left.php'; ?>
  <div class="admin-main">
    <header class="header">
      <button type="button" id="adminSidebarToggle" class="admin-sidebar-toggle" aria-controls="adminSidebar" aria-expanded="true" aria-label="<?php echo $lang['msg']['admin']; ?>">
        <i class="icon-list"></i>
      </button>

      <div class="crumb">
        <span class="truncate"><?php echo htmlspecialchars($blogname); ?></span>
        <span class="sep">/</span>
        <span class="current"><?php echo strip_tags($blogtitle); ?></span>
      </div>

      <div class="menu">
        <ul id="topmenu"><?php ResponseAdmin_TopMenu(); ?>
        </ul>
      </div>

      <div class="user">
        <button type="button" data-theme-toggle class="inline-flex size-8 items-center justify-center rounded-md text-base text-muted-foreground transition-colors hover:bg-muted hover:text-foreground" title="<?php echo $lang['msg']['theme']; ?>" aria-label="<?php echo $lang['msg']['theme']; ?>">
          <i class="icon-moon dark:hidden"></i>
          <i class="icon-sun hidden dark:inline-block"></i>
        </button>

        <!-- 用户菜单：basecoat dropdown-menu 组件（aria/键盘/外点关闭由 dropdown-menu.js 驱动） -->
        <div class="dropdown-menu" id="adminUserMenu">
          <button type="button" id="adminUserMenu-trigger" aria-haspopup="menu" aria-controls="adminUserMenu-menu" aria-expanded="false"
                  class="inline-flex h-9 items-center gap-2 rounded-full ps-0.5 pe-1.5 transition-colors hover:bg-muted focus-visible:ring-3 focus-visible:ring-ring/30 focus-visible:outline-none">
            <img src="<?php echo $zbp->user->Avatar; ?>" width="28" height="28" id="avatar" alt="Avatar" class="size-7 rounded-full border border-border object-cover" />
            <span class="username"><span><?php echo $zbp->user->StaticName; ?></span></span>
            <i class="icon-chevron-down text-xs opacity-60"></i>
          </button>

          <div data-popover aria-hidden="true" data-align="end" class="w-56">
            <div role="menu" id="adminUserMenu-menu" aria-labelledby="adminUserMenu-trigger">
              <div role="heading">
                <span class="block truncate text-xs font-semibold text-foreground"><?php echo $zbp->user->StaticName; ?></span>
                <span class="block truncate text-[0.7rem] font-normal"><?php echo $zbp->user->LevelName; ?></span>
              </div>
              <hr role="separator" />
              <a role="menuitem" href="<?php echo $bloghost; ?>zb_system/cmd.php?act=MemberEdt&amp;id=<?php echo $zbp->user->ID; ?>" title="<?php echo $lang['msg']['edit']; ?>">
                <i class="icon-person"></i>
                <?php echo $lang['msg']['edit']; ?>
              </a>
              <a role="menuitem" class="profile" href="<?php echo $bloghost; ?>" title="" target="_blank">
                <i class="icon-globe2"></i>
                <?php echo $lang['msg']['return_to_site']; ?>
              </a>
              <hr role="separator" />
              <a role="menuitem" data-variant="destructive" class="logout" href="<?php echo BuildSafeCmdURL('act=logout'); ?>" title="">
                <i class="icon-power"></i>
                <?php echo $lang['msg']['logout']; ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    </header>

    <section class="main">
<?php
$zbp->GetHint();

HookFilterPlugin('Filter_Plugin_Admin_Hint');