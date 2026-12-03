/**
 * Z-BlogPHP 后台外壳脚本（Tailwind v4 + Basecoat UI）
 *
 * 职责刻意保持很小 —— 组件行为全部交给 Basecoat：
 *   - 侧栏抽屉      script/basecoat/sidebar.js      (#adminSidebar.toggle())
 *   - 用户菜单      script/basecoat/dropdown-menu.js
 *   - 标签页/Toast  script/basecoat/tabs.js / toast.js
 * 本文件只补三件 Basecoat 不覆盖的事：
 *   1. 顶栏汉堡按钮 ↔ 侧栏开合状态同步（aria-expanded / 桌面自动复位）
 *   2. 亮暗主题切换（与 admin_header.php 的首帧脚本共用 localStorage.themeMode）
 *   3. Esc 关闭抽屉并把焦点归还汉堡按钮
 *
 * 全部原生 JS，无内联事件，CSP 安全。
 * DOM 契约（docs/admin-modernization.md）：
 *   #adminSidebar #adminSidebarToggle #leftmenu #topmenu #avatar #divMain
 */
(function () {
	'use strict';

	// 本文件以 defer 加载：执行时 readyState 已是 interactive，但 Basecoat 的组件
	// 是在 DOMContentLoaded 里统一初始化的，因此这里必须等 DOMContentLoaded，
	// 不能「已经 interactive 就立刻执行」，否则拿不到 sidebar.toggle()。
	function ready(fn) {
		if (document.readyState === 'complete') {
			fn();
		} else {
			document.addEventListener('DOMContentLoaded', fn);
		}
	}

	var DESKTOP_QUERY = '(min-width: 768px)';

	ready(function () {
		var sidebar = document.getElementById('adminSidebar');
		var toggle = document.getElementById('adminSidebarToggle');

		/* ---------- 1. 侧栏抽屉 ---------- */
		function isDesktop() {
			return window.matchMedia(DESKTOP_QUERY).matches;
		}

		function isSidebarOpen() {
			return sidebar && sidebar.getAttribute('aria-hidden') !== 'true';
		}

		function syncToggle() {
			if (!toggle) {
				return;
			}
			var open = isSidebarOpen();
			toggle.setAttribute('aria-expanded', String(open));
			toggle.setAttribute('aria-label', open ? '关闭导航' : '打开导航');
		}

		function bindSidebar(attempt) {
			if (!sidebar || !toggle) {
				return;
			}
			if (typeof sidebar.toggle !== 'function') {
				// Basecoat 组件注册/初始化有极小的时序窗口，稍等重试即可
				if ((attempt || 0) < 40) {
					window.setTimeout(function () {
						bindSidebar((attempt || 0) + 1);
					}, 50);
				}
				return;
			}

			toggle.addEventListener('click', function () {
				sidebar.toggle();
				syncToggle();
			});

			// 抽屉开合由 Basecoat 改写 aria-hidden，这里只做按钮状态与焦点的跟随
			new MutationObserver(syncToggle).observe(sidebar, {
				attributes: true,
				attributeFilter: ['aria-hidden']
			});

			document.addEventListener('keydown', function (event) {
				if (event.key === 'Escape' && !isDesktop() && isSidebarOpen()) {
					sidebar.close();
					toggle.focus();
					syncToggle();
				}
			});

			// 跨断点时复位：桌面常驻；进入移动端默认收起，避免遗留遮罩态
			var media = window.matchMedia(DESKTOP_QUERY);
			function onBreakpointChange(event) {
				if (event.matches) {
					sidebar.open();
				} else {
					sidebar.close(false);
				}
				syncToggle();
			}
			if (media.addEventListener) {
				media.addEventListener('change', onBreakpointChange);
			} else if (media.addListener) {
				media.addListener(onBreakpointChange);
			}

			syncToggle();
		}

		bindSidebar(0);

		/* ---------- 2. 主题切换 ---------- */
		var themeButtons = document.querySelectorAll('[data-theme-toggle]');

		function nextThemeMode() {
			var isDark = document.documentElement.classList.contains('dark');
			return isDark ? 'light' : 'dark';
		}

		Array.prototype.forEach.call(themeButtons, function (button) {
			button.addEventListener('click', function () {
				var mode = nextThemeMode();
				if (window.basecoat && window.basecoat.theme) {
					window.basecoat.theme.set(mode);
				} else {
					document.documentElement.classList.toggle('dark', mode === 'dark');
					try {
						localStorage.setItem('themeMode', mode);
					} catch (e) {}
				}
			});
		});

		/* ---------- 3. 页面级小交互 ---------- */
		// 子菜单工具条与内容区选项卡联动（历史行为：点 SubMenu 切到对应 tab）
		var subMenuLinks = document.querySelectorAll('.SubMenu a[href^="#"]');
		Array.prototype.forEach.call(subMenuLinks, function (link) {
			link.addEventListener('click', function (event) {
				var target = document.querySelector(link.getAttribute('href'));
				if (!target || !target.classList.contains('tab-content')) {
					return;
				}
				var tab = document.querySelector('.content-box-tabs a[href="' + link.getAttribute('href') + '"]');
				if (tab) {
					event.preventDefault();
					tab.click();
				}
			});
		});
	});
})();