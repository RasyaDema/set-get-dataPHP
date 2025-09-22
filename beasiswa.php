<?php

require_once 'mahasiswa.php';

class mhsBeasiswa extends mahasiswa {
    private $ipk, $jenisBeasiswa;
    
    public function __construct($id = null, $nim = null, $nama = null, $prodi = null, $fakultas = null, $ipk = null, $jenisBeasiswa = null) {
        parent::__construct($id, $nim, $nama, $prodi, $fakultas);
        $this->ipk = $ipk;
        $this->jenisBeasiswa = $jenisBeasiswa;
    }

    public function setIpk($ipk) {
        $this->ipk = $ipk;
    }
    public function getIpk() {
        return $this->ipk;
    }
    public function setJenisBeasiswa($jenisBeasiswa) {
        $this->jenisBeasiswa = $jenisBeasiswa;
    }
    public function getJenisBeasiswa() {
        return $this->jenisBeasiswa;
    }

    public function tampilkan_data() {
        parent::tampilkan_data();
        echo "IPK.      : " . $this->ipk . "<br>";
        echo "jenis Beasiswa. : " . $this->jenisBeasiswa . "<br>";
    }

}
