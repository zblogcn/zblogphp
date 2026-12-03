<?php if (!defined('ZBP_PATH')) {
    exit('Access denied');
} ?>
    </section>

    <footer class="admin-footer">
      <span>Z-BlogPHP <?php echo ZC_VERSION_DISPLAY; ?></span>
    </footer>
  </div><!-- /.admin-main -->
</div><!-- /.admin-app -->
<?php
HookFilterPlugin('Filter_Plugin_Admin_Footer');
?>
</body>
</html>