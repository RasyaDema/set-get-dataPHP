<?php

require_once 'mahasiswa.php';
require_once 'beasiswa.php';
require_once 'kelas.php';

// Membuat objek mahasiswa
$mhs1 = new mahasiswa(1, "544211", "Upin Ipin", "Kampung", "Mainan", "3.5", "diamond");

// diisi lewat setter
$mhs2 = new mhsBeasiswa();
$mhs2->setId(2);
$mhs2->setNim("544212");
$mhs2->setNama("Jarjit Singh");
$mhs2->setProdi("Kampung");
$mhs2->setFakultas("Pantun");
$mhs2->setIpk("3.8");
$mhs2->setJenisBeasiswa("platinum");

//meembuat objek kelas
$kelas1 = new kelas("A1", $mhs1);
$kelas2 = new kelas("A2", $mhs2);

//tampilkan 
$kelas1->tampilkanKelas();
echo "<br>";
$kelas2->tampilkanKelas();
echo "<br>";