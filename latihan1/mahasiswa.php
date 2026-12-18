<?php
class Mahasiswa {
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi){
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData(){
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programBaru){
        $this->programStudi = $programBaru;
    }
}

//membuat tiga objek mahasiswa
$mhs1 = new Mahasiswa("312510200", "Dio", "Informatika");
$mhs2 = new Mahasiswa("312510201", "Tia", "Informatika");
$mhs3 = new Mahasiswa("312010202", "Tio", "PGSD");

//menampilkan data awal
echo "<h3>Mahasiswa 1</h3>";
$mhs1->tampilkanData();

echo "<h3>Mahasiswa 2</h3>";
$mhs2->tampilkanData();

echo "<h3>Mahasiswa 3</h3>";
$mhs3->tampilkanData();

//mengubah program studi mhs1
$mhs1->ubahProgramStudi("PGSD");

//menampilkan data setelah perubahan
echo "<h3>Setelah Program Studi Diubah</h3>";

echo "<b>Mahasiswa 1: </b><br>";
$mhs1->tampilkanData();

echo "<b>Mahasiswa 2: </b><br>";
$mhs2->tampilkanData();

echo "<b>Mahasiswa 3: </b><br>";
$mhs3->tampilkanData();

?>
