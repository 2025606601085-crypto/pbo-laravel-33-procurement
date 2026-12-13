<?php

namespace App\Exceptions;

use Exception;

class ProcurementException extends Exception
{
    public static function unverifiedVendor(): self
    {
        return new self("Akun vendor Anda belum diverifikasi oleh Admin sehingga tidak dapat mengajukan penawaran.");
    }

    public static function budgetExceeded(float $budget): self
    {
        $formatted = number_format($budget, 0, ',', '.');
        return new self("Harga penawaran melebihi pagu anggaran maksimal (Rp {$formatted}).");
    }

    public static function closedTender(): self
    {
        return new self("Paket pengadaan ini sudah ditutup atau sudah memiliki pemenang.");
    }
}