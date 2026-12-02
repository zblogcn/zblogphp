<?php if (!defined('ZBP_PATH')) {
    exit('Access denied');
} ?>
<div id="adminSidebarBackdrop" class="admin-drawer-backdrop" aria-hidden="true"></div>
<aside id="adminSidebar" class="left">
  <ul id="leftmenu">
<?php
ResponseAdmin_LeftMenu()
?>
  </ul>
</aside>
