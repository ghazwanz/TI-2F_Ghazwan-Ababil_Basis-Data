<?php

include 'views/header.php';

$rows = [];
$summary = [
	'total_departments' => 0,
	'total_employees' => 0,
	'avg_salary_all' => 0,
	'max_salary_all' => 0,
	'min_salary_all' => 0,
];

if (isset($salaryStats) && $salaryStats instanceof PDOStatement) {
	$rows = $salaryStats->fetchAll(PDO::FETCH_ASSOC);
}

$summary['total_departments'] = count($rows);
$summary['total_employees']   = (int)($overall['total_employees'] ?? 0);
$summary['avg_salary_all']    = (int)($overall['avg_salary_all'] ?? 0);
$summary['max_salary_all']    = (int)($overall['max_salary_all'] ?? 0);
$summary['min_salary_all']    = (int)($overall['min_salary_all'] ?? 0);
?>

<h2>Statistik Gaji per Departemen</h2>
<p style="margin-bottom: 1.5rem; color: #666;">
	Data berikut menampilkan rata-rata gaji, gaji tertinggi, dan gaji terendah per departemen menggunakan
	fungsi agregat <code>AVG()</code>, <code>MAX()</code>, <code>MIN()</code> dengan <code>GROUP BY</code>.
	Nilai ditampilkan dalam Rupiah.
	<br/>
	<small>Tips: Tekan kolom judul untuk mengurutkan di browser Anda (fitur bawaan tabel tidak tersedia, ini hanya tampilan statis).</small>
    
</p>

<?php if (!empty($rows)): ?>
	<!-- Ringkasan Cepat -->
	<div class="dashboard-cards">
		<div class="card">
			<h3>Total Departemen</h3>
			<div class="number"><?php echo $summary['total_departments']; ?></div>
		</div>
		<div class="card">
			<h3>Total Karyawan</h3>
			<div class="number"><?php echo $summary['total_employees']; ?></div>
		</div>
		<div class="card">
			<h3>Rata-rata Gaji (All)</h3>
			<div class="number">Rp <?php echo number_format($summary['avg_salary_all'], 0, ',', '.'); ?></div>
		</div>
		<div class="card">
			<h3>Gaji Tertinggi (All)</h3>
			<div class="number">Rp <?php echo number_format($summary['max_salary_all'], 0, ',', '.'); ?></div>
		</div>
	</div>

	<!-- Tabel Statistik Per Departemen -->
	<table class="data-table" style="margin-top: 1rem;">
		<thead>
			<tr>
				<th>Departemen</th>
				<th>Gaji Rata-rata</th>
				<th>Gaji Terendah</th>
				<th>Gaji Tertinggi</th>
				<th>Jumlah Karyawan</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($rows as $r): ?>
				<tr>
					<td><strong><?php echo htmlspecialchars($r['department']); ?></strong></td>
					<td><strong>Rp <?php echo number_format((int)$r['avg_salary'], 0, ',', '.'); ?></strong></td>
					<td>Rp <?php echo number_format((int)$r['min_salary'], 0, ',', '.'); ?></td>
					<td>Rp <?php echo number_format((int)$r['max_salary'], 0, ',', '.'); ?></td>
					<td style="text-align:center;">
						<span style="padding: 0.25rem 0.75rem; background: #e9ecef; border-radius: 20px; display: inline-block; min-width: 36px;">
							<?php echo (int)$r['total_employees']; ?>
						</span>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

<?php else: ?>
	<div style="text-align: center; padding: 3rem; background: #f8f9fa; border-radius: 8px;">
		<p style="font-size: 1.1rem; color: #666;">Tidak ada data untuk ditampilkan.</p>
		<p style="color: #999;">Pastikan tabel <code>employees</code> memiliki data dan kolom <code>department</code> serta <code>salary</code> terisi.</p>
		<a href="index.php?action=create" class="btn btn-primary" style="margin-top: 1rem;">Tambah Data Karyawan</a>
	</div>
<?php endif; ?>

<div style="margin-top: 1rem;">
	<a href="index.php?action=department_stats" class="btn">Lihat Statistik Departemen (VIEW)</a>
	<a href="index.php?action=list" class="btn" style="margin-left: 0.5rem;">Lihat Data Karyawan</a>
	<a href="index.php?action=dashboard" class="btn" style="margin-left: 0.5rem;">Kembali ke Dashboard</a>
</div>

<?php include 'views/footer.php'; ?>