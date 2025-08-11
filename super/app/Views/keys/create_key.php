<?= view('common/header.php') ?>

<!--begin::App Wrapper-->
    <?= view('common/topbar.php') ?>
    <?= view('common/sidenav.php') ?>
    <main class="app-main p-2">
        <!--begin::App Content Header-->
        <div class="app-content-header">
             <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 1-->
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3><?= esc($total_purchased) ?></h3>
                    <p>Keys Purchesed</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
                  </svg>
                </div>
                <!--end::Small Box Widget 1-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 2-->
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <h3><?= esc($total_assigned) ?><sup class="d-none fs-5">%</sup></h3>
                    <p>Keys Assigned</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path  d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
                  </svg>
                </div>
                <!--end::Small Box Widget 2-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 2-->
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <h3><?= esc($total_used) ?><sup class="d-none fs-5">%</sup></h3>
                    <p>Keys Used</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path  d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
                  </svg>
                </div>
                <!--end::Small Box Widget 2-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 3-->
                <div class="small-box text-bg-warning">
                  <div class="inner">
                    <h3><?= esc($balance_keys) ?></h3>
                    <p>Keys Balance</p>
                  </div>
                   <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path clip-rule="evenodd" fill-rule="evenodd" d="M2.25 13.5a8.25 8.25 0 018.25-8.25.75.75 0 01.75.75v6.75H18a.75.75 0 01.75.75 8.25 8.25 0 01-16.5 0z"></path>
                    <path clip-rule="evenodd" fill-rule="evenodd" d="M12.75 3a.75.75 0 01.75-.75 8.25 8.25 0 018.25 8.25.75.75 0 01-.75.75h-7.5a.75.75 0 01-.75-.75V3z"></path>
                  </svg>
                </div>
                <!--end::Small Box Widget 3-->
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
        </div>
            <!--begin::Container-->
            <div class="container-fluid">
            <!--begin::Row-->
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Create & Assign Key</h3>
                </div>
                <div class="col-sm-6 text-end">
                    <div class="btn btn-success" onclick="location.href='<?= base_url('/download_all_keys');?>'"><i class="bi bi-download me-1"></i> Download All Keys CSV</a>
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
                            <h3 class="card-title">Complete Key & User Deatils:</h3>
                        </div>
                        <div class="card-body">
                            <!-- Select rd -->
                            <div class="mb-3">
                                <label for="rdSelect" class="form-label">Select RD User</label>
                                <select class="form-select" id="rdSelect">
                                    <option value="">-- Select RD --</option>
                                    <?php foreach ($rds as $rd): ?>
                                        <option value="<?= $rd['id'] ?>" data-name="<?= $rd['name'] ?>" data-address="<?= $rd['address'] ?>" data-state="<?= $rd['city'] ?>" data-assigned="<?= $rd['assigned_keys'] ?? 0 ?>" data-used="<?= $rd['used_keys'] ?? 0 ?>">
                                            <?= $rd['name'] ?> (<?= $rd['email'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="retailersSelect" class="form-label">Select Retailer User</label>
                                <select class="form-select" id="retailersSelect">
                                    <option value="">-- Select Retailer --</option>
                                    <?php foreach ($retailers as $retailer): ?>
                                        <option value="<?= $retailer['id'] ?>" data-name="<?= $retailer['name'] ?>" data-address="<?= $retailer['address'] ?>" data-state="<?= $retailer['city'] ?>" data-assigned="<?= $retailer['assigned_keys'] ?? 0 ?>" data-used="<?= $retailer['used_keys'] ?? 0 ?>">
                                            <?= $retailer['name'] ?> (<?= $retailer['email'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- User Details Table -->
                            <table class="table table-bordered mb-4" id="userDetails" style="display: none;">
                                <thead class="table-secondary">
                                    <tr><th>Name</th> <th>Address</th> <th>State</th> <th>Assigned Keys</th> <th>Used Keys</th> </tr>
                                </thead>
                                <tbody>
                                    <tr> <td id="u_name"></td> <td id="u_address"></td> <td id="u_state"></td> <td id="u_assigned"></td> <td id="u_used"></td> </tr>
                                </tbody>
                            </table>

                            <!-- Key Form -->
                            <form id="keyForm">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Enter No of Keys</label>
                                        <input type="number" name="key_quantity" id="key_quantity" class="form-control" min="1" max="<?= $balance_keys;?>" required />
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-key-fill me-1"></i> Assign Keys
                                    </button>
                                    <span id="loader" class="ms-3" style="display: none;">
                                        <span class="spinner-border spinner-border-sm"></span> Generating...
                                    </span>
                                </div>
                            </form>
                            <input type="hidden" id="assign_user_id" value="">      
                            <input type="hidden" name="user_id" id="user_id" />
                            <input type="hidden" name="user_role" id="user_role" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const qtyInput = document.querySelector('input[name="key_quantity"]');
            const maxQty = <?= isset($balance_keys) ? (int)$balance_keys : 0 ?>;
        
            qtyInput.addEventListener('input', function () {
                let enteredValue = parseInt(this.value);
                if (isNaN(enteredValue) || enteredValue < 1) {
                    this.value = '';
                } else if (enteredValue > maxQty) {
                    this.value = maxQty;
                }
            });
        });

        const rdSelect = document.getElementById('rdSelect');
        const retailersSelect = document.getElementById('retailersSelect');
        const userDetails = document.getElementById('userDetails');

        rdSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            console.log(selected.value);
            const id = selected.value;

            if (!id) {
                userDetails.style.display = 'none';
                return;
            }

            document.getElementById('user_id').value = id;
            document.getElementById('user_role').value ="rd";
            document.getElementById('assign_user_id').value = id;
            document.getElementById('u_name').textContent = selected.dataset.name;
            document.getElementById('u_address').textContent = selected.dataset.address;
            document.getElementById('u_state').textContent = selected.dataset.state;
            document.getElementById('u_assigned').textContent = selected.dataset.assigned || 0;
            document.getElementById('u_used').textContent = selected.dataset.used || 0;

            userDetails.style.display = '';
        });
    
         retailersSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const id = selected.value;

            if (!id) {
                userDetails.style.display = 'none';
                return;
            }

            document.getElementById('user_id').value = id;
            document.getElementById('user_role').value ="retailer"
            document.getElementById('assign_user_id').value = id;
            document.getElementById('u_name').textContent = selected.dataset.name;
            document.getElementById('u_address').textContent = selected.dataset.address;
            document.getElementById('u_state').textContent = selected.dataset.state;
            document.getElementById('u_assigned').textContent = selected.dataset.assigned || 0;
            document.getElementById('u_used').textContent = selected.dataset.used || 0;

            userDetails.style.display = '';
        });
    
         $(document).ready(function () {
            document.getElementById('keyForm').addEventListener('submit', async function (e) {
                e.preventDefault();
                document.getElementById('loader').style.display = 'inline-block';
                const rdId = $('#rdSelect').val();
                const retailerId = $('#retailersSelect').val();
                const keys = $('#key_quantity').val();
               
                // Validation: Only one must be selected
                if ((rdId && retailerId) || (!rdId && !retailerId)) {
                    document.getElementById('loader').style.display = 'none';
                    showFeedbackModal('error', 'Please select either RD or Retailer (not both).', 'NO');
                    return;
                }
                if (keys < 0) {
                    document.getElementById('loader').style.display = 'none';
                    showFeedbackModal('error', 'No keys generated. Please generate keys first.', 'NO');
                    return;
                }
    
                // Assign correct user ID & role
                const selectedId = rdId || retailerId;
                const role = rdId ? 'rd' : 'retailer';
                // $('#assign_user_id').val(selectedId); // For form use if needed
        
                // AJAX call
                $.ajax({
                    url: '<?= base_url('/assign_keys_to_user') ?>',
                    method: 'POST',
                    data: {
                        user_id: $('#user_id').val(),
                        user_role: $('#user_role').val(),
                        keys: keys
                    },
                    success: function (res) {
                        if (res.success) {
                            document.getElementById('loader').style.display = 'none';
                            showFeedbackModal('success', res.message, 'NO');
                            setTimeout(() => location.reload(), 2000);
                        } else {
                            document.getElementById('loader').style.display = 'none';
                            showFeedbackModal('error', res.message, 'NO');
                        }
                    },
                    error: function () {
                        document.getElementById('loader').style.display = 'none';
                        showFeedbackModal('error', 'Failed to assign keys. Please try again.', 'NO');
                    }
                });
            });
        });
    </script>
<?= view('common/footer.php') ?>