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
                <h3 class="mb-0">Create Admin Account</h3>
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
                        <h3 class="card-title">Fill Admin User Deatils:</h3>
                    </div>
                    <div class="card-body">
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                        <?php endif; ?>

                        <?php if (isset($validation)): ?>
                            <div class="alert alert-danger"><?= $validation->listErrors() ?></div>
                        <?php endif; ?>
                        <form action="<?= base_url('/add_user') ?>" method="post">
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-person-fill"></i> Name</label>
                                    <input type="text" name="name" class="form-control" required placeholder="Enter User Name">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-phone-fill"></i> Mobile</label>
                                    <input type="text" name="mobile" class="form-control" required placeholder="Enter Mobile Number">
                                </div>
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-credit-card-2-front-fill"></i>Employee Id</label>
                                    <input type="text" name="emp_id" class="form-control" required placeholder="Enter PAN Employee Id">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-envelope-fill"></i> Email</label>
                                    <input type="email" name="email" class="form-control" required placeholder="Enter Email Address">
                                </div>
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-lock-fill"></i>Password</label>
                                    <input type="text" name="password" class="form-control" required placeholder="Enter PAN Password">
                                </div>
                            </div>

                            
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Create Admin
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </main>
<?= view('common/footer.php') ?>