<?php
class Tienda
{
    private PDO $db;

    private string $id_tienda     = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad        = '';
    private string $estado        = '';
    private string $pais          = '';
    private string $cod_postal    = '';
    private string $terminos      = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Carga y limpia los datos recibidos (encapsulamiento)
    private function asignar(array $d): void
    {
        $this->id_tienda     = trim($d['id_tienda']     ?? '');
        $this->nombre_tienda = trim($d['nombre_tienda'] ?? '');
        $this->direcc_tienda = trim($d['direcc_tienda'] ?? '');
        $this->ciudad        = trim($d['ciudad']        ?? '');
        $this->estado        = trim($d['estado']        ?? '');
        $this->pais          = trim($d['pais']          ?? '');
        $this->cod_postal    = trim($d['cod_postal']    ?? '');
        $this->terminos      = trim($d['terminos']      ?? '');
    }

    // Devuelve un arreglo de errores (vacío si todo está bien)
    public function validar(array $d, bool $esNuevo = true): array
    {
        $this->asignar($d);
        $errores = [];

        if ($esNuevo) {
            if ($this->id_tienda === '') {
                $errores[] = 'El ID de la tienda es obligatorio.';
            } elseif (strlen($this->id_tienda) > 4) {
                $errores[] = 'El ID no puede tener más de 4 caracteres.';
            } elseif ($this->existe($this->id_tienda)) {
                $errores[] = 'Ya existe una tienda con ese ID.';
            }
        }
        if ($this->nombre_tienda === '') {
            $errores[] = 'El nombre de la tienda no puede estar vacío.';
        } elseif (strlen($this->nombre_tienda) > 40) {
            $errores[] = 'El nombre no puede superar 40 caracteres.';
        }
        if (strlen($this->direcc_tienda) > 40) $errores[] = 'La dirección no puede superar 40 caracteres.';
        if (strlen($this->ciudad) > 15)        $errores[] = 'La ciudad no puede superar 15 caracteres.';
        if (strlen($this->estado) > 2)         $errores[] = 'El estado debe tener máximo 2 caracteres.';
        if (strlen($this->pais) > 3)           $errores[] = 'El país debe tener máximo 3 caracteres.';
        if (strlen($this->cod_postal) > 5)     $errores[] = 'El código postal debe tener máximo 5 caracteres.';
        if (strlen($this->terminos) > 6)       $errores[] = 'Los términos deben tener máximo 6 caracteres.';

        return $errores;
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas ORDER BY id_tienda');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(array $datos): bool
    {
        $this->asignar($datos);
        $sql = 'INSERT INTO tiendas
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES (:id, :nombre, :direccion, :ciudad, :estado, :pais, :cp, :terminos)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'        => $this->id_tienda,
            ':nombre'    => $this->nombre_tienda,
            ':direccion' => $this->direcc_tienda,
            ':ciudad'    => $this->ciudad,
            ':estado'    => $this->estado,
            ':pais'      => $this->pais,
            ':cp'        => $this->cod_postal,
            ':terminos'  => $this->terminos,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->asignar($datos);
        $sql = 'UPDATE tiendas SET
                    nombre_tienda = :nombre, direcc_tienda = :direccion, ciudad = :ciudad,
                    estado = :estado, pais = :pais, cod_postal = :cp, terminos = :terminos
                WHERE id_tienda = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre'    => $this->nombre_tienda,
            ':direccion' => $this->direcc_tienda,
            ':ciudad'    => $this->ciudad,
            ':estado'    => $this->estado,
            ':pais'      => $this->pais,
            ':cp'        => $this->cod_postal,
            ':terminos'  => $this->terminos,
            ':id'        => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        return $stmt->execute([':id' => $id]);
    }
}