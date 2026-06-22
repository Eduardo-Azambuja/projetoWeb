<?php

try {
    $pdo = new PDO('pgsql:host=127.0.0.1;port=5432;dbname=web3-projeto', 'postgres', 'dudupostgresql');
    $stmt = $pdo->query("SELECT table_schema, table_name FROM information_schema.tables WHERE table_schema IN ('public','pg_catalog') ORDER BY table_schema, table_name");
    foreach ($stmt as $row) {
        echo $row['table_schema'] . '.' . $row['table_name'] . PHP_EOL;
    }
    echo "\nColumns for usuarios:\n";
    $stmt2 = $pdo->query("SELECT column_name, data_type, is_nullable FROM information_schema.columns WHERE table_name = 'usuarios' ORDER BY ordinal_position");
    foreach ($stmt2 as $row) {
        echo $row['column_name'] . ' | ' . $row['data_type'] . ' | ' . $row['is_nullable'] . PHP_EOL;
    }
    echo "\nColumns for perfis:\n";
    $stmt3 = $pdo->query("SELECT column_name, data_type, is_nullable FROM information_schema.columns WHERE table_name = 'perfis' ORDER BY ordinal_position");
    foreach ($stmt3 as $row) {
        echo $row['column_name'] . ' | ' . $row['data_type'] . ' | ' . $row['is_nullable'] . PHP_EOL;
    }
} catch (PDOException $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}
