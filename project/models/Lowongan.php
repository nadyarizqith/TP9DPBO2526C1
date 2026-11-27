<?php
class Lowongan {
    private ?int $id;
    private string $judul;
    private string $departemen;
    private string $lokasi;
    private int $gajiBulanan;
    private int $kuota;
    private string $status;

    public function __construct(
        ?int $id,
        string $judul,
        string $departemen,
        string $lokasi,
        int $gajiBulanan,
        int $kuota,
        string $status
    ) {
        $this->id = $id;
        $this->judul = $judul;
        $this->departemen = $departemen;
        $this->lokasi = $lokasi;
        $this->gajiBulanan = $gajiBulanan;
        $this->kuota = $kuota;
        $this->status = $status;
    }

    public function getId(): ?int { return $this->id; }
    public function getJudul(): string { return $this->judul; }
    public function getDepartemen(): string { return $this->departemen; }
    public function getLokasi(): string { return $this->lokasi; }
    public function getGajiBulanan(): int { return $this->gajiBulanan; }
    public function getKuota(): int { return $this->kuota; }
    public function getStatus(): string { return $this->status; }

    public function setJudul(string $judul): void { $this->judul = $judul; }
    public function setDepartemen(string $departemen): void { $this->departemen = $departemen; }
    public function setLokasi(string $lokasi): void { $this->lokasi = $lokasi; }
    public function setGajiBulanan(int $gajiBulanan): void { $this->gajiBulanan = $gajiBulanan; }
    public function setKuota(int $kuota): void { $this->kuota = $kuota; }
    public function setStatus(string $status): void { $this->status = $status; }
}
?>
