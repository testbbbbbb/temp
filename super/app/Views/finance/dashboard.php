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
              <div class="col-sm-12 mb-2">
                <h3 class="mb-0">Finance Dashboard</h3>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
          <div class="row mb-3">
            <!-- Start col -->
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Keys:- Sold & Used</h5>
                  <div class="chart-container p-3" style="height: 300px;">
                    <canvas id="chart1"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <!-- Start col -->
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Revenue Generate</h5>
                  <div class="chart-container p-3" style="height: 300px;">
                    <canvas id="chart2"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
  
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

      // 1. Keys Sold vs Used
      new Chart(document.getElementById("chart1"), {
        type: "line",
        data: {
          labels: months,
          datasets: [
            {
              label: "Keys Sold",
              data: <?= $monthlySold ?>,
              borderColor: "#007bff",
              backgroundColor: "rgba(0, 123, 255, 0.2)",
              tension: 0.1,
              fill: true,
              pointBackgroundColor: "#007bff"
            },
            {
              label: "Keys Used",
              data: <?= $monthlyUsed ?>,
              borderColor: "#28a745",
              backgroundColor: "rgba(40, 167, 69, 0.2)",
              tension: 0.1,
              fill: true,
              pointBackgroundColor: "#28a745"
            }
          ]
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

      // 2. Total Bills Qty & Amount
      new Chart(document.getElementById("chart2"), {
        type: "line",
        data: {
            labels: months,
            datasets: [
                {
                    label: "Total Amount (₹)",
                    data: <?= $billAmt ?>,
                    borderColor: "#28a745",
                    backgroundColor: "rgba(110, 66, 193, 0)",
                    fill: true
                }
            ]
        },
        options: {
          maintainAspectRatio: false,
          plugins: {
            legend: { display: true }
          },
          scales: {
            y: { beginAtZero: true }
          }
        }
      });

      
    </script>
    <!--end::App Wrapper-->
<?= view('common/footer.php') ?>

