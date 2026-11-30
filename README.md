# 5025251172_Todo-App

Nama: Zainab Ammar Zahra <br>
NRP: 5025251172

## Description
[E07] The Surface Realm - Deployment

## Preview

### Website Deployment

Todo App di-deploy menggunakan Back4app Containers agar frontend dan backend PHP dapat diakses melalui HTTPS. Database PostgreSQL menggunakan Neon sebagai layanan database online.

**Live Website:** [Todo App E07](https://5025251172todoapp-w80f5avk.back4.app/)

**REST API:** [Todo App REST API](https://5025251172todoapp-w80f5avk.back4.app/api.php?scope=personal)

URL Back4app Free bersifat sementara dan dapat berubah setelah deployment.

**Live Website**

<img width="959" height="503" alt="image" src="https://github.com/user-attachments/assets/b1049134-2c14-4669-a85c-7b06df158694" />


### Hosting Configuration

Todo App menggunakan Docker untuk menjalankan PHP 8.3 dan Apache pada Back4app Containers. Frontend, backend, dan REST API dijalankan dalam satu container, sedangkan database PostgreSQL menggunakan Neon.

| Component | Technology / Service |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP 8.3 |
| REST API | PHP |
| Database | PostgreSQL |
| Database Hosting | Neon |
| Web Hosting | Back4app Containers |
| Web Server | Apache |
| Container | Docker |
| Application Port | 10000 |
| Protocol | HTTPS |
| GitHub Branch | E07 |

**Back4app Deployment**

<img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/066f369c-b481-4bb1-9568-e4a4e0405b72" />


### Environment Variables

Environment variables digunakan agar konfigurasi database dan API key tidak ditulis langsung pada source code.

| File | Fungsi |
|---|---|
| `.env` | Menyimpan environment variables lokal |
| `.env.example` | Contoh konfigurasi tanpa credentials |
| `.gitignore` | Mengecualikan file sensitif dari Git |
| `.dockerignore` | Mengecualikan file sensitif dari Docker build |
| `config.php` | Membaca environment variables dan menghubungkan database |

Environment variables yang digunakan:

```env
DB_HOST=neon_host
DB_PORT=5432
DB_NAME=todo_e07
DB_USER=database_user
DB_PASSWORD=password
DB_SSLMODE=require
DB_ENDPOINT=
TODO_API_KEY=api_key
```

Pada Back4app, environment variables dimasukkan melalui dashboard tanpa mengunggah file `.env`.

**Environment Configuration**

<img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/3be9939c-463e-40ba-ab0e-437e80fa3b97" />


### Database Migration

Database PostgreSQL lokal dari E04 dipindahkan ke Neon agar data task tetap dapat digunakan setelah aplikasi di-deploy.

Proses migrasi dilakukan menggunakan fitur Backup dan Restore pada pgAdmin. Database online menggunakan nama `todo_e07`.

**PostgreSQL Neon**

<img width="476" height="109" alt="image" src="https://github.com/user-attachments/assets/6ca52a98-43d9-49b6-98ea-816ee01b5c55" />


### Docker Configuration

Docker digunakan untuk menyiapkan environment aplikasi agar PHP dan Apache dapat dijalankan secara konsisten pada hosting.

Dockerfile menggunakan image `php:8.3-apache`, mengaktifkan ekstensi `pdo_pgsql` dan `mbstring`, serta mengonfigurasi Apache pada port `10000`.

Konfigurasi Apache juga diperbarui agar folder ikon PWA tidak mengalami konflik dengan alias `/icons/` bawaan Apache.

| Configuration | Fungsi |
|---|---|
| `php:8.3-apache` | Menjalankan PHP dan Apache |
| `pdo_pgsql` | Menghubungkan PHP dengan PostgreSQL |
| `mbstring` | Mendukung pengolahan string |
| `rewrite` | Mengaktifkan aturan rewrite Apache |
| `headers` | Mendukung pengaturan HTTP headers |
| `COPY` | Menyalin source code ke container |
| `EXPOSE 10000` | Mendeklarasikan port aplikasi |

### RESTful API

Todo App tetap menggunakan RESTful API dari E06 untuk mengelola task melalui HTTP method `GET`, `POST`, `PUT`, `PATCH`, dan `DELETE`.

API diimplementasikan pada `api.php` dan terhubung dengan PostgreSQL Neon melalui `config.php`.

### API Endpoints

| Method | Endpoint | Fungsi | Success Code |
|---|---|---|---|
| GET | `api.php?scope=personal` | Mengambil seluruh task | 200 OK |
| GET | `api.php?id=1&scope=personal` | Mengambil task berdasarkan ID | 200 OK |
| POST | `api.php?scope=personal` | Menambahkan task baru | 201 Created |
| PUT | `api.php?id=1&scope=personal` | Memperbarui data task | 200 OK |
| PATCH | `api.php?id=1&scope=personal` | Mengubah status Completed/Pending | 200 OK |
| DELETE | `api.php?id=1&scope=personal` | Menghapus task | 204 No Content |

Parameter `scope` digunakan untuk menentukan kategori task, yaitu `personal` atau `shared`.

### GET Request

Method `GET` digunakan untuk mengambil data task dari database PostgreSQL Neon melalui REST API online.

Pengujian dilakukan menggunakan Postman dengan mengirim request GET ke endpoint HTTPS Back4app.

Jika berhasil, API mengembalikan response code `200 OK` dan data task dalam format JSON.

**GET Personal Tasks**

<img width="720" height="434" alt="image" src="https://github.com/user-attachments/assets/2ab07943-2b9e-404c-9bc0-8260a99d78c9" />


**GET Shared Tasks**

<img width="721" height="434" alt="image" src="https://github.com/user-attachments/assets/e3a810fe-6185-47fa-9f75-e1e168f893d6" />


### POST Request

Method `POST` digunakan untuk menambahkan task baru ke database PostgreSQL Neon.

Data task dikirim melalui Postman ke REST API online. Jika berhasil, API mengembalikan response code `201 Created`.

<img width="719" height="435" alt="image" src="https://github.com/user-attachments/assets/e0fee303-ea61-4900-bf98-1264d38a68d4" />


### PUT Request

Method `PUT` digunakan untuk memperbarui data task seperti `title`, `description`, `due_date`, dan `notification_time`.

Jika berhasil, API mengembalikan response code `200 OK`.

<img width="720" height="434" alt="image" src="https://github.com/user-attachments/assets/e2d8083a-5497-4b87-b8ba-9cfdd9a19219" />


### PATCH Request

Method `PATCH` digunakan untuk mengubah status task menjadi Completed atau Pending tanpa mengubah data task lainnya.

Jika berhasil, API mengembalikan response code `200 OK`.

<img width="721" height="431" alt="image" src="https://github.com/user-attachments/assets/2b2b5c1c-f322-485f-997c-6faa2c82393f" />


### DELETE Request

Method `DELETE` digunakan untuk menghapus task berdasarkan ID.

Jika berhasil, API mengembalikan response code `204 No Content` tanpa response body.

<img width="719" height="434" alt="image" src="https://github.com/user-attachments/assets/969a9c0d-d0fd-4e69-a63a-8723919937cf" />


### HTTP Response Codes

Setiap endpoint menggunakan HTTP response code sesuai dengan hasil request.

| Response Code | Keterangan |
|---|---|
| 200 OK | Request berhasil |
| 201 Created | Task berhasil ditambahkan |
| 204 No Content | Task berhasil dihapus |
| 400 Bad Request | Parameter atau format request tidak valid |
| 404 Not Found | Task tidak ditemukan |
| 405 Method Not Allowed | HTTP method tidak didukung |
| 422 Unprocessable Content | Data tidak memenuhi validasi |
| 500 Internal Server Error | Terjadi kesalahan pada server |

### Task Management

Todo App menyediakan fitur pengelolaan task, mulai dari menambahkan, melihat, mengedit, hingga menghapus task.

Task dapat dikelompokkan ke dalam kategori Personal dan Shared, serta ditandai sebagai Completed atau Pending.

**Personal Tasks**

<img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/858fd427-2a13-4a2a-8713-3c6b34e62fbe" />

<img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/a24c5ca1-d4b6-481a-a93a-17e3bd3b58aa" />


**Shared Tasks**

<img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/90fdd8d8-45ec-4d57-9726-f7cbf827bd65" />

<img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/a89850c1-76f8-4830-b3ca-d8dd0e1ae975" />


**Completed Tasks**

<img width="960" height="540" alt="image" src="https://github.com/user-attachments/assets/f0a39c12-1d84-43de-873f-b1cab07e0412" />


### Progressive Web App (PWA)

Todo App menggunakan `manifest.json` dan `service-worker.js` untuk mendukung Progressive Web App.

Aplikasi menyediakan ikon berukuran `192x192` dan `512x512`. Konfigurasi Apache diperbaiki agar kedua ikon dapat diakses melalui HTTPS tanpa konflik dengan alias bawaan Apache.

| File | Fungsi |
|---|---|
| `manifest.json` | Konfigurasi Progressive Web App |
| `service-worker.js` | Mengelola cache dan fitur offline |
| `offline.html` | Menampilkan halaman fallback offline |
| `icons/icon-192.png` | Ikon PWA berukuran 192x192 |
| `icons/icon-512.png` | Ikon PWA berukuran 512x512 |

**PWA Icons**

<img width="959" height="502" alt="image" src="https://github.com/user-attachments/assets/aa2a88ca-0386-4916-8251-f02c8a601b6e" />

<img width="959" height="502" alt="image" src="https://github.com/user-attachments/assets/5a260df4-d759-49c9-96d3-5ab1301194eb" />


### Deployment Testing

Pengujian dilakukan untuk memastikan frontend, backend, REST API, dan database berfungsi setelah deployment.

| Testing | Expected Result |
|---|---|
| HTTPS Website | Todo App dapat diakses melalui HTTPS |
| Frontend | HTML, CSS, dan JavaScript berjalan |
| Database Connection | Aplikasi dapat membaca data dari Neon |
| GET | Mengambil data task dalam format JSON |
| POST | Menambahkan task baru |
| PUT | Memperbarui data task |
| PATCH | Mengubah status task |
| DELETE | Menghapus task |
| Data Persistence | Data tetap tersimpan setelah refresh |
| PWA Icons | Ikon 192x192 dan 512x512 dapat diakses |

### Notes

Aplikasi menggunakan Back4app Containers Free dengan URL sementara. URL dapat berubah atau tidak tersedia setelah masa aktifnya berakhir.

Database PostgreSQL Neon digunakan sebagai layanan database eksternal agar data task tersimpan secara terpisah dari container.

File upload yang disimpan pada filesystem container memerlukan penyimpanan persisten agar tetap tersedia setelah redeployment.
