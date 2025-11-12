<?php

include 'views/header.php';

$rows = [];
$totalEmployees = 0;

if (isset($tenureStats) && $tenureStats instanceof PDOStatement) {
    $rows = $tenureStats->fetchAll(PDO::FETCH_ASSOC);
}

$categories = ['Junior' => 0, 'Middle' => 0, 'Senior' => 0];
foreach ($rows as $r) {
    $categories[$r['tenure_level']] = (int)$r['total_employees'];
}
$totalEmployees = array_sum($categories);

// Helper persen
$pct = function($count, $total) {
    if ($total <= 0) return '0%';
    return number_format(($count / $total) * 100, 1, ',', '.') . '%';
};
?>

<h2>Statistik Masa Kerja Karyawan</h2>
<p style="margin-bottom: 1.5rem; color: #666;">
    Pengelompokan masa kerja:
    <strong>Junior</strong>: kurang dari 1 tahun,
    <strong>Middle</strong>: 1 s/d 3 tahun,
    <strong>Senior</strong>: lebih dari 3 tahun.
    <br/>
    Dihitung menggunakan <code>CASE WHEN</code>, <code>COUNT()</code>, dan <code>GROUP BY</code> pada tanggal <code>hire_date</code>.
</p>

<?php if ($totalEmployees > 0): ?>
    <!-- Ringkasan Cepat -->
    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Karyawan</h3>
            <div class="number"><?php echo $totalEmployees; ?></div>
        </div>
        <div class="card">
            <h3>Junior (&lt; 1 th)</h3>
            <div class="number"><?php echo $categories['Junior']; ?> <span style="font-size: 0.9rem; color:#666;">(<?php echo $pct($categories['Junior'], $totalEmployees); ?>)</span></div>
        </div>
        <div class="card">
            <h3>Middle (1–3 th)</h3>
            <div class="number"><?php echo $categories['Middle']; ?> <span style="font-size: 0.9rem; color:#666;">(<?php echo $pct($categories['Middle'], $totalEmployees); ?>)</span></div>
        </div>
        <div class="card">
            <h3>Senior (&gt; 3 th)</h3>
            <div class="number"><?php echo $categories['Senior']; ?> <span style="font-size: 0.9rem; color:#666;">(<?php echo $pct($categories['Senior'], $totalEmployees); ?>)</span></div>
        </div>
    </div>

    <!-- Tabel Statistik -->
    <table class="data-table" style="margin-top: 1rem;">
        <thead>
            <tr>
                <th>Tingkat Masa Kerja</th>
                <th>Jumlah Karyawan</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (['Junior','Middle','Senior'] as $lvl): ?>
                <tr>
                    <td><strong><?php echo $lvl; ?></strong></td>
                    <td style="text-align:center;">
                        <span style="padding: 0.25rem 0.75rem; background: #e9ecef; border-radius: 20px; display: inline-block; min-width: 42px;">
                            <?php echo $categories[$lvl]; ?>
                        </span>
                    </td>
                    <td><?php echo $pct($categories[$lvl], $totalEmployees); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td><strong>Total</strong></td>
                <td style="text-align:center;"><strong><?php echo $totalEmployees; ?></strong></td>
                <td><strong>100%</strong></td>
            </tr>
        </tfoot>
    </table>

    <!-- Visualisasi sederhana bar horizontal -->
    <div style="margin-top: 2rem; background: white; padding: 1rem; border-radius: 8px; border-left: 4px solid #667eea;">
        <h3>Distribusi Masa Kerja</h3>
        <?php $maxVal = max($categories) ?: 1; ?>
        <?php foreach (['Junior' => '#667eea', 'Middle' => '#27ae60', 'Senior' => '#e67e22'] as $lvl => $color): ?>
            <div style="margin: 0.5rem 0;">
                <div style="display:flex; justify-content: space-between; margin-bottom: 0.25rem;">
                    <span><?php echo $lvl; ?></span>
                    <span><?php echo $categories[$lvl]; ?> (<?php echo $pct($categories[$lvl], $totalEmployees); ?>)</span>
                </div>
                <div style="background:#f0f0f0; border-radius: 4px; height: 18px;">
                    <div style="background: <?php echo $color; ?>; height: 100%; border-radius: 4px; width: <?php echo ($categories[$lvl] / $maxVal) * 100; ?>%;"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php else: ?>
    <div style="text-align: center; padding: 3rem; background: #f8f9fa; border-radius: 8px;">
        <p style="font-size: 1.1rem; color: #666;">Tidak ada data masa kerja untuk ditampilkan.</p>
        <p style="color: #999;">Pastikan tabel <code>employees</code> memiliki data dan kolom <code>hire_date</code> terisi.</p>
        <a href="index.php?action=create" class="btn btn-primary" style="margin-top: 1rem;">Tambah Data Karyawan</a>
    </div>
<?php endif; ?>

<div style="margin-top: 1rem;">
    <a href="index.php?action=department_stats" class="btn">Statistik Departemen</a>
    <a href="index.php?action=salary_stats" class="btn" style="margin-left: 0.5rem;">Statistik Gaji</a>
    <a href="index.php?action=list" class="btn" style="margin-left: 0.5rem;">Lihat Data Karyawan</a>
    <a href="index.php?action=dashboard" class="btn" style="margin-left: 0.5rem;">Kembali ke Dashboard</a>
</div>

<?php include 'views/footer.php'; ?>
