<?php $prodi = $mk['ProgramStudi']; $status = $mk['Status']; ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Edit Mata Kuliah</title>
<style>
 body{font-family:Arial,sans-serif;margin:30px;max-width:500px}
 .form-control{width:100%;padding:8px;margin:5px 0 15px;box-sizing:border-box}
</style></head><body>
<h2>Edit Mata Kuliah</h2>
<?php if ($error): ?><p style="color:red"><?= e($error) ?></p><?php endif; ?>
<form method="POST" action="index.php?action=edit&id=<?= (int)$mk['IdMataKuliah'] ?>">
 <input type="hidden" name="id" value="<?= (int)$mk['IdMataKuliah'] ?>">

 <label>Kode Mata Kuliah:</label>
 <input type="text" name="kode" class="form-control" placeholder="Kode..." maxlength="20" required value="<?= e($mk['KodeMataKuliah']) ?>">

 <label>Nama Mata Kuliah:</label>
 <input type="text" name="nama" class="form-control" placeholder="Nama..." maxlength="100" required value="<?= e($mk['NamaMataKuliah']) ?>">

 <label>Program Studi:</label>
 <select name="prodi" required class="form-control">
  <option value="">-- Pilih Program Studi --</option>
  <option value="D3 Komputerisasi Akuntansi" <?= ($prodi == 'D3 Komputerisasi Akuntansi') ? 'selected':'' ?>>D3 Komputerisasi Akuntansi</option>
  <option value="S1 Sistem Informasi" <?= ($prodi == 'S1 Sistem Informasi') ? 'selected':'' ?>>S1 Sistem Informasi</option>
  <option value="S1 Rekayasa Perangkat Lunak" <?= ($prodi == 'S1 Rekayasa Perangkat Lunak') ? 'selected':'' ?>>S1 Rekayasa Perangkat Lunak</option>
 </select>

 <label>Semester (1-8):</label>
 <input type="number" name="smt" class="form-control" min="1" max="8" required value="<?= e($mk['Semester']) ?>">

 <label>SKS (1-6):</label>
 <input type="number" name="sks" class="form-control" min="1" max="6" required value="<?= e($mk['SKS']) ?>">

 <label>Status Mata Kuliah:</label>
 <div class="radio-group">
  <input type="radio" id="aktif" name="status" value="Aktif" <?= ($status == 'Aktif') ? 'checked':'' ?> required>
  <label for="aktif">Aktif</label>
  <input type="radio" id="tidak_aktif" name="status" value="Tidak Aktif" <?= ($status == 'Tidak Aktif') ? 'checked':'' ?>>
  <label for="tidak_aktif">Tidak Aktif</label>
 </div>
 <br><button type="submit">Update</button> <a href="index.php">Batal</a>
</form></body></html>