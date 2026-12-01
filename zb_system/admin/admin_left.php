<?php if (!defined('ZBP_PATH')) {
    exit('Access denied');
} ?>
<aside id="adminSidebar" class="left admin-drawer">
  <ul id="leftmenu">
<?php
ResponseAdmin_LeftMenu()
?>
  </ul>
</aside>
<div id="adminSidebarBackdrop" class="admin-drawer-backdrop" aria-hidden="true"></div>
