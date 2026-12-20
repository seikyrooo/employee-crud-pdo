# Employee CRUD (PDO)

Data karyawan dengan PHP native dan MariaDB: tambah, cari, ubah, hapus. Versi ini memakai PDO, versi mysqli ada di [employee-crud](https://github.com/seikyrooo/employee-crud).

```sh
docker compose up -d
```

Halamannya ada di http://localhost:8088 dan sudah berisi enam data contoh. Datanya tersimpan di volume, jadi tetap ada setelah `docker compose down`.

Semua query ada di `src/employee.php`. Itu satu-satunya berkas PHP yang berbeda di antara kedua versi.

Tanpa Docker (PHP 8.2 ke atas dan MariaDB):

```sh
mariadb -u root -e "CREATE DATABASE crud_karyawan"
mariadb -u root crud_karyawan < schema.sql
php -S localhost:8000 -t public
```

Koneksi bawaannya user `root` tanpa password di `localhost`. Bisa diganti lewat `DB_HOST`, `DB_USER`, `DB_PASS`, dan `DB_NAME`.
