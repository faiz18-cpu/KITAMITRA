# Deployment KITAMITRA ke Vercel

## 1. Google Cloud SQL

1. Buka Google Cloud Console:
   `https://console.cloud.google.com/sql/instances`
2. Klik **Create instance**.
3. Pilih **MySQL**.
4. Gunakan nama instance: `kitamitra-mysql`.
5. Pilih region: `asia-southeast2`.
6. Pilih edition dan tier sesuai kebutuhan/budget.
7. Buat password untuk user `root`.
8. Setelah instance aktif, buka instance dan masuk ke tab **Connections**.
9. Aktifkan **Public IP**.
10. Tambahkan alamat IP Vercel hanya setelah mengetahui rentang IP deployment.
11. Untuk pengujian awal, gunakan **IP publik instance** pada `DB_HOST`, bukan `127.0.0.1`.

Jangan isi password pada file repository atau chat.

## 2. Buat database

Di Cloud SQL Studio atau phpMyAdmin, buat database:

```sql
CREATE DATABASE kitamitra_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Jalankan file SQL lokal `kitamitra_db.sql` pada database cloud.

## 3. Environment Variables Vercel

Tambahkan variabel berikut di:

`Vercel Project > Settings > Environment Variables`

```env
APP_NAME=KITAMITRA
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-vercel-anda.vercel.app
APP_KEY=<APP_KEY_DARI_ENV_LARAGON>

DB_CONNECTION=mysql
DB_HOST=<PUBLIC_IP_CLOUD_SQL>
DB_PORT=3306
DB_DATABASE=kitamitra_db
DB_USERNAME=root
DB_PASSWORD=<PASSWORD_CLOUD_SQL>

FIREBASE_PROJECT_ID=kita-mitra
FIRESTORE_DATABASE=(default)
FIRESTORE_ENABLED=true
FIREBASE_CREDENTIALS_JSON=<ISI_JSON_SERVICE_ACCOUNT_SEBAGAI_SATU_STRING>

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
```

## 4. Cloud SQL Public IP

Setelah instance Cloud SQL aktif:

1. Buka instance Cloud SQL.
2. Klik **Overview**.
3. Cari bagian **Public IP address**.
4. Salin IP tersebut ke `DB_HOST`.

Contoh format:

```env
DB_HOST=34.101.xxx.xxx
```

`127.0.0.1` hanya digunakan di Laragon lokal.
