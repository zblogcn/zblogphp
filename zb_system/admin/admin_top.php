<?php if (!defined('ZBP_PATH')) {
    exit('Access denied');
} ?>
</head>

<body class="body-admin group admin-<?php echo $action; ?>" data-sidebar="closed">
  <header class="header">
    <div class="header-start">
      <button type="button" id="adminSidebarToggle" class="admin-sidebar-toggle" aria-controls="adminSidebar" aria-expanded="false" aria-label="Open navigation">
        <i class="icon-list"></i>
      </button>
      <div class="logo">
        <?php if (CheckIsMobile()) { ?>
          <a href="<?php echo $zbp->cmdurl . '?act=admin'; ?>" title="<?php echo $zbp->lang['msg']['dashboard']; ?>">
        <?php } else { ?>
            <a href="<?php echo $bloghost; ?>" title="<?php echo htmlspecialchars($blogname); ?>" target="_blank">
        <?php } ?>
        <img src="<?php echo $bloghost; ?>zb_system/image/admin/none.gif" alt="Z-Blog" /></a>
      </div>
    </div>
    <div class="menu">
      <ul id="topmenu"><?php ResponseAdmin_TopMenu(); ?>
      </ul>
    </div>
    <div class="user">
      <!-- 右上角用户区：HyperUI dropdown「Base」模式（类名直接写在模板，Tailwind 扫描范围）。
           头像为触发器（保留 #avatar 契约 id），面板默认 hidden，由 zb_system/script/admin-modern.js
           切换（点击头像展开/收起，点击面板外或 Esc 关闭）。 -->
      <div class="relative inline-flex" data-user-menu>
        <button type="button" data-user-menu-trigger aria-haspopup="menu" aria-expanded="false" aria-controls="userMenuPanel" class="inline-flex items-center gap-2 rounded-full p-1 transition-colors hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/70">
          <span class="sr-only"><?php echo $zbp->user->StaticName; ?></span>
          <img src="<?php echo $zbp->user->Avatar; ?>" width="40" height="40" id="avatar" alt="Avatar" class="h-9 w-9 rounded-full ring-2 ring-white/25" />
          <span class="username hidden text-xs text-white/75 xl:block"><span><?php echo $zbp->user->LevelName; ?>：<?php echo $zbp->user->StaticName; ?></span></span>
          <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 text-white/75">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
          </svg>
        </button>

        <div id="userMenuPanel" role="menu" aria-labelledby="avatar" class="hidden absolute end-0 top-12 z-50 w-56 overflow-hidden rounded-lg border border-gray-300 bg-white shadow-sm">
          <p class="border-b border-gray-100 px-3 py-2 text-xs text-gray-500">
            <span class="block font-medium text-gray-900"><?php echo $zbp->user->StaticName; ?></span>
            <?php echo $zbp->user->LevelName; ?>
          </p>
          <a href="<?php echo $bloghost; ?>zb_system/cmd.php?act=MemberEdt&amp;id=<?php echo $zbp->user->ID; ?>" title="<?php echo $lang['msg']['edit']; ?>" role="menuitem" class="block px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-gray-900">
            <i class="icon-people"></i> <?php echo $lang['msg']['edit']; ?>
          </a>
          <a class="profile block px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-gray-900" href="<?php echo $bloghost; ?>" title="" target="_blank" role="menuitem">
            <i class="icon-globe2"></i> <?php echo $lang['msg']['return_to_site']; ?>
          </a>
          <a class="logout block w-full border-t border-gray-100 px-3 py-2 text-sm font-medium text-red-700 transition-colors hover:bg-red-50 ltr:text-left rtl:text-right" href="<?php echo BuildSafeCmdURL('act=logout'); ?>" title="" role="menuitem">
            <i class="icon-power"></i> <?php echo $lang['msg']['logout']; ?>
          </a>
        </div>
      </div>
    </div>
  </header>
  <div class="admin-shell">
<?php require ZBP_PATH . 'zb_system/admin/admin_left.php'; ?>
    <section class="main">
<?php
$zbp->GetHint();

HookFilterPlugin('Filter_Plugin_Admin_Hint');
