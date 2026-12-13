  </main>
</div>
<script>
  (function() {
    var btn = document.getElementById('menu-toggle');
    var menu = document.getElementById('menu');
    btn.addEventListener('click', function() {
      var open = menu.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  })();
</script>
</body>
</html>
