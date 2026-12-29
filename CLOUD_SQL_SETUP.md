# Setup Google Cloud SQL untuk KITAMITRA

## 1. Buat instance MySQL

1. Buka [Google Cloud SQL](https://console.cloud.google.com/sql/instances).
2. Klik **Create instance**.
3. Pilih **MySQL**.
4. Masukkan instance ID:

   ```text
   kitamitra-mysql
   ```

5. Pilih region:

   ```text
   asia-southeast2
   ```

6. Pilih MySQL 8.0.
7. Buat password untuk user `root`.
8. Simpan password ini di password manager, jangan commit atau kirim ke chat.

## 2. Aktifkan akses jaringan

1. Setelah instance selesai dibuat, buka **Connections**.
2. Aktifkan **Public IP**.
3. Pada bagian **Authorized networks**, tambahkan alamat IP yang perlu mengakses database.
4. Untuk pengujian awal dari Laragon, tambahkan Public IPv4 komputer melalui:
   `https://whatismyipaddress.com`

Vercel menggunakan jaringan dinamis, sehingga akses publik memerlukan aturan atau koneksi Cloud SQL Connector yang aman.

## 3. Buat database

Buka Cloud SQL **Databases**, lalu buat:

```text
kitamitra_db
```

Atau gunakan Cloud SQL Studio:

```sql
CREATE DATABASE kitamitra_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

## 4. Impor data

Gunakan file ekspor yang sudah dibuat:

[kitamitra_db.sql](/C:/Users/LENOVO/.copilot/session-state/bc65fd38-f54b-4598-bd7e-ce2137662f38/files/kitamitra_db.sql)

Impor file tersebut dari Cloud SQL Studio atau MySQL Client.

## 5. Public IP

Setelah instance aktif, buka **Overview** dan salin:

```text
Public IP address
```

Nilai tersebut digunakan sebagai `DB_HOST`.

`127.0.0.1` tidak dapat digunakan dari Vercel.

## 6. Environment Variables Vercel

Tambahkan di Vercel Project:
**Settings > Environment Variables > Production**

```env
DB_CONNECTION=mysql
DB_HOST=<PUBLIC_IP_CLOUD_SQL>
DB_PORT=3306
DB_DATABASE=kitamitra_db
DB_USERNAME=root
DB_PASSWORD=<PASSWORD_USER_ROOT>
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Set `DB_PASSWORD` sebagai Secret/Sensitive.
