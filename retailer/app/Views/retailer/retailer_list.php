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
            <h3 class="mb-0">Retailer List</h3>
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
              <h3 class="card-title">List of Retailer Users</h3>
            </div>
            <div class="card-body">
                <table id="retailerTable" class="table table-responsive table-striped w-100">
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
                        <?php foreach ($retailers as $index =>$retailer): ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td><?= esc($retailer['name']) ?></td>
                                <td><?= esc($retailer['email']) ?></td>
                                <td><?= esc($retailer['mobile']) ?></td>
                                <td><?= $retailer['assigned_keys'] ?? 0 ?></td>
                                <td><?= $retailer['used_keys'] ?? 0 ?></td>
                                <td class="action-btns text-center">
                                    <a href="javascript:void(0)"  class="btn-edit mx-2"  data-id="<?= $retailer['id'] ?>"  data-name="<?= esc($retailer['name']) ?>" data-bs-toggle="modal"  data-bs-target="#editRetailerModal"><i class="bi bi-pencil"></i></a>
                                    <?php if ($retailer['active_status'] == 1): ?>
                                        <a href="javascript:void(0);" style="text-decoration: none;" class="btn-toggle-status" data-id="<?= $retailer['id'] ?>" data-status="0" data-name="<?= esc($retailer['name']) ?>"><span title="Active" class="text-danger">Deactivate</span></a>
                                    <?php else: ?>
                                        <a href="javascript:void(0);" style="text-decoration: none;" class="btn-toggle-status" data-id="<?= $retailer['id'] ?>" data-status="1" data-name="<?= esc($retailer['name']) ?>"><span title="Active" class="text-success">Activate</span></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <!-- Place to show empty message if needed -->
                <div id="emptyTableMessage" class="alert alert-info text-center d-none">
                    No Retailers records available.
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>



    <!-- all model code start here -->
      <!-- Edit retailer Modal -->
      <div class="modal fade" id="editRetailerModal" tabindex="-1" aria-labelledby="editRetailerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <form id="editRetailerForm">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Edit Retailer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <input type="hidden" name="retailer_id" id="retailer_id">
                <div class="mb-3">
                  <label for="retailer_name" class="form-label">Name</label>
                  <input type="text" class="form-control" id="retailer_name" name="retailer_name" required readonly>
                </div>
                <div class="mb-3">
                  <label for="retailer_password" class="form-label">Update Password</label>
                  <input type="password" class="form-control" id="retailer_password" name="retailer_password">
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
        $('#retailer_id').val($(this).data('id'));
        $('#retailer_name').val($(this).data('name'));
        $('#retailer_password').val('');
      });
      var id = '';
      var active_status = '';
      var name = '';
      // Submit form via Ajax
      $('#editRetailerForm').on('submit', function (e) {
        e.preventDefault();
        
        $.ajax({
          url: "<?= base_url('/update_retailer') ?>",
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
          url: '<?= base_url("/toggle_retailer_status") ?>',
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
        const table = $('#retailerTable').DataTable();

        // After table draw, check if there's data
        table.on('draw', function () {
            let dataCount = table.rows({ filter: 'applied' }).data().length;
            
            if (dataCount === 0) {
            $('#retailerTable').parent().hide(); // hide table
            $('#emptyTableMessage').removeClass('d-none'); // show message
            } else {
            $('#retailerTable').parent().show();
            $('#emptyTableMessage').addClass('d-none');
            }
        });

        // Trigger once at start
        table.draw();
        });
    </script>

    <!--end::App Wrapper-->
<?= view('common/footer.php') ?>