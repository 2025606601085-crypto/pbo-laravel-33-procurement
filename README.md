# E-Procurement Management System

## 1. Nama & Deskripsi Aplikasi
**E-Procurement Management System** adalah aplikasi web manajemen pengadaan barang dan jasa berbasis **Laravel** yang menerapkan prinsip-prinsip **Pemrograman Berorientasi Objek (PBO)**. Aplikasi ini membantu proses pencatatan paket pengadaan, evaluasi penawaran vendor secara otomatis menggunakan metode *Best Value* dan *Lowest Price*, hingga perhitungan rekapitulasi SPK beserta pajak PPN 11%.

---

## 2. Identitas Mahasiswa
* **Nama:** Iga Maharani
* **NPM:** 2025606601085
* **Kelas:** B (Semester 3)
* **Program Studi:** Sistem dan Teknologi Informasi
* **Universitas:** Universitas Muhammadiyah Pringsewu

---

## 3. Teknologi yang Digunakan
* **Bahasa Pemrograman:** PHP 8.x
* **Framework Backend:** Laravel
* **Autentikasi:** Laravel Breeze
* **Database:** MySQL (via XAMPP)
* **Frontend:** Blade Template, Tailwind CSS, Inline CSS
* **Version Control:** Git & GitHub

---

## 4. Daftar Fitur Aplikasi
* **Autentikasi Pengguna:** Login, Register, Logout, dan manajemen profil menggunakan Laravel Breeze.
* **Dashboard:** Ringkasan statistik dan navigasi cepat ke modul pengadaan.
* **Manajemen Paket Pengadaan (CRUD):** Tambah, lihat daftar, detail (`procurements.show`), ubah, dan hapus data pengadaan.
* **Evaluasi Vendor Otomatis:**
  * Metode **Best Value** (berdasarkan bobot harga dan kualitas teknis).
  * Metode **Lowest Price** (berdasarkan penawaran harga terendah).
* **Rekapitulasi SPK & Perhitungan Pajak:** Perhitungan otomatis nilai kontrak dan PPN 11%.

---

## 5. Pemetaan Implementasi 14 Materi PBO
Berikut adalah pemetaan konsep Pemrograman Berorientasi Objek (PBO) yang diterapkan pada proyek ini:

| No | Materi / Konsep PBO | Nama Class / Interface / File | Keterangan |
| :-: | :--- | :--- | :--- |
| 1 | Class & Object | `app/Models/Procurement.php` | Blueprint objek paket pengadaan |
| 2 | Property & Method | `app/Models/Procurement.php` | Atribut data & method logika bisnis |
| 3 | Constructor (`__construct`) | `app/Services/...` / Controller | Inisialisasi awal objek/service |
| 4 | Encapsulation (Public, Protected, Private) | `app/Http/Controllers/ProcurementController.php` | Pembatasan akses properti & method |
| 5 | Inheritance (Pewarisan) | `app/Models/Procurement.php` extends `Model` | Mewarisi fitur Eloquent Model |
| 6 | Method Overriding | `app/Services/BestValueEvaluator.php` | Penyesuaian method evaluasi dari induk |
| 7 | Abstract Class | `app/Services/BaseEvaluator.php` | Kerangka dasar evaluator vendor |
| 8 | Interface | `app/Contracts/EvaluatorInterface.php` | Kontrak method evaluasi penawaran |
| 9 | Polymorphism | `BestValueEvaluator` & `LowestPriceEvaluator` | Satu interface, beda perilaku evaluasi |
| 10 | Trait | `app/Models/User.php` (`HasFactory`, `Notifiable`) | Penggunaan ulang fungsi lintas class |
| 11 | Static Method & Property | `app/Helpers/TaxCalculator.php` | Perhitungan PPN 11% secara statis |
| 12 | Namespace & Autoloading | `namespace App\Http\Controllers;` | Pengelompokan struktur folder PSR-4 |
| 13 | Dependency Injection | `ProcurementController.php` | Menyuntikkan `Request` & Service ke method |
| 14 | Exception Handling | `try { ... } catch (\Exception $e) { ... }` | Penanganan error saat proses simpan/evaluasi |


---

## 6. Panduan Instalasi & Konfigurasi Database dari Awal

1. **Clone Repository**
   ```bash
   git clone https://github.com/2025606601085-crypto/pbo-laravel-33-procurement.git
   cd pbo-laravel-33-procurement
   ```

---

## 7. Screenshot Tampilan Aplikasi

<img width="943" height="438" alt="image" src="https://github.com/user-attachments/assets/af3ce8cb-f9b1-4b4c-b288-4bb31ce4a121" />
<img width="960" height="451" alt="image" src="https://github.com/user-attachments/assets/52ce7f55-7f63-447a-91d4-b99bb2257de8" />
<img width="960" height="446" alt="image" src="https://github.com/user-attachments/assets/2645c09b-6182-4913-bca4-0897865bb678" />
<img width="959" height="425" alt="image" src="https://github.com/user-attachments/assets/da60803a-e34f-40b0-b699-bc9042f13563" />




   
