# Dashboard Monitoring IoT (Chart.js & AJAX)

Dashboard web ringan untuk memantau dan memvisualisasikan data sensor suhu dan kelembapan secara *real-time*. Proyek ini menerapkan komunikasi asinkron menggunakan **AJAX (Fetch API)** untuk mengambil data JSON dari server **PHP** dan menampilkannya ke dalam grafik garis interaktif **Chart.js** tanpa memuat ulang (*reload*) seluruh halaman web.

---

## Tampilan Dashboard

![Screenshot Dashboard Monitoring IoT](dashboard-iot.png)

---

## Inti Proyek

Sistem ini dirancang untuk memisahkan penyedia data (*backend*) dan antarmuka visual (*frontend*) dalam pemantauan data IoT:
* **Data Dinamis:** Nilai sensor disimulasikan dan dikirimkan dalam format JSON oleh PHP (`api_sensor.php`).
* **Tanpa Reload:** Browser memperbarui angka dan grafik secara diam-diam di latar belakang setiap **5 detik**.
* **Visualisasi Terkendali:** Grafik membatasi tampilan hanya pada **10 data terakhir** (pola *sliding window*) agar garis tetap rapi dan mudah dibaca.

---

## Cara Kerja

1. **Penyedia Data (`api_sensor.php`)**
   Menghasilkan data simulasi suhu (25.0–35.0 °C), kelembapan (60.0–90.0 %), dan penanda waktu (`Asia/Jakarta`), lalu mengirimkannya ke klien dengan header `Content-Type: application/json` menggunakan `json_encode()`.

2. **Pengambilan Data (`Fetch API`)**
   Fungsi `ambilData()` pada `index.html` memanggil `fetch('api_sensor.php')` secara asinkron. Respons server diubah menjadi objek JavaScript menggunakan `response.json()`.

3. **Pembaruan Kartu & Grafik (`Chart.js`)**
   * Nilai terbaru langsung diperbarui ke elemen HTML (`document.getElementById().innerText`).
   * Data baru ditambahkan ke array label dan dataset grafik dengan `.push()`.
   * Saat jumlah titik data melebihi 10, data paling lama (indeks pertama) dihapus menggunakan `.shift()`.
   * `chart.update()` dipanggil agar grafik menggambar ulang pergerakan garis secara langsung.

4. **Otomatisasi Interval**
   `ambilData()` dipanggil sekali saat halaman pertama kali dibuka, kemudian dijadwalkan berjalan berulang setiap 5.000 ms (5 detik) menggunakan `setInterval(ambilData, 5000)`.

---

## Struktur Folder

```text
dashboard_iot/
├── api_sensor.php      # Endpoint API JSON (data simulasi sensor)
├── index.html          # Antarmuka dashboard, Fetch API, dan konfigurasi Chart.js
├── dashboard-iot.png   # Screenshot tampilan dashboard
└── README.md           # Dokumentasi proyek# Dashboard Monitoring IoT (Chart.js & AJAX)

Dashboard web ringan untuk memantau dan memvisualisasikan data sensor suhu dan kelembapan secara *real-time*. Proyek ini menerapkan komunikasi asinkron menggunakan **AJAX (Fetch API)** untuk mengambil data JSON dari server **PHP** dan menampilkannya ke dalam grafik garis interaktif **Chart.js** tanpa memuat ulang (*reload*) seluruh halaman web.

---

## Tampilan Dashboard

![Screenshot Dashboard Monitoring IoT](dashboard-iot.png)

---

## Inti Proyek

Sistem ini dirancang untuk memisahkan penyedia data (*backend*) dan antarmuka visual (*frontend*) dalam pemantauan data IoT:
* **Data Dinamis:** Nilai sensor disimulasikan dan dikirimkan dalam format JSON oleh PHP (`api_sensor.php`).
* **Tanpa Reload:** Browser memperbarui angka dan grafik secara diam-diam di latar belakang setiap **5 detik**.
* **Visualisasi Terkendali:** Grafik membatasi tampilan hanya pada **10 data terakhir** (pola *sliding window*) agar garis tetap rapi dan mudah dibaca.

---

## Cara Kerja

1. **Penyedia Data (`api_sensor.php`)**
   Menghasilkan data simulasi suhu (25.0–35.0 °C), kelembapan (60.0–90.0 %), dan penanda waktu (`Asia/Jakarta`), lalu mengirimkannya ke klien dengan header `Content-Type: application/json` menggunakan `json_encode()`.

2. **Pengambilan Data (`Fetch API`)**
   Fungsi `ambilData()` pada `index.html` memanggil `fetch('api_sensor.php')` secara asinkron. Respons server diubah menjadi objek JavaScript menggunakan `response.json()`.

3. **Pembaruan Kartu & Grafik (`Chart.js`)**
   * Nilai terbaru langsung diperbarui ke elemen HTML (`document.getElementById().innerText`).
   * Data baru ditambahkan ke array label dan dataset grafik dengan `.push()`.
   * Saat jumlah titik data melebihi 10, data paling lama (indeks pertama) dihapus menggunakan `.shift()`.
   * `chart.update()` dipanggil agar grafik menggambar ulang pergerakan garis secara langsung.

4. **Otomatisasi Interval**
   `ambilData()` dipanggil sekali saat halaman pertama kali dibuka, kemudian dijadwalkan berjalan berulang setiap 5.000 ms (5 detik) menggunakan `setInterval(ambilData, 5000)`.

---

## Struktur Folder

```text
dashboard-iot/
├── api_sensor.php      # Endpoint API JSON (data simulasi sensor)
├── index.html          # Antarmuka dashboard, Fetch API, dan konfigurasi Chart.js
├── dashboard-iot.png   # Screenshot tampilan dashboard
└── README.md           # Dokumentasi proyek
