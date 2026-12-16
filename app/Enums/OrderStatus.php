<?php

namespace App\Enums;

enum OrderStatus: string
{
    case WaitingPickup = 'waiting_pickup';
    case Received      = 'received';
    case Washing       = 'washing';
    case Ironing       = 'ironing';
    case Ready         = 'ready';
    case Done          = 'done';

    public function label(): string
    {
        return match ($this) {
            self::WaitingPickup => 'Menunggu dijemput',
            self::Received      => 'Diterima',
            self::Washing       => 'Dicuci',
            self::Ironing       => 'Disetrika',
            self::Ready         => 'Siap diambil/diantar',
            self::Done          => 'Selesai',
        };
    }

    /** Status berikutnya dalam alur, null kalau sudah selesai */
    public function next(): ?self
    {
        return match ($this) {
            self::WaitingPickup => self::Received,
            self::Received      => self::Washing,
            self::Washing       => self::Ironing,
            self::Ironing       => self::Ready,
            self::Ready         => self::Done,
            self::Done          => null,
        };
    }
    /** Kalimat ramah untuk pelanggan (dipakai di email) */
public function customerMessage(): string
{
    return match ($this) {
        self::WaitingPickup => 'Pesananmu sudah kami catat. Kurir akan segera menjemput cucianmu.',
        self::Received      => 'Cucianmu sudah kami terima dan masuk antrean pengerjaan.',
        self::Washing       => 'Cucianmu sedang dicuci. 🫧',
        self::Ironing       => 'Cucianmu sedang disetrika. 👕',
        self::Ready         => 'Kabar baik! Cucianmu sudah siap diambil atau diantar.',
        self::Done          => 'Pesanan selesai. Terima kasih sudah memakai jasa kami!',
    };
}
}