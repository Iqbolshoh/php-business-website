  <!-- jQuery -->
  <script src="../assets/js/jquery.min.js"></script>

  <!-- Bootstrap 4 -->
  <script src="../assets/js/bootstrap.bundle.min.js"></script>

  <!-- SweetAlert2 -->
  <script src="../assets/js/sweetalert2.min.js"></script>

  <!-- Toastr -->
  <script src="../assets/js/toastr.min.js"></script>
  <script src="../assets/js/adminlte.min.js"></script>

  <!-- CSRF: add the session token to every POST form and every jQuery AJAX request -->
  <script>
    (function () {
      var token = <?= json_encode(csrf_token()) ?>;
      document.querySelectorAll('form').forEach(function (form) {
        if ((form.getAttribute('method') || '').toLowerCase() !== 'post' || form.querySelector('input[name="csrf_token"]')) return;
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'csrf_token';
        input.value = token;
        form.appendChild(input);
      });
      if (window.jQuery) {
        jQuery.ajaxSetup({ headers: { 'X-CSRF-Token': token } });
      }
      window.CSRF_TOKEN = token;
    })();
  </script>
