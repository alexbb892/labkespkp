<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="container my-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h3 class="fw-bolder mb-0"><i class="bi bi-pencil-square text-primary me-2"></i><?php echo $title; ?></h3>
        <a href="<?php echo base_url('kesmas/survei'); ?>" class="btn btn-light border fw-bold text-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
        <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
            <h6 class="fw-bold text-uppercase text-muted mb-0" style="letter-spacing: 1px;">
                Edit Data Survei &mdash; ID <?php echo $item['id']; ?>
                <?php if ($item['permintaan_id']): ?>
                    &nbsp;<span class="badge bg-primary">Permintaan #<?php echo $item['permintaan_id']; ?></span>
                <?php endif; ?>
            </h6>
        </div>
        <div class="card-body px-4 pb-4">
            <form action="<?php echo base_url('kesmas/survei/update/' . $item['id']); ?>" method="POST">

                <!-- Profil Responden (Read Only Info) -->
                <h6 class="border-bottom pb-2 mb-3 text-primary fw-bold">I. Profil Responden</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L" <?php echo $item['jenis_kelamin'] === 'L' ? 'selected' : ''; ?>>Laki-laki (L)</option>
                            <option value="P" <?php echo $item['jenis_kelamin'] === 'P' ? 'selected' : ''; ?>>Perempuan (P)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Usia (Tahun) <span class="text-danger">*</span></label>
                        <input type="number" name="usia" class="form-control" value="<?php echo $item['usia']; ?>" required min="10" max="100">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Pendidikan <span class="text-danger">*</span></label>
                        <select name="pendidikan" class="form-select" required>
                            <?php foreach (['SD','SMP','SMA','D3','S1','S2','S3'] as $p): ?>
                            <option value="<?php echo $p; ?>" <?php echo $item['pendidikan'] === $p ? 'selected' : ''; ?>><?php echo $p; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Pekerjaan <span class="text-danger">*</span></label>
                        <select name="pekerjaan" class="form-select" required>
                            <?php foreach (['PNS','TNI','POLRI','SWASTA','WIRAUSAHA','LAINNYA'] as $pek): ?>
                            <option value="<?php echo $pek; ?>" <?php echo $item['pekerjaan'] === $pek ? 'selected' : ''; ?>><?php echo $pek; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Jenis Layanan <span class="text-danger">*</span></label>
                        <input type="text" name="jenis_layanan" class="form-control" value="<?php echo htmlspecialchars($item['jenis_layanan'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Jam Survei</label>
                        <select name="jam_survei" class="form-select">
                            <option value="">-- Pilih --</option>
                            <option value="08.00 - 12.00" <?php echo ($item['jam_survei'] === '08.00 - 12.00') ? 'selected' : ''; ?>>08.00 - 12.00</option>
                            <option value="13.00 - 15.00" <?php echo ($item['jam_survei'] === '13.00 - 15.00') ? 'selected' : ''; ?>>13.00 - 15.00</option>
                        </select>
                    </div>
                </div>

                <!-- 9 Unsur Penilaian -->
                <h6 class="border-bottom pb-2 mb-3 mt-4 text-primary fw-bold">II. Penilaian 9 Unsur Pelayanan (Skala 1–4)</h6>
                <?php
                $questions = [
                    'q1' => ['text' => 'Kesesuaian persyaratan pelayanan', 'opts' => ['Tidak sesuai', 'Kurang sesuai', 'Sesuai', 'Sangat sesuai']],
                    'q2' => ['text' => 'Kemudahan prosedur pelayanan', 'opts' => ['Tidak mudah', 'Kurang mudah', 'Mudah', 'Sangat mudah']],
                    'q3' => ['text' => 'Kecepatan waktu pelayanan', 'opts' => ['Tidak cepat', 'Kurang cepat', 'Cepat', 'Sangat cepat']],
                    'q4' => ['text' => 'Kewajaran biaya/tarif', 'opts' => ['Sangat mahal', 'Cukup mahal', 'Murah', 'Gratis']],
                    'q5' => ['text' => 'Kesesuaian produk pelayanan (standar vs hasil)', 'opts' => ['Tidak sesuai', 'Kurang sesuai', 'Sesuai', 'Sangat sesuai']],
                    'q6' => ['text' => 'Kompetensi/kemampuan petugas', 'opts' => ['Tidak kompeten', 'Kurang kompeten', 'Kompeten', 'Sangat kompeten']],
                    'q7' => ['text' => 'Perilaku petugas (kesopanan dan keramahan)', 'opts' => ['Tidak sopan dan ramah', 'Kurang sopan dan ramah', 'Sopan dan ramah', 'Sangat sopan dan ramah']],
                    'q8' => ['text' => 'Kualitas sarana dan prasarana', 'opts' => ['Buruk', 'Cukup', 'Baik', 'Sangat baik']],
                    'q9' => ['text' => 'Penanganan pengaduan pengguna layanan', 'opts' => ['Tidak ada', 'Ada tetapi tidak berfungsi', 'Berfungsi kurang maksimal', 'Dikelola dengan baik']],
                ];
                ?>
                <div class="row g-3 mb-4">
                <?php foreach ($questions as $key => $q): ?>
                    <div class="col-md-6">
                        <div class="card border-0 bg-light h-100">
                            <div class="card-body p-3">
                                <p class="fw-bold mb-2 small text-dark"><?php echo strtoupper($key); ?>. <?php echo $q['text']; ?></p>
                                <?php foreach ($q['opts'] as $idx => $opt):
                                    $val = $idx + 1;
                                    $id  = $key . '_edit_' . $val;
                                ?>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="<?php echo $key; ?>"
                                           id="<?php echo $id; ?>" value="<?php echo $val; ?>"
                                           <?php echo ((int)$item[$key] === $val) ? 'checked' : ''; ?> required>
                                    <label class="form-check-label small" for="<?php echo $id; ?>" style="cursor:pointer;">
                                        <?php echo chr(96 + $val); ?>. <?php echo $opt; ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>

                <!-- Komentar -->
                <h6 class="border-bottom pb-2 mb-3 mt-4 text-primary fw-bold">III. Saran & Masukan</h6>
                <div class="mb-4">
                    <textarea name="komentar_saran" class="form-control" rows="4" placeholder="Saran atau masukan (opsional)"><?php echo htmlspecialchars($item['komentar_saran'] ?? ''); ?></textarea>
                </div>

                <hr>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                    </button>
                    <a href="<?php echo base_url('kesmas/survei'); ?>" class="btn btn-secondary px-4">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
