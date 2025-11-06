<?php
class Kendaraan {
    protected $id;
    protected $nama;
    protected $statusParkir;

    public function __construct($id, $nama) {
        $this->id = $id;
        $this->nama = $nama;
        $this->statusParkir = "Masuk";
    }

    public function setStatusParkir($status) {
        $this->statusParkir = $status;
    }

    public function getStatusParkir() {
        return $this->statusParkir;
    }
}

class Mobil extends Kendaraan {
    private $jenisBahanBakar;

    public function __construct($id, $nama, $jenisBahanBakar) {
        parent::__construct($id, $nama);
        $this->jenisBahanBakar = $jenisBahanBakar;
    }

    public function displayInfo() {
        return "Mobil - ID: {$this->id}, Nama: {$this->nama}, Bahan Bakar: {$this->jenisBahanBakar}, Status: {$this->statusParkir}";
    }
}

class Motor extends Kendaraan {
    private $kapasitasMesin;

    public function __construct($id, $nama, $kapasitasMesin) {
        parent::__construct($id, $nama);
        $this->kapasitasMesin = $kapasitasMesin;
    }

    public function displayInfo() {
        return "Motor - ID: {$this->id}, Nama: {$this->nama}, Kapasitas Mesin: {$this->kapasitasMesin} cc, Status: {$this->statusParkir}";
    }
}
?>