# 🧺 Laundry App

Sistem manajemen laundry berbasis Laravel: pelanggan memesan dan melacak cucian,
admin/kasir mengelola order, pembayaran, dan laporan.

![Tests](https://github.com/--)

**🔗 Demo:** --

## Akun demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@laundry.test | password |
| Kasir | kasir@laundry.test | password |
| Pelanggan | budi@laundry.test | password |

> Data di situs demo hanya contoh dan dapat di-reset kapan saja.
> Pembayaran memakai **Midtrans Sandbox** (tidak ada uang sungguhan).
> Kartu uji: `4811 1111 1111 1114`, CVV `123`, OTP `112233`.

## Screenshot

(Dashboard, form order, timeline status, invoice PDF, halaman bayar)

## Fitur

**Pelanggan**: registrasi/login, buat pesanan (antar-jemput atau walk-in), lacak status
via timeline, riwayat, unduh invoice PDF, bayar online (Midtrans).

**Admin/Kasir**: CRUD layanan, input order walk-in, update status dengan audit log,
cetak struk thermal + QR, tandai lunas tunai, dashboard pendapatan, laporan Excel/PDF.

**Otomatis**: email notifikasi saat status berubah (queue), estimasi selesai otomatis.

## Tech stack

Laravel 12 · PHP 8.3 · MySQL · Blade + Tailwind + Alpine.js · Chart.js ·
Midtrans Snap · DomPDF · Laravel Excel · GitHub Actions · Docker · Railway

## Keputusan teknis

- **Service class** (`OrderService`, `PaymentService`, `ReportService`): controller tetap tipis.
- **Enum + tabel log** untuk alur status, setiap perubahan tercatat (siapa dan kapan).
- **Event/Listener + Queue**: notifikasi tidak memperlambat kasir.
- **`price_snapshot`** di order_items: perubahan harga tidak mengubah order lama.
- **Webhook Midtrans** diverifikasi signature (SHA512, `hash_equals`), idempotent, dan memakai `lockForUpdate`.
- **Policy** mencegah IDOR: pelanggan hanya bisa membuka order miliknya.
- **Agregasi di database** (conditional aggregation) dengan index; ekspor Excel memakai chunking.
- **Feature test** untuk alur order, notifikasi, pembayaran, invoice, dan laporan.

## Menjalankan di lokal

```bash
git clone https://github.com/USERNAME/laundry-app.git
cd laundry-app
composer install
npm install
cp .env.example .env
php artisan key:generate
# atur DB_* di .env, lalu:
php artisan migrate --seed
php artisan db:seed --class=DemoOrderSeeder
php artisan serve
npm run dev
php artisan queue:listen
```

## Testing

```bash
php artisan test
```
setiap ubah .env >> php artisan config:clear