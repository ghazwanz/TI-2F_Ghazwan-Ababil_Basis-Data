<?php

include 'views/header.php';

$data = [
    'total_employees'   => (int)($overview['total_employees'] ?? 0),
    'total_salary'      => (int)($overview['total_salary'] ?? 0),
    'avg_tenure_years'  => (float)($overview['avg_tenure_years'] ?? 0),
];
?>

<h2>Employee Overview</h2>
<p style="margin-bottom: 1.5rem; color: #666;">
    Ringkasan data karyawan yang dihitung langsung dari tabel <code>employees</code> menggunakan
    fungsi agregat <code>COUNT()</code>, <code>SUM()</code>, dan <code>AVG()</code>.
</p>

<?php if ($data['total_employees'] > 0): ?>
    <!-- Cards Ringkas -->
    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Karyawan</h3>
            <div class="number"><?php echo $data['total_employees']; ?></div>
        </div>
        <div class="card">
            <h3>Total Gaji per Bulan</h3>
            <div class="number">Rp <?php echo number_format($data['total_salary'], 0, ',', '.'); ?></div>
        </div>
        <div class="card">
            <h3>Rata-rata Masa Kerja</h3>
            <div class="number"><?php echo number_format($data['avg_tenure_years'], 1, ',', '.'); ?> th</div>
        </div>
    </div>

    <!-- Tabel Detail -->
    <table class="data-table" style="margin-top: 1rem;">
        <thead>
            <tr>
                <th>Metrix</th>
                <th>Nilai</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Total Karyawan</strong></td>
                <td><?php echo $data['total_employees']; ?></td>
                <td>Jumlah baris pada tabel employees.</td>
            </tr>
            <tr>
                <td><strong>Total Gaji per Bulan</strong></td>
                <td><strong>Rp <?php echo number_format($data['total_salary'], 0, ',', '.'); ?></strong></td>
                <td>Penjumlahan kolom salary (diasumsikan gaji bulanan).</td>
            </tr>
            <tr>
                <td><strong>Rata-rata Masa Kerja</strong></td>
                <td><?php echo number_format($data['avg_tenure_years'], 1, ',', '.'); ?> tahun</td>
                <td>Rata-rata selisih tanggal antara hari ini dan hire_date dalam tahun.</td>
            </tr>
        </tbody>
    </table>

<?php else: ?>
    <div style="text-align: center; padding: 3rem; background: #f8f9fa; border-radius: 8px;">
        <p style="font-size: 1.1rem; color: #666;">Belum ada data karyawan.</p>
        <p style="color: #999;">Tambahkan data karyawan untuk melihat overview agregat.</p>
        <a href="index.php?action=create" class="btn btn-primary" style="margin-top: 1rem;">Tambah Data Karyawan</a>
    </div>
<?php endif; ?>

<div style="margin-top: 1rem;">
    <a href="index.php?action=department_stats" class="btn">Statistik Departemen</a>
    <a href="index.php?action=salary_stats" class="btn" style="margin-left: 0.5rem;">Statistik Gaji</a>
    <a href="index.php?action=tenure_stats" class="btn" style="margin-left: 0.5rem;">Statistik Masa Kerja</a>
    <a href="index.php?action=list" class="btn" style="margin-left: 0.5rem;">Lihat Data Karyawan</a>
    <a href="index.php?action=dashboard" class="btn" style="margin-left: 0.5rem;">Kembali ke Dashboard</a>
    
</div>

<?php include 'views/footer.php'; ?>
