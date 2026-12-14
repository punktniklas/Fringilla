  </main>
</div>
<script>
  (function() {
    var btn = document.getElementById('menu-toggle');
    var menu = document.getElementById('menu');
    btn.addEventListener('click', function() {
      var open = menu.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) {
        // The menu sits at the top of the page, just under the sticky header,
        // so scroll up to bring it into view.
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
      }
    });
  })();
</script>
</body>
</html>
