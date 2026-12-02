/**
 * Z-BlogPHP 后台框架层脚本（Tailwind 现代化改造 · HyperUI app-shell 模式）
 *
 * 职责：移动端（<lg）左侧菜单 off-canvas 抽屉，采用 HyperUI
 * 「Top bar with sidebar」壳自带的 vanilla JS 模式：
 *   - 状态写在 <body data-sidebar="open|closed">，样式由
 *     group-data-[sidebar=open]:* 变体类响应（body 同时挂 .group）；
 *   - 含遮罩点击关闭、Esc 关闭并归还焦点、lg 断点自动复位、开抽屉焦点管理。
 * 原生 JS，无任何依赖；外链非内联脚本，兼容后台 CSP。
 *
 * 依赖的 DOM（见 docs/admin-modernization.md DOM 契约）：
 *   #adminSidebar         —— 左侧菜单容器（zb_system/admin/admin_left.php）
 *   #adminSidebarToggle   —— 移动端汉堡按钮（zb_system/admin/admin_top.php）
 *   #adminSidebarBackdrop —— 抽屉打开时的遮罩层（zb_system/admin/admin_left.php）
 *   #leftmenu             —— 左菜单列表（既有契约，移动端点击导航后自动收起抽屉）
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
		var sidebarToggle = document.getElementById('adminSidebarToggle');
		var sidebarPanel = document.getElementById('adminSidebar');
		var sidebarOverlay = document.getElementById('adminSidebarBackdrop');

		if (!sidebarToggle || !sidebarPanel) {
			return;
		}

		function setSidebarOpen(isOpen) {
			document.body.dataset.sidebar = isOpen ? 'open' : 'closed';
			sidebarToggle.setAttribute('aria-expanded', String(isOpen));
			sidebarToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');

			if (isOpen) {
				// 面板在过渡开始一帧后才变为可见，因此延迟两帧再移入焦点
				requestAnimationFrame(function () {
					requestAnimationFrame(function () {
						var first = sidebarPanel.querySelector('a');
						if (first) {
							first.focus();
						}
					});
				});
			}
		}

		sidebarToggle.addEventListener('click', function () {
			setSidebarOpen(sidebarToggle.getAttribute('aria-expanded') !== 'true');
		});

		if (sidebarOverlay) {
			sidebarOverlay.addEventListener('click', function () {
				setSidebarOpen(false);
			});
		}

		// 侧栏只在 lg 以下滑入，窗口变宽跨过断点时自动复位
		var desktopQuery = globalThis.matchMedia('(min-width: 64rem)');
		function onDesktopChange(mediaEvent) {
			if (mediaEvent.matches) {
				setSidebarOpen(false);
			}
		}
		if (desktopQuery.addEventListener) {
			desktopQuery.addEventListener('change', onDesktopChange);
		} else if (desktopQuery.addListener) {
			// 兼容旧版 Safari
			desktopQuery.addListener(onDesktopChange);
		}

		// Esc 关闭抽屉，并把焦点归还给汉堡按钮
		document.addEventListener('keydown', function (keyboardEvent) {
			if (keyboardEvent.key === 'Escape' && document.body.dataset.sidebar === 'open') {
				setSidebarOpen(false);
				sidebarToggle.focus();
			}
		});

		// Z-BlogPHP 附加行为：移动端点击左菜单导航后自动收起抽屉
		sidebarPanel.addEventListener('click', function (event) {
			if (typeof event.target.closest !== 'function') {
				return;
			}
			var link = event.target.closest('#leftmenu a');
			if (link && !desktopQuery.matches) {
				setSidebarOpen(false);
			}
		});

		// 右上角用户区下拉（HyperUI dropdown「Base」模式，标记见 admin_top.php）：
		// 头像触发器切换面板，点击面板外区域或 Esc 关闭
		var userMenuRoot = document.querySelector('[data-user-menu]');
		var userMenuTrigger = document.querySelector('[data-user-menu-trigger]');
		var userMenuPanel = document.getElementById('userMenuPanel');

		function isUserMenuOpen() {
			return userMenuTrigger && userMenuTrigger.getAttribute('aria-expanded') === 'true';
		}

		function setUserMenuOpen(isOpen) {
			if (!userMenuTrigger || !userMenuPanel) {
				return;
			}
			userMenuPanel.classList.toggle('hidden', !isOpen);
    userMenuRoot.classList.toggle('open', isOpen);
			userMenuTrigger.setAttribute('aria-expanded', String(isOpen));
		}

		if (userMenuRoot && userMenuTrigger && userMenuPanel) {
			userMenuTrigger.addEventListener('click', function () {
				setUserMenuOpen(!isUserMenuOpen());
			});

			// 点击面板外区域关闭（面板内部点击不拦，保证菜单链接正常跳转）
			document.addEventListener('click', function (event) {
				if (!isUserMenuOpen()) {
					return;
				}
				if (typeof event.target.closest === 'function' &&
					(userMenuPanel.contains(event.target) || userMenuTrigger.contains(event.target))) {
					return;
				}
				setUserMenuOpen(false);
			});

			// Esc 关闭并把焦点归还触发器
			document.addEventListener('keydown', function (keyboardEvent) {
				if (keyboardEvent.key === 'Escape' && isUserMenuOpen()) {
					setUserMenuOpen(false);
					userMenuTrigger.focus();
				}
			});
		}
	});
})();
