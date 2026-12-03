    </div><!-- /admin-content -->
  </main>
</div><!-- /admin-layout -->
<script>
(function () {
  var t = document.getElementById('sidebarToggle');
  var s = document.getElementById('adminSidebar');
  if (t && s) {
    t.addEventListener('click', function () { s.classList.toggle('open'); t.classList.toggle('open'); });
  }
})();
</script>
</body>
</html>
