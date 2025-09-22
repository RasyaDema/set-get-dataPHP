<?php 

class mahasiswa {

    protected   $id,
                $nim,
                $nama,
                $prodi,
                $fakultas;

    public function __construct($id = null, $nim = null, $nama = null, $prodi = null, $fakultas = null) {
    $this->id = $id;
    $this->nim = $nim;
    $this->nama = $nama;
    $this->prodi = $prodi;
    $this->fakultas = $fakultas;

    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getId() {
        return $this->id;
    }
    public function setNim($nim) {
        $this->nim = $nim;
    }
    public function getNim() {
        return $this->nim;
    }
    public function setNama($nama) {
        $this->nama = $nama;
    }
    public function getNama() {
        return $this->nama;
    }
    public function setProdi($prodi) {
        $this->prodi = $prodi;
    }
    public function getProdi() {
        return $this->prodi;
    }
    public function setFakultas($fakultas) {
        $this->fakultas = $fakultas;
    }
    public function getFakultas() {
        return $this->fakultas;
    }

    public function tampilkan_data() {
        echo "ID.       : " . $this->id . "<br>";
        echo "NIM.      : " . $this->nim . "<br>";
        echo "Nama.     : " . $this->nama . "<br>";
        echo "Prodi.    : " . $this->prodi . "<br>";
        echo "Fakultas. : " . $this->fakultas . "<br>";
    }

}