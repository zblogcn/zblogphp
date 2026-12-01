<?php
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/**
 * 后台模块管理模板.
 *
 * 由 Admin_ModuleMng() 备好数据后 include，输出内容与原函数逐字一致。
 * 可用变量：$zbp、$sm、$um、$tm、$pm、$sideids
 *
 * @package Z-BlogPHP
 * @subpackage System/Administrator 后台管理
 */

echo '<div class="divHeader">' . $zbp->lang['msg']['module_manage'] . '</div>';
echo '<div class="SubMenu">';
foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_ModuleMng_SubMenu'] as $fpname => &$fpsignal) {
    $fpname();
}
echo '</div>';
echo '<div id="divMain2" style="min-width:550px;">';

//widget-list begin
echo '<div class="widget-left">';
echo '<div class="widget-list">';

echo '<script>';
echo 'var functions = {';
foreach ($zbp->modules as $key => $value) {
    echo "'" . $value->FileName . "':'" . $value->Source . "' ,";
}
echo "'':''};";
echo '</script>';
echo "\r\n";
echo '<div class="widget-list-header">' . $zbp->lang['msg']['system_module'] . '</div>';
echo '<div class="widget-list-note">' . $zbp->lang['msg']['drag_module_to_sidebar'] . '</div>';
echo "\r\n";
foreach ($sm as $m) {
    CreateModuleDiv($m);
}

echo '<div class="widget-list-header">' . $zbp->lang['msg']['user_module'] . '</div>';
echo "\r\n";
foreach ($um as $m) {
    CreateModuleDiv($m);
}

echo '<div class="widget-list-header">' . $zbp->lang['msg']['plugin_module'] . '</div>';
echo "\r\n";
foreach ($pm as $m) {
    CreateModuleDiv($m);
}

echo '<div class="widget-list-header">' . $zbp->lang['msg']['theme_module'] . '(htm)</div>';
echo "\r\n";
foreach ($tm as $m) {
    CreateModuleDiv($m);
}

echo '<hr/>';
echo "\r\n";
echo '<form id="edit" method="post" action="' . BuildSafeCmdURL('act=SidebarSet') . '">';

foreach ($sideids as $key => $value) {
    echo '<input type="hidden" id="strsidebar' . $value . '" name="edtSidebar' . $value . '" value="' . $zbp->option['ZC_SIDEBAR' . $value . '_ORDER'] . '"/>';
}
echo '</form>';
echo "\r\n";
echo '<div class="clear"></div></div>';
echo '</div>';
//widget-list end
echo "\r\n";
//siderbar-list begin
foreach ($sideids as $key => $value) {
    $id = 'sidebar' . $value;
    echo '<div class="siderbar-list">';
    echo '<div class="siderbar-drop" id="siderbar' . $value . '"><div class="siderbar-header">' . $zbp->lang['msg'][$id] . '&nbsp;<img class="roll" src="../image/admin/loading.gif" width="16" alt="" /><span class="ui-icon ui-icon-triangle-1-s"></span></div><div  class="siderbar-sort-list" >';
    echo '<div class="siderbar-note" >' . str_replace('%s', count($zbp->template->$id), $zbp->lang['msg']['sidebar_module_count']) . '</div>';
    foreach ($zbp->template->$id as $m) {
        CreateModuleDiv($m, false);
    }
    echo '</div></div>';
    echo "\r\n";
}

echo '<div class="clear"></div></div>';
//siderbar-list end
echo "\r\n";
echo '<div class="clear"></div>';

echo '</div>';
echo "\r\n";

echo '<script>ActiveLeftMenu("aModuleMng");</script>'; ?>
    <script>
        $(function() {
            function sortFunction() {
                <?php
                foreach ($sideids as $key => $value) {
                    echo '
        var s' . $key . ' = "";
        $("#siderbar' . $value . '").find("div.funid").each(function(i) {
            s' . $key . ' += $(this).html() + "|";
        });
        ';
                    echo '$("#strsidebar' . $value . '").val(s' . $key . ');';
                }
                ?>

                $.post($("#edit").attr("action"), {
                    <?php
                    foreach ($sideids as $key => $value) {
                        echo '"sidebar' . $value . '": s' . $key . ',';
                    }
                    ?>
                    },
                    function(data) {
                        //alert("Data Loaded: " + data);
                    });

            };

            var t, f = 1;

            function hideWidget(item) {
                item.find(".ui-icon").removeClass("ui-icon-triangle-1-s").addClass("ui-icon-triangle-1-w");
                t = item.next();
                t.find(".widget").hide("fast").end().show();
                t.find(".siderbar-note>span").text(t.find(".widget").length);
            }

            function showWidget(item) {
                item.find(".ui-icon").removeClass("ui-icon-triangle-1-w").addClass("ui-icon-triangle-1-s");
                t = item.next();
                t.find(".widget").show("fast");
                t.find(".siderbar-note>span").text(t.find(".widget").length);
            }

            $(".siderbar-header").click(function() {
                if ($(this).hasClass("clicked")) {
                    showWidget($(this));
                    $(this).removeClass("clicked");
                } else {
                    hideWidget($(this));
                    $(this).addClass("clicked");
                }
            });

            $(".siderbar-sort-list").sortable({
                items: '.widget',
                start: function(event, ui) {
                    showWidget(ui.item.parent().prev());
                },
                stop: function(event, ui) {
                    var c = ui.item.find(".funid").html();
                    var siderbarName = [];
                    ui.item.parent().find(".funid").each(function(item, element) {
                        var c = $(element).html();
                        if (siderbarName[c] !== undefined) {
                            siderbarName[c] += 1
                        } else {
                            siderbarName[c] = 1
                        }
                    })
                    if (siderbarName[c] > 1) {
                        ui.item.remove();
                    };

                    $(this).parent().find(".roll").show("slow");
                    sortFunction();
                    $(this).parent().find(".roll").hide("slow");
                    showWidget($(this).parent().prev());
                }
            }).disableSelection();

            $(".widget-list>.widget").draggable({
                connectToSortable: ".siderbar-sort-list",
                revert: "invalid",
                containment: "document",
                helper: "clone",
                cursor: "move"
            }).disableSelection();

            $(".widget-list").droppable({
                accept: ".siderbar-sort-list>.widget",
                drop: function(event, ui) {
                    ui.draggable.remove();
                }
            });

        });
    </script>
    <?php
    echo '<script>AddHeaderFontIcon("icon-grid-3x3-gap-fill");</script>';
