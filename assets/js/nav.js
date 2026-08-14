(function () {
  var toggle = document.querySelector('.nav-toggle');
  var sidebar = document.getElementById('sidebar');
  var backdrop = document.querySelector('.nav-backdrop');
  var body = document.body;

  function setMenuOpen(open) {
    body.classList.toggle('nav-open', open);
    if (toggle) {
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    if (backdrop) {
      backdrop.hidden = !open;
    }
  }

  if (toggle) {
    toggle.addEventListener('click', function () {
      setMenuOpen(!body.classList.contains('nav-open'));
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', function () {
      setMenuOpen(false);
    });
  }

  document.querySelectorAll('.nav-toggle-group').forEach(function (button) {
    button.addEventListener('click', function () {
      var item = button.closest('.has-children');
      var willOpen = !item.classList.contains('is-open');
      item.classList.toggle('is-open', willOpen);
      button.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });
  });

  sidebar.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', function () {
      if (window.matchMedia('(max-width: 900px)').matches) {
        setMenuOpen(false);
      }
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      setMenuOpen(false);
    }
  });
})();
