<?= view('common/header') ?>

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
                <h3 class="mb-0">Keys List</h3>
              </div>
              <div class="col-sm-6 text-end">
                <div class="btn btn-success" onclick="location.href='<?= base_url('/create_key');?>'">Create/Assign Keys</a>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <div class="row">
            <!-- Start col -->
            <div class="col-lg-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">List of Keys</h3>
                </div>
                <div class="card-body">
                    <table id="keyTable" class="table table-responsive table-striped w-100">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Key</th>
                                <th>Super Name</th>
                                <th>Admin Name</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($keys as $index =>$key):?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><?= esc($key['license_key']) ?></td>
                                    <td><?= esc($key['super_name']) ?></td>
                                    <td><?= esc($key['admin_name']) ?></td>
                                    <td><?= esc($key['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <!-- Place to show empty message if needed -->
                    <div id="emptyKeyTableMessage" class="alert alert-info text-center d-none">
                        No Keys records available.
                    </div>
                </div>
              </div>
            </div>
          </div>
          <!--end::Container-->
        </div>
    </main>

    <script>
        $(document).ready(function () {
        const table = $('#keyTable').DataTable();

        // After table draw, check if there's data
        table.on('draw', function () {
            let dataCount = table.rows({ filter: 'applied' }).data().length;
            
            if (dataCount === 0) {
            $('#keyTable').parent().hide(); // hide table
            $('#emptyKeyTableMessage').removeClass('d-none'); // show message
            } else {
            $('#keyTable').parent().show();
            $('#emptyKeyTableMessage').addClass('d-none');
            }
        });

        // Trigger once at start
        table.draw();
        });
    </script>
    <!--end::App Wrapper-->
<?= view('common/footer.php') ?>

