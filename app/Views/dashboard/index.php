<?= $this->extend('layouts/template/apps') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Card Total Kunjungan -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 col-12">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3><?= $totalVisitors ?></h3>
                    <p>Total Kunjungan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Mingguan dan Bulanan -->
    <div class="row">
        <!-- Grafik Mingguan -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Pengunjung per Minggu (<?= date('Y') ?>)</h3>
                </div>
                <!-- FIX: Card body dengan tinggi tetap -->
                <div class="card-body p-3" style="height: 350px;">
                    <canvas id="weeklyChart" style="height: 100%; width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <!-- Grafik Bulanan -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Pengunjung per Bulan</h3>
                </div>
                <!-- FIX: Card body dengan tinggi tetap -->
                <div class="card-body p-3" style="height: 350px;">
                    <canvas id="monthlyChart" style="height: 100%; width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const weeklyChart = new Chart(document.getElementById('weeklyChart'), {
        type: 'bar',
        data: {
            labels: <?= $weeklyLabels ?>,
            datasets: [{
                label: 'Pengunjung',
                data: <?= $weeklyCounts ?>,
                backgroundColor: 'rgba(255, 99, 132, 0.6)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // FIX: agar canvas mengikuti tinggi parent
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    const monthlyChart = new Chart(document.getElementById('monthlyChart'), {
        type: 'line',
        data: {
            labels: <?= $monthlyLabels ?>,
            datasets: [{
                label: 'Pengunjung',
                data: <?= $monthlyCounts ?>,
                fill: false,
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // FIX: agar canvas mengikuti tinggi parent
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>