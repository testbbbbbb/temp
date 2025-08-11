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
              <h3 class="card-title">List of Loan Users</h3>
            </div>
            <div class="card-body">
              <table id="adminTable" class="table table-responsive table-striped w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Principal Amount</th>
                        <th>License Key</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $index => $admin): ?>
                      <tr>
                          <td class="text-center"><?= $index + 1 ?></td>
                          <td><?= esc($admin['name']) ?></td>
                          <td><?= esc($admin['email']) ?></td>
                          <td><?= esc($admin['contact']) ?></td>
                          <td><?= esc($admin['principal_amount']) ?></td>
                          <td><?= esc($admin['license_key']) ?></td>
                          <td><?= esc($admin['status']) ?></td>
                          <td class="action-btns text-center">
                            <?php if ($admin['mobile_status'] == 1): ?>
                                <a href="javascript:void(0);" style="text-decoration: none;" class="btn-toggle-status" data-id="<?= $admin['id'] ?>" data-status="0" data-name="<?= esc($admin['name']) ?>"><span title="Active" class="text-danger">Deactivate</span></a>
                            <?php else: ?>
                                <a href="javascript:void(0);" style="text-decoration: none;" class="btn-toggle-status" data-id="<?= $admin['id'] ?>" data-status="1" data-name="<?= esc($admin['name']) ?>"><span title="Active" class="text-success">Activate</span></a>
                            <?php endif; ?>
                        </td>
                      </tr>
                   <?php endforeach; ?>
                </tbody>
            </table>
            <!-- Place to show empty message if needed -->
                <div id="emptyAdminTableMessage" class="alert alert-info text-center d-none">
                    No Loan records available.
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>




  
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
          url: '<?= base_url("/toggle_mobile_status") ?>',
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

    <!--end::App Wrapper-->
<?= view('common/footer.php') ?>