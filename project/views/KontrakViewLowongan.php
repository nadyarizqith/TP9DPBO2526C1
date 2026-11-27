<?php
/**
 * Kontrak View Lowongan (Strict Passive View)
 * View tidak mengenal entitas domain, tidak melakukan loop, dan tidak menghitung agregat.
 */
interface KontrakViewLowongan {
    public function renderDaftar(string $tableRowsHtml, int $totalData): string;

    /**
     * $formData berisi nilai siap tampil (string/int). Kunci 'statusOptionsHtml'
     * berisi potongan <option> yang sudah dirakit Presenter.
     */
    public function renderForm(string $title, string $action, array $formData = []): string;
}
?>
