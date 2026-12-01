/**
 * Z-BlogPHP 后台框架层脚本（Tailwind 现代化改造）
 *
 * 职责：移动端左侧菜单 off-canvas（抽屉式侧栏）。
 * 原生 JS，无任何依赖；不使用内联脚本，兼容后台 CSP。
 *
 * 依赖的 DOM（见 docs/admin-modernization.md DOM 契约）：
 *   #adminSidebar         —— 左侧菜单容器（zb_system/admin/admin_left.php）
 *   #adminSidebarToggle   —— 移动端汉堡按钮（zb_system/admin/admin_top.php）
 *   #adminSidebarBackdrop —— 抽屉打开时的遮罩层（zb_system/admin/admin_left.php）
 *   #leftmenu             —— 左菜单列表（既有契约，点击导航后自动收起抽屉）
 */
(function () {
	'use strict';

	function ready(fn) {
		if (document.readyState !== 'loading') {
			fn();
		} else {
			document.addEventListener('DOMContentLoaded', fn);
		}
	}

	ready(function () {
		var sidebar = document.getElementById('adminSidebar');
		var toggle = document.getElementById('adminSidebarToggle');
		var backdrop = document.getElementById('adminSidebarBackdrop');

		if (!sidebar || !toggle) {
			return;
		}

		var DESKTOP = '(min-width: 1024px)';
		var mq = window.matchMedia(DESKTOP);
		var isOpen = false;

		function setState(open) {
			isOpen = open;
			sidebar.classList.toggle('admin-drawer-open', open);
			if (backdrop) {
				backdrop.classList.toggle('admin-drawer-open', open);
			}
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			// 抽屉打开时锁定背景滚动
			document.body.classList.toggle('admin-drawer-lock', open);
		}

		toggle.addEventListener('click', function () {
			setState(!isOpen);
		});

		if (backdrop) {
			backdrop.addEventListener('click', function () {
				setState(false);
			});
		}

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && isOpen) {
				setState(false);
			}
		});

		// 回到桌面宽度时清除移动端抽屉状态
		function onMediaChange(event) {
			if (event.matches) {
				setState(false);
			}
		}
		if (mq.addEventListener) {
			mq.addEventListener('change', onMediaChange);
		} else if (mq.addListener) {
			// 兼容旧版 Safari
			mq.addListener(onMediaChange);
		}

		// 移动端：点击左菜单导航后自动收起抽屉
		sidebar.addEventListener('click', function (event) {
			if (typeof event.target.closest !== 'function') {
				return;
			}
			var link = event.target.closest('#leftmenu a');
			if (link && !mq.matches) {
				setState(false);
			}
		});
	});
})();
