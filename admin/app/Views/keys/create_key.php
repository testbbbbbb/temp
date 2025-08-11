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
                            <!-- Select Super -->
                            <div class="mb-3">
                                <label for="superSelect" class="form-label">Select Super User</label>
                                <select class="form-select" id="superSelect">
                                    <option value="">-- Select Super --</option>
                                    <?php foreach ($supers as $super): ?>
                                        <option value="<?= $super['id'] ?>" data-name="<?= $super['name'] ?>" data-address="<?= $super['business_address'] ?>" data-state="<?= $super['state'] ?>" data-assigned="<?= $super['assigned_keys'] ?? 0 ?>" data-used="<?= $super['used_keys'] ?? 0 ?>">
                                            <?= $super['name'] ?> (<?= $super['email'] ?>)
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
                                <input type="hidden" name="super_id" id="super_id" />

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Enter No of Keys</label>
                                        <input type="number" name="key_quantity" class="form-control" min="1" max="100000" required />
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Total Amount</label>
                                        <input type="number" name="amount" class="form-control" required />
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Prefix (2 letters)</label>
                                        <input type="text" name="prefix" class="form-control" maxlength="2" required />
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-lightning-fill me-1"></i> Generate Keys
                                    </button>
                                    <span id="loader" class="ms-3" style="display: none;">
                                        <span class="spinner-border spinner-border-sm"></span> Generating...
                                    </span>
                                </div>
                            </form>
                            <input type="hidden" id="assign_user_id" value="">      
                            <!-- Key Result -->
                            <div id="resultSection" class="mt-5" style="display: none;">
                                <div class="alert alert-success" id="resultMsg"></div>

                                <button id="downloadBtn" class="btn btn-success me-2" disabled>
                                    <i class="bi bi-download me-1"></i> Download CSV
                                </button>

                                <button class="btn btn-success" id="assignKeysBtn">
                                    <i class="bi bi-send-check me-1"></i> Assign to Super
                                </button>

                                <table class="d-none table table-striped mt-3" id="keyTable">
                                    <thead>
                                        <tr><th>#</th><th>Key</th></tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.querySelector('input[name="key_quantity"]').addEventListener('input', function () {
            if (parseInt(this.value) > 5000) {
                this.value = 5000;
            }
        });

        const superSelect = document.getElementById('superSelect');
        const userDetails = document.getElementById('userDetails');

        superSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const id = selected.value;

            if (!id) {
                userDetails.style.display = 'none';
                return;
            }

            document.getElementById('super_id').value = id;
            document.getElementById('assign_user_id').value = id;
            document.getElementById('u_name').textContent = selected.dataset.name;
            document.getElementById('u_address').textContent = selected.dataset.address;
            document.getElementById('u_state').textContent = selected.dataset.state;
            document.getElementById('u_assigned').textContent = selected.dataset.assigned || 0;
            document.getElementById('u_used').textContent = selected.dataset.used || 0;

            userDetails.style.display = '';
        });

        document.getElementById('keyForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);

            document.getElementById('loader').style.display = 'inline-block';

            const res = await fetch('<?= base_url('/generate_keys') ?>', {
                method: 'POST',
                body: formData
            });

            const data = await res.json();
            document.getElementById('loader').style.display = 'none';

            if (data.success) {
                const tbody = document.querySelector('#keyTable tbody');
                tbody.innerHTML = '';
                data.keys.forEach((key, idx) => {
                    const tr = document.createElement('tr');
                    tr.classList.add('generated-key-row'); // ✅ Add class
                    tr.setAttribute('data-key', key);
                    tr.innerHTML = `<td>${idx + 1}</td><td>${key}</td>`;
                    tbody.appendChild(tr);
                });

                document.getElementById('resultMsg').textContent = data.message;
                document.getElementById('resultSection').style.display = '';
                document.getElementById('downloadBtn').disabled = false;
                document.getElementById('downloadBtn').dataset.csvUrl = data.csv_url;
            } else {
                showFeedbackModal('error', data.message || 'Key generation failed', 'NO');
            }
        });

        document.getElementById('downloadBtn').addEventListener('click', function () {
            if (this.dataset.csvUrl) {
                window.open(this.dataset.csvUrl, '_blank');
            } else {
                showFeedbackModal('error', 'CSV file not ready yet.', 'NO');
            }
        });

        $('#assignKeysBtn').on('click', function () {
            const userId = $('#assign_user_id').val();
            const keys = [];

            // Get keys from response OR table list
            $('.generated-key-row').each(function () {
                const key = $(this).data('key');
                keys.push(key);
            });

            if (!userId || keys.length === 0) {
                showFeedbackModal('error', 'Please select a user and generate keys first.', 'NO');
                return;
            }

            $.ajax({
                url: '<?= base_url('/assign_keys_to_user') ?>',
                method: 'POST',
                data: {
                    assign_user_id: userId,
                    keys: keys
                },
                success: function (res) {
                    if (res.success) {
                        showFeedbackModal('success', res.message);
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        showFeedbackModal('error', res.message, 'NO');
                    }
                },
                error: function () {
                    showFeedbackModal('error', 'Failed to assign keys. Please try again.', 'NO');
                }
            });
        });
    </script>
<?= view('common/footer.php') ?>