# RH-WMS — Warehouse Management System

Aplikasi **Warehouse Management System (WMS)** berbasis **Laravel**, **MySQL**, dan **Bootstrap 5** dengan antarmuka **Navy Blue Glassmorphism** yang dirancang untuk pengelolaan pengadaan barang, pencatatan mutasi stok, pemantauan batas minimum stok, serta stock opname gudang secara terstruktur.

## Fitur Utama

* **Dashboard Gudang**: Ringkasan total SKU, total unit stok aktif, jumlah PO menunggu penerimaan, daftar barang *low stock*, serta log mutasi stok terbaru.
* **Modul Purchase**:
  * **Purchase Order (PO)**: Pembuatan PO multi-item dengan format pemisah ribuan otomatis pada input harga dan pembersihan nilai numerik sebelum penyimpanan.
  * **Goods Receipt**: Konfirmasi penerimaan barang atas PO aktif (`ordered` menjadi `received`) yang otomatis menambah stok item dan mencatat mutasi `IN`.
* **Modul Inventory**:
  * **Master Data Barang**: Pengelolaan SKU, nama barang, kategori, satuan, *min stock*, dan validasi penghapusan pada barang berstok aktif.
  * **Barang Masuk (Inbound) & Barang Keluar (Outbound)**: Pencatatan pergerakan stok non-PO dan pengeluaran barang dengan validasi agar stok tidak minus.
  * **Sisa Stok & Mutasi**: Pemantauan ketersediaan stok, filter *Low Stock*, dan riwayat kartu mutasi (`balance_after` dan `reference_no`).
  * **Stock Opname & Adjustment**: Perhitungan stok fisik aktual terhadap stok sistem dengan kalkulasi selisih otomatis (`type = adjustment`) dan transaksi database (`DB::transaction` + `lockForUpdate`).

## Tech Stack

* **Backend**: PHP 8.1+, Laravel Framework
* **Database**: MySQL
* **Frontend**: Blade Template, Bootstrap 5, Bootstrap Icons, Custom Navy Blue Glassmorphism

## Instalasi Lokal

1. *Clone* repositori:
   ```bash
   git clone [https://github.com/daudregenbawole/rh-wms.git](https://github.com/daudregenbawole/rh-wms.git)
   cd rh-wms