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
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Address</th>
                        <th>State</th>
                        <th>Keys Assign</th>
                        <th>Keys Use</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rds as $index => $rd): ?>
                      <tr>
                          <td class="text-center"><?= $index + 1 ?></td>
                          <td><?= esc($rd['name']) ?></td>
                          <td><?= esc($rd['email']) ?></td>
                          <td><?= esc($rd['mobile']) ?></td>
                          <td><?= esc($rd['address']) ?></td>
                          <td><?= esc($rd['state']) ?></td>
                          <td><?= esc($rd['assigned_keys']) ?></td>
                          <td><?= esc($rd['used_keys']) ?></td>
                          <td class="action-btns text-center">
                            <!--<a href="javascript:void(0)"  class="btn-edit mx-2"  data-id="<?= $rd['id'] ?>"  data-name="<?= esc($rd['name']) ?>" data-bs-toggle="modal"  data-bs-target="#editModal"><i class="bi bi-pencil"></i></a>-->
                            <?php if ($rd['active_status'] == 1): ?>
                              <a href="javascript:void(0);" style="text-decoration: none;"><span title="Active" class="text-danger">Deactivate</span></a>
                            <?php else: ?>
                              <a href="javascript:void(0);" style="text-decoration: none;"><span title="Inactive" class="text-success">Activate</span></a>
                            <?php endif; ?>
                          </td>
                      </tr>
                   <?php endforeach; ?>
                </tbody>
            </table>
            <!-- Place to show empty message if needed -->
                <div id="emptyrdTableMessage" class="alert alert-info text-center d-none">
                    No RDs records available.
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

    <script>
      $(document).ready(function () {
        const table = $('#rdTable').DataTable();

        // After table draw, check if there's data
        table.on('draw', function () {
          let dataCount = table.rows({ filter: 'applied' }).data().length;
          
          if (dataCount === 0) {
            $('#rdTable').parent().hide(); // hide table
            $('#emptyrdTableMessage').removeClass('d-none'); // show message
          } else {
            $('#rdTable').parent().show();
            $('#emptyrdTableMessage').addClass('d-none');
          }
        });

        // Trigger once at start
        table.draw();
      });
    </script>

    <!--end::App Wrapper-->
<?= view('common/footer.php') ?>