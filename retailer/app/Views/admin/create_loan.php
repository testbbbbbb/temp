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
                <h3 class="mb-0">Create New Loan</h3>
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
                        <h3 class="card-title">Fill Customer Deatils:</h3>
                    </div>
                    <div class="card-body">
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                        <?php endif; ?>

                        <?php if (isset($validation)): ?>
                            <div class="alert alert-danger"><?= $validation->listErrors() ?></div>
                        <?php endif; ?>
                        <form id="getLoanDetails">
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-person-fill"></i> Name</label>
                                    <input type="text" name="name" id="name" class="form-control" required placeholder="Enter Name">
                                </div>
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-envelope-fill"></i> E-mail</label>
                                    <input type="text" name="email" id="email" class="form-control" required placeholder="Enter E-mail">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-phone-fill"></i> Contact</label>
                                    <input type="text" name="contact" id="contact" class="form-control" required placeholder="Enter Mobile Number">
                                </div>
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-card-fill"></i> PanCard No</label>
                                    <input type="text" name="pan" id="pan" class="form-control" required placeholder="Enter PanCard Number">
                                </div>
                                <div class="col">
                                    <label class="form-label"><i class="bi bi-card-fill"></i> Aadhar No</label>
                                    <input type="text" name="aadhar"  id="aadhar" class="form-control" required placeholder="Enter Aadhar Number">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-info-square-fill"></i> Get Details
                            </button>
                        </form>
                        <!-- User Details Table -->
                        <div class="mt-4" id="userDetails" style="display: none;">
                            <table class="table table-bordered mb-4" id="UserTable">
                                <thead class="table-secondary">
                                    <tr><th>Name</th> <th>Loan Amount</th> <th>status</th></tr>
                                </thead>
                                <tbody>
                                    
                                </tbody>
                            </table>
                            <button type="button" onclick="NextForm()" class="btn btn-success">
                                <i class="bi bi-circle-fill"></i> Click here to Continue 
                            </button>
                            <button type="button" onClick="window.location.reload();" class="btn btn-danger">
                                <i class="bi bi-x-circle-fill"></i> Reject
                            </button>
                        </div>
                        
                        <!-- payment Details Table -->
                        <div class="mt-4" id="userPaymentDetails" style="display: none;">
                            <form id="getPaymentDetails">
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"><i class="bi bi-money-fill"></i> Principle Amount</label>
                                        <input type="text" name="principal_amount" id="principal_amount" class="form-control" required placeholder="Enter Principle Amount">
                                    </div>
                                    <div class="col">
                                        <label class="form-label"><i class="bi bi-money-fill"></i> No Of EMI </label>
                                        <select name="no_of_emi" id="no_of_emi" class="form-control" required>
                                            <option value="0">--Select--</option>
                                            <option value="1">1</option>
                                            <option value="3">3</option>
                                            <option value="6">6</option>
                                            <option value="12">12</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-info-square-fill"></i> Calculate EMI
                                </button>
                                <div id="emiresult" style="margin-top: 20px;"></div>
                            </form>
                        </div>
                        
                        <!-- remaining Details Table -->
                        <div class="mt-4" id="userremaintDetails" style="display: none;">
                            <form id="submitDetails">
                                <label class="form-label">Phone Details</label>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"><i class="bi bi-mobile-fill"></i> Select Brand</label>
                                        <select name="mobile_brand" id="mobile_brand" class="form-control" required>
                                            <option value="0">--Select Brand--</option>
                                            <option value="Apple">Apple</option>
                                            <option value="Oppo">Oppo</option>
                                            <option value="One Plus">One Plus</option>
                                            <option value="Samsung ">Samsung </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"><i class="bi bi-mobile-fill"></i> Model</label>
                                        <input type="text" name="mobile_model" id="mobile_model" class="form-control" required placeholder="Enter Model Name">
                                    </div>
                                    <div class="col">
                                        <label class="form-label"><i class="bi bi-mobile-fill"></i> IMEI No</label>
                                        <input type="text" name="imei" id="imei" class="form-control" required placeholder="Enter IMEI Number">
                                    </div>
                                </div>
                                <label class="form-label">Upload Documents</label>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"><i class="bi bi-mobile-fill"></i> Upload Pan</label>
                                        <input type="file" name="pan_file" id="pan_file" class="form-control" required>
                                    </div>
                                    <div class="col">
                                        <label class="form-label"><i class="bi bi-mobile-fill"></i> Upload Addhar</label>
                                        <input type="file" name="aadhar_file" id="aadhar_file" class="form-control" required>
                                    </div>
                                     <div class="col">
                                        <label class="form-label"><i class="bi bi-mobile-fill"></i> Upload Concent Form</label>
                                        <input type="file" name="consent_file" id="consent_file" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"><i class="bi bi-mobile-fill"></i> Kit No</label>
                                        <input type="text" name="license_key" id="license_key" class="form-control" required readonly value="<?= esc($key);?>">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-circle-fill"></i> Submit
                                </button>
                                <span id="loader" class="ms-3" style="display: none;">
                                    <span class="spinner-border spinner-border-sm"></span> Processing...
                                </span>
                            </form>
                        </div>
                        
                    </div>
                </div>
            </div>
            </div>
        </div>
    </main>
    <script>
        function NextForm(){
             $('#userPaymentDetails').show();
        }
        document.getElementById('getLoanDetails').addEventListener('submit', function (e) {
            e.preventDefault(); // Prevent page refresh
        
            const pan = document.getElementById('pan').value.trim();
            const userDetails = document.getElementById('userDetails');
            const tbody = document.querySelector('#UserTable tbody');
            tbody.innerHTML = ''; // clear previous rows
        
            $.ajax({
                url: '<?= base_url('/get_loans_by_pan') ?>',
                method: 'POST',
                data: {
                    pan: pan
                },
                success: function (res) {
                    userDetails.style.display = 'block';
                    if (res.status === 'success') {
                        if (res.data.length > 0) {
                            res.data.forEach(loan => {
                                const tr = document.createElement('tr');
                                tr.innerHTML = `
                                    <td>${loan.name}</td>
                                    <td>${loan.principal_amount}</td>
                                    <td>${loan.status}</td>
                                `;
                                tbody.appendChild(tr);
                            });
                        } else {
                            const tr = document.createElement('tr');
                            tr.innerHTML = `<td colspan="3">${res.message}</td>`;
                            tbody.appendChild(tr);
                        }
                    } else {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `<td colspan="3">${res.message}</td>`;
                        tbody.appendChild(tr);
                    }
                },
                error: function () {
                    showFeedbackModal('error', 'Failed to get details. Please try again.', 'NO');
                }
            });
        });
        
        document.getElementById('getPaymentDetails').addEventListener('submit', function (e) {
            e.preventDefault(); // Prevent page refresh
        
            const amt = parseFloat(document.getElementById('principal_amount').value.trim());
            const emi = parseInt(document.getElementById('no_of_emi').value);
        
            const emiResultDiv = document.getElementById('emiresult');
            emiResultDiv.innerHTML = '';
        
            if (!amt || amt <= 0 || !emi || emi <= 0) {
                showFeedbackModal('error', 'Please enter valid principal amount and EMI.', 'NO');
                return;
            }
        
            const monthlyEmi = (amt / emi).toFixed(2);
        
            let html = `
                <h5 class="text-success">Monthly EMI Breakdown:</h5>
                <ul class="list-group">
                    <li class="list-group-item">Monthly EMI: <strong>₹${monthlyEmi}</strong></li>
                    <li class="list-group-item">Total Months: <strong>${emi}</strong></li>
                    <li class="list-group-item">Total Payable: <strong>₹${amt}</strong></li>
                </ul>
            `;
        
            emiResultDiv.innerHTML = html;
            $('#userremaintDetails').show();
        });
        
        document.getElementById('submitDetails').addEventListener('submit', function(e) {
            e.preventDefault();
            document.getElementById('loader').style.display = 'inline-block';
            const form = document.getElementById('submitDetails');
            const formData = new FormData(form);
            
            formData.append("name", $('#name').val());
            formData.append("email", $('#email').val());
            formData.append("contact", $('#contact').val());
            formData.append("pan", $('#pan').val());
            formData.append("aadhar", $('#aadhar').val());
            formData.append("principal_amount", $('#principal_amount').val());
            formData.append("no_of_emi", $('#no_of_emi').val());
            
            fetch('<?= base_url("/submit_loan") ?>', {
                method: 'POST',
                body: formData
            }).then(res => res.text()).then(res => {
                showFeedbackModal('success', 'Loan details submitted successfully!', 'NO');
                document.getElementById('loader').style.display = 'none';
                 setTimeout(() => location.reload(), 2000);
                // window.location.reload();
            }).catch(err => {
                showFeedbackModal('error', 'Failed to submit', 'NO');
                document.getElementById('loader').style.display = 'none';
            });
        });
</script>
    </script>
<?= view('common/footer.php') ?>