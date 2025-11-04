  </div> <!-- end flex container -->
  <footer class="bg-white border-t text-center py-3 text-xs text-gray-500">
    © <?= date('Y') ?> Platinum Helms. All rights reserved.
  </footer>



<script>
  window.isSuper = <?= json_encode($_SESSION['admin_role'] === 'super') ?>;
</script>
 <script src="../admin/assets/js/admin.js"></script>
</body>
</html>
