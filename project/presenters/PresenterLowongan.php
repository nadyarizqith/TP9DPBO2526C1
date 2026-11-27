<?php
require_once __DIR__ . '/KontrakPresenterLowongan.php';
require_once __DIR__ . '/../models/KontrakModelLowongan.php';
require_once __DIR__ . '/../views/KontrakViewLowongan.php';

class PresenterLowongan implements KontrakPresenterLowongan {
    private const STATUS_VALID = ['Dibuka', 'Ditutup'];
    private const REDIRECT = 'index.php?module=lowongan';

    private KontrakModelLowongan $model;
    private KontrakViewLowongan $view;

    public function __construct(KontrakModelLowongan $model, KontrakViewLowongan $view) {
        $this->model = $model;
        $this->view = $view;
    }

    /** Helper: merakit 1 baris <tr> tabel lowongan. */
    private function buildRowHtml(int $no, Lowongan $lowongan): string {
        $id = (int)$lowongan->getId();
        $judul = htmlspecialchars($lowongan->getJudul());
        $departemen = htmlspecialchars($lowongan->getDepartemen());
        $lokasi = htmlspecialchars($lowongan->getLokasi());
        $gaji = 'Rp ' . number_format($lowongan->getGajiBulanan(), 0, ',', '.');
        $kuota = number_format($lowongan->getKuota()) . ' orang';
        $status = htmlspecialchars($lowongan->getStatus());
        $badge = ($lowongan->getStatus() === 'Dibuka') ? 'badge-open' : 'badge-closed';

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$judul}</strong></td>
            <td>{$departemen}</td>
            <td>{$lokasi}</td>
            <td>{$gaji}</td>
            <td>{$kuota}</td>
            <td><span class='badge {$badge}'>{$status}</span></td>
            <td class='col-actions'>
                <a href='index.php?module=lowongan&screen=edit&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus lowongan ini?')\">
                    <input type='hidden' name='module' value='lowongan'>
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    /** Helper: merakit <option> untuk dropdown status, menandai yang terpilih. */
    private function buildStatusOptions(string $selected): string {
        $html = '';
        foreach (self::STATUS_VALID as $status) {
            $sel = ($status === $selected) ? ' selected' : '';
            $label = htmlspecialchars($status);
            $html .= "<option value=\"{$label}\"{$sel}>{$label}</option>";
        }
        return $html;
    }

    private function normalisasiStatus(string $status): string {
        return in_array($status, self::STATUS_VALID, true) ? $status : 'Dibuka';
    }

    public function tampilkanLowongan(): string {
        $listLowongan = $this->model->getAllLowongan();
        $totalLowongan = count($listLowongan);

        $rowsHtml = '';
        if (empty($listLowongan)) {
            $rowsHtml = '<tr><td colspan="8" style="text-align:center;color:#6b7280;padding:24px;">Belum ada data lowongan.</td></tr>';
        } else {
            $no = 1;
            foreach ($listLowongan as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no, $lowongan);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalLowongan);
    }

    public function tampilkanFormLowongan(?int $id = null): string {
        if ($id !== null) {
            $lowongan = $this->model->getLowonganById($id);
            if ($lowongan === null) {
                header('Location: ' . self::REDIRECT);
                exit();
            }

            $formData = [
                'id'                => $lowongan->getId(),
                'judul'             => $lowongan->getJudul(),
                'departemen'        => $lowongan->getDepartemen(),
                'lokasi'            => $lowongan->getLokasi(),
                'gajiBulanan'       => $lowongan->getGajiBulanan(),
                'kuota'             => $lowongan->getKuota(),
                'statusOptionsHtml' => $this->buildStatusOptions($lowongan->getStatus()),
            ];
            return $this->view->renderForm('Ubah Data Lowongan', 'ubah', $formData);
        }

        return $this->view->renderForm('Tambah Lowongan Baru', 'tambah', [
            'statusOptionsHtml' => $this->buildStatusOptions('Dibuka'),
        ]);
    }

    public function tambahLowongan(string $judul, string $departemen, string $lokasi, int $gajiBulanan, int $kuota, string $status): void {
        $judul = trim($judul);
        $departemen = trim($departemen);
        $lokasi = trim($lokasi);

        if ($judul !== '' && $departemen !== '' && $lokasi !== '') {
            $gajiBulanan = max(0, $gajiBulanan);
            $kuota = max(1, $kuota);
            $status = $this->normalisasiStatus($status);
            $this->model->addLowongan($judul, $departemen, $lokasi, $gajiBulanan, $kuota, $status);
        }
        header('Location: ' . self::REDIRECT);
        exit();
    }

    public function ubahLowongan(int $id, string $judul, string $departemen, string $lokasi, int $gajiBulanan, int $kuota, string $status): void {
        $judul = trim($judul);
        $departemen = trim($departemen);
        $lokasi = trim($lokasi);

        if ($id > 0 && $judul !== '' && $departemen !== '' && $lokasi !== '') {
            $gajiBulanan = max(0, $gajiBulanan);
            $kuota = max(1, $kuota);
            $status = $this->normalisasiStatus($status);
            $this->model->updateLowongan($id, $judul, $departemen, $lokasi, $gajiBulanan, $kuota, $status);
        }
        header('Location: ' . self::REDIRECT);
        exit();
    }

    public function hapusLowongan(int $id): void {
        if ($id > 0) {
            $this->model->deleteLowongan($id);
        }
        header('Location: ' . self::REDIRECT);
        exit();
    }
}
?>
