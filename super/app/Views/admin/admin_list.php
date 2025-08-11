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
          <div class="col-sm-6">
            <h3 class="mb-0">Admin List</h3>
          </div>
          <div class="col-sm-6 text-end">
            <div class="btn btn-success" onclick="location.href='<?= base_url('/create_admin');?>'">Add Admin User</a>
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
              <h3 class="card-title">List of Admin Users</h3>
            </div>
            <div class="card-body">
              <table id="adminTable" class="table table-responsive table-striped w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Employee Id</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $index => $admin): ?>
                      <tr>
                          <td class="text-center"><?= $index + 1 ?></td>
                          <td><?= esc($admin['name']) ?></td>
                          <td><?= esc($admin['email']) ?></td>
                          <td><?= esc($admin['mobile']) ?></td>
                          <td><?= esc($admin['emp_id']) ?></td>
                          <td class="action-btns text-center">
                            <a href="javascript:void(0)"  class="btn-edit mx-2"  data-id="<?= $admin['id'] ?>"  data-name="<?= esc($admin['name']) ?>" data-bs-toggle="modal"  data-bs-target="#editModal"><i class="bi bi-pencil"></i></a>
                            <?php if ($admin['active_status'] == 1): ?>
                              <a href="javascript:void(0);" style="text-decoration: none;" class="btn-toggle-status" data-id="<?= $admin['id'] ?>" data-status="0" data-name="<?= esc($admin['name']) ?>"><span title="Active" class="text-danger">Deactivate</span></a>
                            <?php else: ?>
                              <a href="javascript:void(0);" style="text-decoration: none;" class="btn-toggle-status" data-id="<?= $admin['id'] ?>" data-status="1" data-name="<?= esc($admin['name']) ?>"><span title="Inactive" class="text-success">Activate</span></a>
                            <?php endif; ?>
                          </td>
                      </tr>
                   <?php endforeach; ?>
                </tbody>
            </table>
            <!-- Place to show empty message if needed -->
                <div id="emptyAdminTableMessage" class="alert alert-info text-center d-none">
                    No Supers records available.
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>



    <!-- all model code start here -->
      <!-- Edit Admin Modal -->
      <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <form id="editAdminForm">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Edit Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <input type="hidden" name="admin_id" id="admin_id">
                <div class="mb-3">
                  <label for="admin_name" class="form-label">Name</label>
                  <input type="text" class="form-control" id="admin_name" name="admin_name" required>
                </div>
                <div class="mb-3">
                  <label for="admin_password" class="form-label">New Password</label>
                  <input type="password" class="form-control" id="admin_password" name="admin_password">
                  <small class="text-muted">Leave blank if you don't want to change password.</small>
                </div>
                <div class="mb-3">
                  <label for="admin_password" class="form-label">New Mobile</label>
                  <input type="text" class="form-control" id="admin_mobile" name="admin_mobile">
                  <small class="text-muted">Leave blank if you don't want to change Mobile.</small>
                </div>
                <div class="mb-3">
                  <label for="admin_password" class="form-label">New Employee Id</label>
                  <input type="text" class="form-control" id="admin_emp_id" name="admin_emp_id">
                  <small class="text-muted">Leave blank if you don't want to change Employee Id.</small>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <!-- Add Admin Modal -->


    <!-- all model code end here -->
    <script>
      // Prefill modal
      $('.btn-edit').on('click', function () {
        $('#admin_id').val($(this).data('id'));
        $('#admin_name').val($(this).data('name'));
        $('#admin_password').val('');
      });

      // Submit form via Ajax
      $('#editAdminForm').on('submit', function (e) {
        e.preventDefault();
        
        $.ajax({
          url: "<?= base_url('/update') ?>",
          type: "POST",
          data: $(this).serialize(),
          success: function (response) {
            showFeedbackModal('success', response.message, 'Yes');
            if (response.status === 'success') {
              setTimeout(() => location.reload(), 2000);
            }
          },
          error: function () {
            showFeedbackModal('error', 'An error occurred.', 'NO');
          }
        });
      });
      var id = '';
      var active_status = '';
      var name = '';
      // Toggle Status with confirmation
      $(document).on('click', '.btn-toggle-status', function () {
        id = $(this).data('id');
        active_status = $(this).data('status');
        name = $(this).data('name');

        let action = active_status == 0 ? 'deactivate' : 'activate';
        showFeedbackModal('error',`Are you sure you want to ${action} "${name}"?`, 'Yes');
      });

      $('#confirmOkBtn').off('click').on('click', function (e){
        e.preventDefault();
        $.ajax({
          url: '<?= base_url("/toggle_status") ?>',
          type: 'POST',
          data: {
            id: id,
            status: active_status
          },
          success: function (response) {
            showFeedbackModal('success', response.message, 'Yes');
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
        const table = $('#adminTable').DataTable();

        // After table draw, check if there's data
        table.on('draw', function () {
          let dataCount = table.rows({ filter: 'applied' }).data().length;
          
          if (dataCount === 0) {
            $('#adminTable').parent().hide(); // hide table
            $('#emptyAdminTableMessage').removeClass('d-none'); // show message
          } else {
            $('#adminTable').parent().show();
            $('#emptyAdminTableMessage').addClass('d-none');
          }
        });

        // Trigger once at start
        table.draw();
      });
    </script>

    <!--end::App Wrapper-->
<?= view('common/footer.php') ?>