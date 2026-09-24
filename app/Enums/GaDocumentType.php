<?php

namespace App\Enums;

enum GaDocumentType: string
{
    case SuratMasuk = 'surat_masuk';
    case SuratKeluar = 'surat_keluar';
    case PaketMasuk = 'paket_masuk';
    case PaketKeluar = 'paket_keluar';

    public function isLetter(): bool
    {
        return in_array($this, [self::SuratMasuk, self::SuratKeluar], true);
    }
}
