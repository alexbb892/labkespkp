<div class="container my-4">
    <h2><?php echo $title; ?></h2>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Total Survei</h5>
                    <h2><?php echo $stats['total_survei']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Skor IKM</h5>
                    <h2><?php echo number_format($stats['ikm_score'], 2); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Mutu Pelayanan</h5>
                    <h2>
                        <?php 
                        $ikm = $stats['ikm_score'];
                        if ($ikm >= 88.31) echo 'SANGAT BAIK';
                        elseif ($ikm >= 76.61) echo 'BAIK';
                        elseif ($ikm >= 65.00) echo 'KURANG BAIK';
                        else echo 'TIDAK BAIK';
                        ?>
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Daftar Survei</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No / Permintaan</th>
                            <th>Profil Responden</th>
                            <th>Rata-rata Skor</th>
                            <th>Komentar</th>
                            <th>Tanggal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($survei as $s): 
                            $total_skor = $s['q1'] + $s['q2'] + $s['q3'] + $s['q4'] + $s['q5'] + $s['q6'] + $s['q7'] + $s['q8'] + $s['q9'];
                            $rata_rata = $total_skor / 9;
                            $badge_class = $rata_rata >= 3.5 ? 'badge-success' : ($rata_rata >= 2.5 ? 'badge-warning' : 'badge-danger');
                        ?>
                        <tr>
                            <td><strong><?php echo $s['permintaan_id'] ?: $s['id']; ?></strong></td>
                            <td><?php echo $s['usia']; ?> Thn, <?php echo $s['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                            <td>
                                <span class="badge <?php echo $badge_class; ?>" style="font-size: 0.9rem;">
                                    <?php echo number_format($rata_rata, 2); ?> / 4.00
                                </span>
                            </td>
                            <td><small><?php echo strlen($s['komentar_saran']) > 50 ? substr($s['komentar_saran'], 0, 50) . '...' : ($s['komentar_saran'] ?: '-'); ?></small></td>
                            <td><small><?php echo date('d/m/Y H:i', strtotime($s['tgl_survei'])); ?></small></td>
                            <td>
                                <a href="<?php echo base_url('kesmas/survei/detail/' . $s['id']); ?>" class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo base_url('kesmas/survei/delete/' . $s['id']); ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data survei ini?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
