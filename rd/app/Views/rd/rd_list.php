<?= view('common/header.php') ?>

<!--begin::App Wrapper-->
  <?= view('common/topbar.php') ?>
  <?= view('common/sidenav.php') ?>
  <main class="app-main p-2">
    <!--begin::App Content Header-->
    <div class="app-content-header">
      <!--begin::Container-->
      <div class="container-fluid">
        <!--begin::Row-->
        <div class="row mb-2">
          <div class="col-sm-12">
            <h3 class="mb-0">RD List</h3>
          </div>
        </div>
        <!--end::Row-->
      </div>
      <!--end::Container-->
      <!--begin::Row-->
      <div class="row">
        <!-- Start col -->
        <div class="col-lg-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">List of RD Users</h3>
            </div>
            <div class="card-body">
                <table id="rdTable" class="table table-responsive table-striped w-100">
                    <thead>
                        <tr>
                            <th>*</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>No Of Assign Key</th>
                            <th>No Of Used Key</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rds as $index =>$rd): ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td><?= esc($rd['name']) ?></td>
                                <td><?= esc($rd['email']) ?></td>
                                <td><?= esc($rd['mobile']) ?></td>
                                <td><?= $rd['assigned_keys'] ?? 0 ?></td>
                                <td><?= $rd['used_keys'] ?? 0 ?></td>
                                <td class="action-btns text-center">
                                    <a href="javascript:void(0)"  class="btn-edit mx-2"  data-id="<?= $rd['id'] ?>"  data-name="<?= esc($rd['name']) ?>" data-bs-toggle="modal"  data-bs-target="#editRDModal"><i class="bi bi-pencil"></i></a>
                                    <?php if ($rd['active_status'] == 1): ?>
                                        <a href="javascript:void(0);" style="text-decoration: none;" class="btn-toggle-status" data-id="<?= $rd['id'] ?>" data-status="0" data-name="<?= esc($rd['name']) ?>"><span title="Active" class="text-danger">Deactivate</span></a>
                                    <?php else: ?>
                                        <a href="javascript:void(0);" style="text-decoration: none;" class="btn-toggle-status" data-id="<?= $rd['id'] ?>" data-status="1" data-name="<?= esc($rd['name']) ?>"><span title="Active" class="text-success">Activate</span></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <!-- Place to show empty message if needed -->
                <div id="emptyTableMessage" class="alert alert-info text-center d-none">
                    No RDs records available.
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>



    <!-- all model code start here -->
      <!-- Edit rd Modal -->
      <div class="modal fade" id="editRDModal" tabindex="-1" aria-labelledby="editRDModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <form id="editRDForm">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Edit RD</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <input type="hidden" name="rd_id" id="rd_id">
                <div class="mb-3">
                  <label for="rd_name" class="form-label">Name</label>
                  <input type="text" class="form-control" id="rd_name" name="rd_name" required readonly>
                </div>
                <div class="mb-3">
                  <label for="rd_password" class="form-label">Update Password</label>
                  <input type="password" class="form-control" id="rd_password" name="rd_password">
                  <small class="text-muted">Leave blank if you don't want to change password.</small>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Update</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </div>
          </form>
        </div>
      </div>
     

    <!-- all model code end here -->
    <script>
      // Prefill modal
      $('.btn-edit').on('click', function () {
        $('#rd_id').val($(this).data('id'));
        $('#rd_name').val($(this).data('name'));
        $('#rd_password').val('');
      });
      var id = '';
      var active_status = '';
      var name = '';
      // Submit form via Ajax
      $('#editRDForm').on('submit', function (e) {
        e.preventDefault();
        
        $.ajax({
          url: "<?= base_url('/update_rd') ?>",
          type: "POST",
          data: $(this).serialize(),
          success: function (response) {
            showFeedbackModal('success', response.message, 'NO');
            if (response.status === 'success') {
              setTimeout(() => location.reload(), 2000);
            }
          },
          error: function () {
            showFeedbackModal('error', 'An error occurred.', 'NO');
          }
        });
      });
      // Toggle Status with confirmation
      $(document).on('click', '.btn-toggle-status', function () {
        id = $(this).data('id');
        active_status = $(this).data('status');
        name = $(this).data('name');

        let action = active_status == 0 ? 'deactivate' : 'activate';

        showFeedbackModal('error',`Are you sure you want to ${action} "${name}"?`, 'Yes')
      });
      
      $('#confirmOkBtn').off('click').on('click', function (e) {
        e.preventDefault();
        $.ajax({
          url: '<?= base_url("/toggle_rd_status") ?>',
          type: 'POST',
          data: {
            id: id,
            status: active_status
          },
          success: function (response) {
            showFeedbackModal('success', response.message, 'NO');
            if (response.status === 'success') {
              setTimeout(() => location.reload(), 2000);
            }
          },
          error: function () {
            showFeedbackModal('error', 'Something went wrong.', 'NO');
          }
        });
      });
    </script>
    <script>
        $(document).ready(function () {
        const table = $('#rdTable').DataTable();

        // After table draw, check if there's data
        table.on('draw', function () {
            let dataCount = table.rows({ filter: 'applied' }).data().length;
            
            if (dataCount === 0) {
            $('#rdTable').parent().hide(); // hide table
            $('#emptyTableMessage').removeClass('d-none'); // show message
            } else {
            $('#rdTable').parent().show();
            $('#emptyTableMessage').addClass('d-none');
            }
        });

        // Trigger once at start
        table.draw();
        });
    </script>

    <!--end::App Wrapper-->
<?= view('common/footer.php') ?>