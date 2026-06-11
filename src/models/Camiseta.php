<?php

require_once __DIR__ . '/../config/Database.php';

class Camiseta {

    public static function all() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM camisetas");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = Database::getConnection();

        $stmt = $db->prepare("
            SELECT * FROM camisetas
            WHERE id = :id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {

        $db = Database::getConnection();

        $stmt = $db->prepare("
            INSERT INTO camisetas
            (
                titulo,
                club,
                pais,
                tipo,
                color,
                precio,
                precio_oferta,
                detalles,
                codigo_producto
            )
            VALUES
            (
                :titulo,
                :club,
                :pais,
                :tipo,
                :color,
                :precio,
                :precio_oferta,
                :detalles,
                :codigo_producto
            )
        ");

        return $stmt->execute($data);
    }

    public static function update($id, $data) {

        $db = Database::getConnection();

        $stmt = $db->prepare("
            UPDATE camisetas
            SET
                titulo = :titulo,
                club = :club,
                pais = :pais,
                tipo = :tipo,
                color = :color,
                precio = :precio,
                precio_oferta = :precio_oferta,
                detalles = :detalles,
                codigo_producto = :codigo_producto
            WHERE id = :id
        ");

        $data['id'] = $id;

        return $stmt->execute($data);
    }

    public static function delete($id) {

        $db = Database::getConnection();

        $stmt = $db->prepare("
            DELETE FROM camisetas
            WHERE id = :id
        ");

        return $stmt->execute(['id' => $id]);
    }
}