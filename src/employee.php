<?php

function db(): PDO
{
    static $db = null;

    if ($db === null) {
        $host = getenv('DB_HOST') ?: 'localhost';
        $name = getenv('DB_NAME') ?: 'crud_karyawan';

        try {
            $db = new PDO(
                "mysql:host=$host;dbname=$name;charset=utf8mb4",
                getenv('DB_USER') ?: 'root',
                getenv('DB_PASS') ?: '',
                [
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // MariaDB binds the values itself, PHP never puts them into the SQL text.
                    PDO::ATTR_EMULATE_PREPARES => false,
                ],
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit('Database tidak bisa dihubungi. Cek DB_HOST, DB_USER, DB_PASS, dan DB_NAME.');
        }
    }

    return $db;
}

function search_employees(string $keyword): array
{
    $query = db()->prepare('SELECT * FROM karyawan WHERE nama LIKE :pattern ORDER BY nama, id');
    // Escaped so that % and _ in the keyword match literally instead of as wildcards.
    $query->execute(['pattern' => '%' . addcslashes($keyword, '%_\\') . '%']);

    return $query->fetchAll();
}

function find_employee(int $id): ?array
{
    $query = db()->prepare('SELECT * FROM karyawan WHERE id = :id');
    $query->execute(['id' => $id]);

    return $query->fetch() ?: null;
}

function insert_employee(array $employee): int
{
    db()->prepare(
        'INSERT INTO karyawan (nama, alamat, umur, jenis_kelamin) VALUES (:nama, :alamat, :umur, :jenis_kelamin)'
    )->execute($employee);

    return (int) db()->lastInsertId();
}

function update_employee(int $id, array $employee): void
{
    db()->prepare(
        'UPDATE karyawan SET nama = :nama, alamat = :alamat, umur = :umur, jenis_kelamin = :jenis_kelamin WHERE id = :id'
    )->execute([...$employee, 'id' => $id]);
}

function delete_employee(int $id): void
{
    db()->prepare('DELETE FROM karyawan WHERE id = :id')->execute(['id' => $id]);
}
