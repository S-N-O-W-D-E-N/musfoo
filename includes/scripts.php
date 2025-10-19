<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<!-- select2 -->
<script src="plugins/select2/js/select2.min.js"></script>
<!-- sweetalert -->
<script src="plugins/sweetalert2/sweetalert2.min.js"></script>

<!-- AdminLTE for demo purposes -->
<!-- <script src="dist/js/demo.js"></script> -->
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>
<!-- DataTables  & Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script>
  $(document).ready(function () {
    // Initialize DataTable for #example1
    $('#example1').DataTable({
      "responsive": true,
    });
    $('#example2').DataTable({
      "responsive": true,
    });
    $('#example3').DataTable({
      "responsive": true,
    });
    $('#example4').DataTable({
      "responsive": true,
    });
  });
</script>

<script>
  $(document).ready(function () {
    // Fetch provinces and populate the dropdown
    $.ajax({
      url: 'get_provinces.php',
      type: 'POST',
      success: function (response) {
        $('#user_province').html(response);
      }
    });
  });
  $(document).ready(function () {
    // Populate the municipality dropdown based on the selected province
    $('#user_province').change(function () {
      var provinceId = $(this).val();
      $.ajax({
        url: 'get_municipalities.php',
        type: 'POST',
        data: { province_id: provinceId },
        success: function (response) {
          $('#user_municipality').html(response);
        }
      });
    });

    // Populate the barangay dropdown based on the selected municipality
    $('#user_municipality').change(function () {
      var municipalityId = $(this).val();
      $.ajax({
        url: 'get_barangays.php',
        type: 'POST',
        data: { municipality_id: municipalityId },
        success: function (response) {
          $('#user_barangay').html(response);
        }
      });
    });
  });
</script>
<script>
  $(document).ready(function () {
    // Fetch provinces and populate the dropdown
    $.ajax({
      url: 'get_provinces.php',
      type: 'POST',
      success: function (response) {
        $('#shop_province').html(response);
      }
    });
  });
  $(document).ready(function () {
    // Populate the municipality dropdown based on the selected shop_province
    $('#shop_province').change(function () {
      var provinceId = $(this).val();
      $.ajax({
        url: 'get_municipalities.php',
        type: 'POST',
        data: { province_id: provinceId },
        success: function (response) {
          $('#shop_municipality').html(response);
        }
      });
    });

    // Populate the barangay dropdown based on the selected shop_municipality
    $('#shop_municipality').change(function () {
      var municipalityId = $(this).val();
      $.ajax({
        url: 'get_barangays.php',
        type: 'POST',
        data: { municipality_id: municipalityId },
        success: function (response) {
          $('#shop_barangay').html(response);
        }
      });
    });
  });
</script>
<script>
  $(document).ready(function () {
    // Fetch provinces and populate the dropdown
    $.ajax({
      url: 'get_provinces.php',
      type: 'POST',
      success: function (response) {
        $('#rider_province').html(response);
      }
    });
    
    // Populate the municipality dropdown based on the selected rider_province
    $('#rider_province').change(function () {
      var provinceId = $(this).val();
      $.ajax({
        url: 'get_municipalities.php',
        type: 'POST',
        data: { province_id: provinceId },
        success: function (response) {
          $('#rider_municipality').html(response);
        }
      });
    });

    // Populate the barangay dropdown based on the selected rider_municipality
    $('#rider_municipality').change(function () {
      var municipalityId = $(this).val();
      $.ajax({
        url: 'get_barangays.php',
        type: 'POST',
        data: { municipality_id: municipalityId },
        success: function (response) {
          $('#rider_barangay').html(response); // Corrected selector here
        }
      });
    });
  });
</script>

<script>
  $(function () {
    $('#navbar-search-input').focus(function () {
      $('#searchBtn').show();
    });

    $('#navbar-search-input').focusout(function () {
      $('#searchBtn').hide();
    });

    getCart();

    $('#productForm').submit(function (e) {
      e.preventDefault();
      
      // Get which button was clicked
        var action = $(document.activeElement).val();
        var product = $(this).serialize();
        
        if (action === 'addtocart') {
          $.ajax({
            type: 'POST',
            url: 'cart_add.php',
            data: product,
            dataType: 'json',
            success: function (response) {
              $('#callout').show();
              $('.message').html(response.message);
              if (response.error) {
                $('#callout').removeClass('callout-success').addClass('callout-danger');
              }
              else {
                $('#callout').removeClass('callout-danger').addClass('callout-success');
                getCart();
              }
            }
          });
        } else if (action === 'buynow') {
          $.ajax({
            type: 'POST',
            url: 'buynow.php',
            data: product,
            success: function (response) {
                window.location.href='./checkoutpage.php';
                
            }
          });
        }

    });

    $(document).on('click', '.close', function () {
      $('#callout').hide();
    });

  });

  function getCart() {
    $.ajax({
      type: 'POST',
      url: 'cart_fetch.php',
      dataType: 'json',
      success: function (response) {
        $('#cart_menu').html(response.list);
        $('.cart_count').html(response.count);
      }
    });
  }
</script>

