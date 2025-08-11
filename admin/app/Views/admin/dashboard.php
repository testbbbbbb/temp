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
            <div class="row">
              <div class="col-sm-12">
                <h3 class="mb-0">Dashboard</h3>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col ">
                <!--begin::Small Box Widget 1-->
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3><?= esc($keys_sold) ?></h3>
                    <p>Keys Sold</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
                  </svg>
                </div>
                <!--end::Small Box Widget 1-->
              </div>
              <div class="col">
                <!--begin::Small Box Widget 3-->
                <div class="small-box text-bg-info text-white">
                  <div class="inner">
                    <h3><?= esc($superKey) ?></h3>

                    <p>Super Keys</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
                  </svg>
                </div>
                <!--end::Small Box Widget 3-->
              </div>
              <!--end::Col-->
              <!--end::Col-->
              <div class="col">
                <!--begin::Small Box Widget 3-->
                <div class="small-box text-bg-warning text-white">
                  <div class="inner">
                    <h3><?= esc($rdKey) ?></h3>

                    <p>RD Keys</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
                  </svg>
                </div>
                <!--end::Small Box Widget 3-->
              </div>
              <!--end::Col-->
              <div class="col">
                <!--begin::Small Box Widget 4-->
                <div class="small-box text-bg-danger">
                  <div class="inner">
                    <h3><?= esc($retailerkey) ?></h3>

                    <p>Retailers Keys</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
                  </svg>
                </div>
                <!--end::Small Box Widget 4-->
              </div>
              <!--end::Col-->
               <div class="col">
                <!--begin::Small Box Widget 2-->
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <h3><?= esc($keys_used) ?><sup class="d-none fs-5">%</sup></h3>

                    <p>Keys Activated</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
                  </svg>
                </div>
                <!--end::Small Box Widget 2-->
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
          </div>
          <div class="row">
            <!-- Start col -->
            <div class="col-lg-6">
              <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <strong><i class="bi bi-pie-chart-fill me-2"></i>Key Distribution</strong>
                </div>
                <div class="card-body">
                  <div style="height: 300px;">
                    <canvas id="keyPieChart"></canvas>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <strong><i class="bi bi-person-lines-fill me-2"></i>Active User Types</strong>
                </div>
                <div class="card-body">
                  <div style="height: 300px;">
                    <canvas id="userTypePieChart"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <!-- Start col -->
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Key Generation Trends</h5>
                  <div class="d-flex justify-content-end mb-3">
                    <button class="btn btn-outline-primary me-2" onclick="loadChart('daily')">Daily</button>
                    <button class="btn btn-outline-success me-2" onclick="loadChart('weekly')">Weekly</button>
                    <button class="btn btn-outline-warning" onclick="loadChart('monthly')">Monthly</button>
                  </div>
                  <div>
                    <canvas id="keyChart" height="300"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      // for keys pie
      document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('keyPieChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Total Keys','Used Keys', 'Assigned Keys', 'Unassigned Keys'],
                datasets: [{
                    label: 'Key Stats',
                    data: [<?= $keys_sold ?>, <?= $usedKeys ?>, <?= $assignedKeys ?>, <?= $unassignedKeys ?>],
                    backgroundColor: ['#0d6efd','#28a745', '#ffc107', '#dc3545'],
                    borderColor: ['#ffffff', '#ffffff', '#ffffff', '#ffffff'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'Key Usage Summary'
                    }
                }
            }
        });
      });
      // for user pie
      document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('userTypePieChart').getContext('2d');
        new Chart(ctx, {
          type: 'doughnut',
          data: {
              labels: ['Super', 'RD', 'Retailer'],
              datasets: [{
                  label: 'Active Users',
                  data: [<?= $superCount ?>, <?= $rdCount ?>, <?= $retailerCount ?>],
                  backgroundColor: ['#007bff', '#ffc107', '#28a745'],
                  borderColor: ['#fff', '#fff', '#fff'],
                  borderWidth: 2
              }]
          },
          options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                  legend: {
                      position: 'bottom'
                  },
                  title: {
                      display: true,
                      text: 'Active Users by Role'
                  }
              }
          }
        });
      });
      // for key report
      let chart;
      const ctx = document.getElementById('keyChart').getContext('2d');
      function loadChart(type = 'daily') {
        fetch('<?= base_url("key_stats") ?>')
          .then(res => res.json())
          .then(data => {
            let labels = [], values = [], labelText = '';
            let color = '#fff';
            if (type === 'daily') {
              labels = data.daily.map(d => d.date);
              values = data.daily.map(d => d.total);
              labelText = 'Daily Keys';
              color = '#007bff';
            } else if (type === 'weekly') {
              labels = data.weekly.map(w => 'Week ' + w.week);
              values = data.weekly.map(w => w.total);
              labelText = 'Weekly Keys';
              color = '#28a745';
            } else if (type === 'monthly') {
              labels = data.monthly.map(m => m.month);
              values = data.monthly.map(m => m.total);
              labelText = 'Monthly Keys';
              color = '#ffc107';
            }

            if (chart) chart.destroy(); // destroy old chart if exists

            chart = new Chart(ctx, {
              type: 'line', // Change to 'line' if needed
              data: {
                labels: labels,
                datasets: [{
                  label: labelText,
                  data: values,
                  borderColor: color,
                  fill: false,
                  tension: 0.3
                }]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                  legend: { display: true }
                },
                scales: {
                  y: { beginAtZero: true }
                }
              }
            });
          });
      }
      // Load initial chart
      loadChart('daily');
     </script>
    <!--end::App Wrapper-->
<?= view('common/footer.php') ?>

