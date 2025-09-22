<?php

require_once 'mahasiswa.php';

class kelas {
    public mahasiswa $mahasiswa;
    public $ruangKelas;

    public function __construct($ruangKelas = null, mahasiswa $mahasiswa = null) {
        $this->ruangKelas = $ruangKelas;
        $this->mahasiswa = $mahasiswa;
    }

    public function setRuangKelas($ruangKelas) {
        $this->ruangKelas = $ruangKelas;
    }
    public function getRuangKelas() {
        return $this->ruangKelas;
    }

    public function tampilkanKelas() {
        echo "Ruang Kelas : " . $this->ruangKelas . "<br>";
        echo "Mahasiswa : ";
        $this->mahasiswa->tampilkan_data();
    }
}