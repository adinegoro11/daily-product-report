# 🧾 Daily Product Report (LHP System)

* Aplikasi ini merupakan sistem **Kalkulator Laporan Harian Produksi (LHP)** berbasis Laravel.  
* Aplikasi menerima file JSON berisi data stok, transaksi, dan hasil fisik akhir untuk menghitung yield, loss/gain, serta menghasilkan file laporan output JSON otomatis.


## 🚀 Langkah Setup Project Laravel

### 1️⃣ Clone Project
Clone repository ke lokal:
```bash
git clone https://github.com/adinegoro11/daily-product-report.git
cd daily-product-report
```

### 2️⃣ Install Dependencies
Pastikan Composer sudah terpasang, kemudian jalankan:
```bash
composer install
```
Salin file environment:
```bash
cp .env.example .env
```

### 3️⃣ Jalankan Migrasi Database
```bash
php artisan migrate
```

### 4️⃣ Setup Storage Link
Perintah ini membuat symbolic link agar file hasil upload dan hasil export JSON bisa diakses dari folder public/storage:
```bash
php artisan storage:link
```

#### 5️⃣ Jalankan Server Laravel
```bash
php artisan serve
```
Server default akan berjalan di:
```bash
http://127.0.0.1:8000
```
### 6️⃣ Verifikasi API
Buka endpoint utama di browser untuk memastikan API aktif:
```bash
http://127.0.0.1:8000/api/
```
Jika API aktif, akan muncul respon JSON bawaan Laravel (biasanya 404 atau pesan dari route /api).

## 🧩 Testing API Menggunakan Postman

### Endpoint
```bash
POST http://127.0.0.1:8000/api/transactions
```

### Header
```bash
Content-Type: multipart/form-data
Accept: application/json
```

### Body (form-data)
| Key  | Type | Value |
| ------------- |:-------------:|:-------------:|
| data_harian   | File     | Pilih file `data_harian.json` dari komputer lokal kamu |

### 🔄 Cara Kirim Request

1. Buka Postman
2. Pilih method `POST`
3. Masukkan URL `http://127.0.0.1:8000/api/transactions`
4. Di tab Body → form-data, tambahkan:
    1. Key: data_harian
    2. Type: File
    3. Value: pilih file data_harian.json
5. Klik tombol **Send** untuk melihat respon JSON langsung
atau klik **Send and Download** untuk menyimpan hasil laporan JSON yang diekspor.

### 💾 Output File

File hasil export JSON akan otomatis tersimpan di: `public/storage/output/laporan_output_<timestamp>.json`

### 🧠 Catatan Tambahan
* Pastikan permission folder storage dan bootstrap/cache dapat ditulis: `chmod -R 775 storage bootstrap/cache`
* Jika menggunakan Windows (Laragon), file akan otomatis tersimpan di: `C:\laragon\www\daily-product-report\public\storage\output`
* Setiap kali file baru diupload, sistem akan membuat laporan baru dengan nama unik.

### Contoh Respon JSON
```
{
    "report_date": "2025-10-10",
    "tank_summaries": [
        {
            "tank_id": "T01",
            "product": "CPO",
            "opening_stock": 1500,
            "total_in": 550,
            "total_out": 0,
            "calculated_closing_stock": 2050,
            "physical_closing_stock": 2049.5,
            "loss_gain": 0.5
        },
        {
            "tank_id": "T02",
            "product": "CPO",
            "opening_stock": 2000,
            "total_in": 0,
            "total_out": 1000,
            "calculated_closing_stock": 1000,
            "physical_closing_stock": 999.8,
            "loss_gain": 0.2
        },
        {
            "tank_id": "T03",
            "product": "RBDPO",
            "opening_stock": 800,
            "total_in": 990,
            "total_out": 850,
            "calculated_closing_stock": 940,
            "physical_closing_stock": 940.1,
            "loss_gain": -0.1
        },
        {
            "tank_id": "T04",
            "product": "Olein",
            "opening_stock": 1200,
            "total_in": 592,
            "total_out": 700,
            "calculated_closing_stock": 1092,
            "physical_closing_stock": 1091.9,
            "loss_gain": 0.1
        },
        {
            "tank_id": "T05",
            "product": "Stearin",
            "opening_stock": 400,
            "total_in": 198,
            "total_out": 0,
            "calculated_closing_stock": 598,
            "physical_closing_stock": 598,
            "loss_gain": 0
        },
        {
            "tank_id": "T06",
            "product": "Empty",
            "opening_stock": 0,
            "total_in": 0,
            "total_out": 0,
            "calculated_closing_stock": 0,
            "physical_closing_stock": 0,
            "loss_gain": 0
        }
    ],
    "production_summary": {
        "cpo_processed_ton": 1000,
        "olein_produced_ton": 592,
        "stearin_produced_ton": 198,
        "total_product_produced_ton": 790,
        "yield_percentage": 79
    },
    "transaction_summary": {
        "total_received_ton": 500,
        "total_sold_ton": 700
    }
}
```

