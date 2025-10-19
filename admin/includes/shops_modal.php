<!-- Approve -->
<div class="modal fade" id="approve">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><b>Confirmation</b></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to approve this shop?</p>
        <form id="approveForm" action="shops_approve.php" method="POST">
          <input type="hidden" id="approveUserId" name="id">
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal"><i
            class="fa fa-close"></i> Cancel</button>
        <button type="submit" class="btn btn-success btn-flat" form="approveForm" name="approve"><i
            class="fa fa-check-square-o"></i> Approve</button>
      </div>
    </div>
  </div>
</div>


<!-- Deny -->
<div class="modal fade" id="denied">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><b>Confirmation</b></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to block this user?</p>
        <form id="denyForm" action="shops_deny.php" method="POST">
          <input type="hidden" id="denyUserId" name="id"> <!-- Ensure this input is inside the form -->
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal"><i
            class="fa fa-close"></i> Cancel</button>
        <button type="submit" class="btn btn-danger btn-flat" form="denyForm" name="deny"><i class="fa fa-ban"></i>
          Block</button> <!-- Specify form attribute -->
      </div>
    </div>
  </div>
</div>

<!-- Activate -->
<div class="modal fade" id="activate">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><b>Activating...</b></h4>
      </div>
      <div class="modal-body">
        <form class="form-horizontal" method="POST" action="shops_activate.php">
          <input type="hidden" class="userid" name="id">
          <div class="text-center">
            <p>ACTIVATE USER</p>
            <h2 class="bold fullname"></h2>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal"><i
            class="fa fa-close"></i> Close</button>
        <button type="submit" class="btn btn-success btn-flat" name="activate"><i class="fa fa-check"></i>
          Activate</button>
        </form>
      </div>
    </div>
  </div>
</div>