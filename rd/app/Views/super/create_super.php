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
                <h3 class="mb-0">Create Super</h3>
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
                        <h3 class="card-title">Fill Super User Deatils:</h3>
                    </div>
                    <div class="card-body">
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                        <?php endif; ?>

                        <?php if (isset($validation)): ?>
                            <div class="alert alert-danger"><?= $validation->listErrors() ?></div>
                        <?php endif; ?>
                        <form action="<?= base_url('/add_super') ?>" method="post">
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-person-fill"></i> Name</label>
                                    <input type="text" name="name" class="form-control" required placeholder="Enter User Name">
                                </div>
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-phone-fill"></i> Mobile</label>
                                    <input type="text" name="mobile" class="form-control" required placeholder="Enter Mobile Number">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-credit-card-2-front-fill"></i> PAN No</label>
                                    <input type="text" name="panno" class="form-control" required placeholder="Enter PAN Number">
                                </div>
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-envelope-fill"></i> Email</label>
                                    <input type="email" name="email" class="form-control" required placeholder="Enter Email Address">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-briefcase-fill"></i> Business Name</label>
                                <input type="text" name="business_name" class="form-control" required placeholder="Enter Business Name">
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-geo-alt-fill"></i> Business Address</label>
                                <textarea name="business_address" class="form-control" rows="2" required placeholder="Enter Business Address"></textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-building"></i> City</label>
                                    <input type="text" name="city" class="form-control" required placeholder="Enter City">
                                </div>
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-flag-fill"></i> State</label>
                                    <input type="text" name="state" class="form-control" required placeholder="Enter State">
                                </div>
                            </div>

                            <h5 class="mt-4">Admin Details</h5>
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-person-circle"></i> Admin Name</label>
                                    <input type="text" readonly name="admin_name" value="<?= esc($admin_name) ?>" class="form-control" required placeholder="Enter Admin Name" style=" cursor: no-drop; ">
                                </div>
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-hash"></i> Employee ID</label>
                                    <input type="text" readonly name="admin_id" value="<?= esc($admin_id) ?>" class="form-control" required placeholder="Enter Employee ID" style=" cursor: no-drop; ">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Create Super
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </main>
<?= view('common/footer.php') ?>