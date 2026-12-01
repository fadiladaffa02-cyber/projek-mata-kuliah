<?php
require_once __DIR__ . '/../models/MataKuliah.php';

class MataKuliahController {
    private $model;
    private $prodiValid = ['D3 Komputerisasi Akuntansi', 'S1 Sistem Informasi', 'S1 Rekayasa Perangkat Lunak'];

    public function __construct($pdo) { $this->model = new MataKuliah($pdo); }

    private function ambilInput() {
        return [
            'kode'   => trim($_POST['kode'] ?? ''),
            'nama'   => trim($_POST['nama'] ?? ''),
            'prodi'  => $_POST['prodi'] ?? '',
            'smt'    => (int)($_POST['smt'] ?? 0),
            'sks'    => (int)($_POST['sks'] ?? 0),
            'status' => $_POST['status'] ?? '',
        ];
    }

    private function validasi($d) {
        if ($d['kode'] === '' || $d['nama'] === '') return 'Kode dan nama wajib diisi.';
        if (!in_array($d['prodi'], $this->prodiValid, true)) return 'Program studi tidak valid.';
        if ($d['smt'] < 1 || $d['smt'] > 8) return 'Semester harus 1 sampai 8.';
        if ($d['sks'] < 1 || $d['sks'] > 6) return 'SKS harus 1 sampai 6.';
        if (!in_array($d['status'], ['Aktif', 'Tidak Aktif'], true)) return 'Status tidak valid.';
        return '';
    }

    private function keBaris($d, $id = null) {
        return ['IdMataKuliah'=>$id, 'KodeMataKuliah'=>$d['kode'], 'NamaMataKuliah'=>$d['nama'],
                'ProgramStudi'=>$d['prodi'], 'Semester'=>$d['smt'], 'SKS'=>$d['sks'], 'Status'=>$d['status']];
    }

    public function index() {
        $mata_kuliah = $this->model->getAll();
        $msg = $_GET['msg'] ?? '';
        require __DIR__ . '/../views/index.php';
    }

    public function create() {
        $error = '';
        $mk = ['KodeMataKuliah'=>'', 'NamaMataKuliah'=>'', 'ProgramStudi'=>'', 'Semester'=>'', 'SKS'=>'', 'Status'=>'Aktif'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $d = $this->ambilInput();
            $mk = $this->keBaris($d);
            $error = $this->validasi($d);
            if ($error === '') {
                try {
                    $this->model->create($d);
                    header('Location: index.php?msg=created'); exit;
                } catch (PDOException $e) {
                    $error = 'Gagal menyimpan: kode atau nama mata kuliah sudah ada.';
                }
            }
        }
        require __DIR__ . '/../views/create.php';
    }

    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $mk = $this->model->getById($id);
        if (!$mk) { header('Location: index.php'); exit; }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $d = $this->ambilInput();
            $mk = $this->keBaris($d, $id);
            $error = $this->validasi($d);
            if ($error === '') {
                try {
                    $this->model->update($id, $d);
                    header('Location: index.php?msg=updated'); exit;
                } catch (PDOException $e) {
                    $error = 'Gagal mengubah: kode atau nama mata kuliah sudah dipakai.';
                }
            }
        }
        require __DIR__ . '/../views/edit.php';
    }

    public function delete() {
        $id = (int)($_GET['id'] ?? 0);
        $this->model->delete($id);
        header('Location: index.php?msg=deleted'); exit;
    }
}