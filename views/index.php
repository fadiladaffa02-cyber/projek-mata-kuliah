<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Data Mata Kuliah</title>
<style>
 body{font-family:Arial,sans-serif;margin:30px}
 table{border-collapse:collapse;width:100%} th,td{border:1px solid #ccc;padding:8px;text-align:left}
 th{background:#f0f0f0}
 .badge-success{background:#28a745;color:#fff;padding:3px 8px;border-radius:4px}
 .badge-danger{background:#dc3545;color:#fff;padding:3px 8px;border-radius:4px}
 .btn{padding:5px 10px;color:#fff;text-decoration:none;border-radius:4px}
</style></head><body>
<h2>Data Mata Kuliah</h2>
<?php if ($msg === 'created'): ?><p style="color:green">Data berhasil ditambahkan.</p><?php endif; ?>
<?php if ($msg === 'updated'): ?><p style="color:green">Data berhasil diubah.</p><?php endif; ?>
<?php if ($msg === 'deleted'): ?><p style="color:green">Data berhasil dihapus.</p><?php endif; ?>
<p><a class="btn" style="background:#007bff" href="index.php?action=create">+ Tambah Mata Kuliah</a></p>
<table>
<tr><th>No</th><th>Kode</th><th>Nama</th><th>Prodi</th><th>Smt</th><th>SKS</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($mata_kuliah as $i => $row): ?>
<?php $b = ($row['Status'] == 'Aktif') ? 'badge-success' : 'badge-danger'; ?>
<tr>
 <td><?= $i + 1 ?></td>
 <td><?= e($row['KodeMataKuliah']) ?></td>
 <td><?= e($row['NamaMataKuliah']) ?></td>
 <td><?= e($row['ProgramStudi']) ?></td>
 <td><?= e($row['Semester']) ?></td>
 <td><?= e($row['SKS']) ?></td>
 <td><span class="<?= $b ?>"><?= e($row['Status']) ?></span></td>
 <td>
  <a class="btn" style="background:#ffc107;color:#000" href="index.php?action=edit&id=<?= (int)$row['IdMataKuliah'] ?>">Edit</a>
  <a class="btn" style="background:#dc3545" href="index.php?action=delete&id=<?= (int)$row['IdMataKuliah'] ?>"
     onclick="return confirm('Yakin ingin menghapus mata kuliah ini?');">Hapus</a>
 </td>
</tr>
<?php endforeach; ?>
</table></body></html>