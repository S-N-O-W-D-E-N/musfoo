<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-light"  style="background: green;">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars" style="color: white !important"></i></a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">

    <?php if (isset($_SESSION['admin'])): ?>

      <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" style="color: white !important; text-decoration: none" id="userDropdown" role="button" data-toggle="dropdown"
              aria-haspopup="true" aria-expanded="false">
              <img src="../images/<?php echo $user['profile'] ?>" class="rounded-circle" style="width: 26px; height: 26px;border: 1px solid white"
                alt="User Image">
            </a>
          <div class="dropdown-divider"></div>
          <div class="dropdown-menu" aria-labelledby="userDropdown">
          <a href="#profile" data-toggle="modal" class="dropdown-item btn btn-default btn-flat"
            id="admin_profile">Update</a>
          <a href="logout.php" class="dropdown-item btn btn-default btn-flat float-right">Sign out</a>
          <!--end::Menu Footer-->
        </div>
      </li>
    <?php else: ?>
      <li><a href="login.php" class="nav-link">LOGIN</a></li>
      <li><a href="signup.php" class="nav-link">SIGNUP</a></li>
    <?php endif; ?>


  </ul>
</nav>
<?php include 'includes/profile_modal.php'; ?>


<script>
  const notify_btn = document.getElementById('notify-btn');
  const notify_label = document.getElementById('show_notif');
  const notify_container = document.getElementById('notify-menu');
  let xhr = new XMLHttpRequest();

  function notify_me() {
    xhr.open('GET', 'select.php', true);
    xhr.send();

    xhr.onload = function () {
      if (xhr.status == 200) {
        let get_data = JSON.parse(xhr.responseText);
        notify_label.textContent = get_data;
        if (get_data > 0) {
          notify_label.classList.remove('badge-warning');
          notify_label.classList.add('badge-warning');
        } else {
          notify_label.classList.remove('badge-warning');
          notify_label.classList.add('badge-warning');
        }
      }
    }
  }

  function markAsRead() {
    xhr.open('GET', 'mark_as_read.php', true);
    xhr.send();
  }

  function updateNotifications() {
    xhr.open('GET', 'data.php', true);
    xhr.send();
    xhr.onload = function () {
      if (xhr.status == 200) {
        let data = JSON.parse(xhr.responseText);
        if (notify_container.classList.contains('show')) {
          notify_container.innerHTML = '';
          if (data.length > 0) {
            data.forEach(notification => {
              let notificationsHTML = '';

              data.forEach(notification => {
                notificationsHTML += `
    <a href="users.php" class="dropdown-item">
      <span>
        <i class="fas fa-envelope mr-2"></i>${notification.msg}
      </span>
      <span class="float-right text-muted text-sm">${notification.created_at}</span>
    </a>
    <div class="dropdown-divider"></div>`;
              });

              // Add the "Clear Notifications" link after all notifications
              notificationsHTML += `
  <a href="clear_notifications.php" class="dropdown-item">
    Clear Notifications
  </a>`;

              // Update the container's innerHTML once
              notify_container.innerHTML = notificationsHTML;

            });
          } else {
            notify_container.innerHTML = '<p class="dropdown-item">No notifications</p>';
          }
        }
      }
    }
  }

  window.onload = function () {
    notify_me();
    updateNotifications();
    setInterval(notify_me, 1000);
    setInterval(updateNotifications, 1050);

    document.addEventListener('click', function (event) {
      const isClickInsideDropdown = notify_container.contains(event.target);
      const isClickOnNotifyButton = notify_btn.contains(event.target);
      if (!isClickInsideDropdown && !isClickOnNotifyButton) {
        notify_container.classList.remove('show');
      }
    });
  }
  // Call markAsRead function when the notify button is clicked
  notify_btn.addEventListener('click', (e) => {
    e.preventDefault();
    markAsRead();
  });


</script>
<!-- /.navbar -->