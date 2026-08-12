<?php

function connexionDB(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO(
            "pgsql:host=localhost;dbname=ecole;port=5432",
            "postgres",
            "1234"
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    return $pdo;
}

function prepare(PDO $pdo, string $sql, array $datas = []): PDOStatement {
    $statement = $pdo->prepare($sql);
    $statement->execute($datas);
    return $statement;
}

function query(PDO $pdo, string $sql, bool $single = false): array {
    $statement = $pdo->query($sql);
    $result = $single ? $statement->fetch() : $statement->fetchAll();
    return $result !== false ? $result : [];
}

function executeQuery(PDO $pdo, string $sql, array $datas = [], bool $single = false): array {
    $statement = prepare($pdo, $sql, $datas);
    $result = $single ? $statement->fetch() : $statement->fetchAll();
    return $result !== false ? $result : [];
}

function executeUpdate(PDO $pdo, string $sql, array $datas = []): int {
    $statement = prepare($pdo, $sql, $datas);
    return $statement->rowCount();
}