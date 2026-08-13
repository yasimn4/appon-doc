</main>
  </div>

  <script>
  document.querySelectorAll('.has-submenu > a').forEach(function(toggle) {
    toggle.addEventListener('click', function(e) {
      e.preventDefault();
      let parent = this.parentElement;
      parent.classList.toggle('open');
    });
  });


  window.addEventListener('scroll', function () {
        const header = document.querySelector('header');
        const sidebar = document.querySelector('.sidebar');
        const main = document.querySelector('main');
        const headerBottom = header.offsetTop + header.offsetHeight;

        if (window.scrollY > headerBottom) {
            sidebar.classList.add('fixed');
            document.body.classList.add('with-fixed-sidebar');
        } else {
            sidebar.classList.remove('fixed');
            document.body.classList.remove('with-fixed-sidebar');
        }
    });
</script>

</body>
</html>
