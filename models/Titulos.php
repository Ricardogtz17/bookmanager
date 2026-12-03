<?php
class Titulo
{
    private PDO $db;

    private string  $id_titulo    = '';
    private string  $titulo       = '';
    private string  $tipo         = '';
    private string  $id_pub       = '';
    private ?string $precio       = null;
    private ?string $avance       = null;
    private ?string $total_ventas = null;
    private string  $notas        = '';
    private string  $fecha_pub    = '';
    private string  $contrato     = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Convierte '' en null para los campos numéricos opcionales
    private function opcional($v): ?string
    {
        $v = trim((string) $v);
        return $v === '' ? null : $v;
    }

    private function asignar(array $d): void
    {
        $this->id_titulo    = trim($d['id_titulo'] ?? '');
        $this->titulo       = trim($d['titulo']    ?? '');
        $this->tipo         = trim($d['tipo']      ?? '');
        $this->id_pub       = trim($d['id_pub']    ?? '');
        $this->precio       = $this->opcional($d['precio']       ?? '');
        $this->avance       = $this->opcional($d['avance']       ?? '');
        $this->total_ventas = $this->opcional($d['total_ventas'] ?? '');
        $this->notas        = trim($d['notas']     ?? '');
        $this->fecha_pub    = trim($d['fecha_pub'] ?? '');
        $this->contrato     = trim($d['contrato']  ?? '');
    }

    public function validar(array $d, bool $esNuevo = true): array
    {
        $this->asignar($d);
        $errores = [];

        if ($esNuevo) {
            if ($this->id_titulo === '') {
                $errores[] = 'El ID del título es obligatorio.';
            } elseif (strlen($this->id_titulo) > 6) {
                $errores[] = 'El ID no puede tener más de 6 caracteres.';
            } elseif ($this->existe($this->id_titulo)) {
                $errores[] = 'Ya existe un título con ese ID.';
            }
        }

        if ($this->titulo === '') {
            $errores[] = 'El título no puede estar vacío.';
        } elseif (strlen($this->titulo) > 60) {
            $errores[] = 'El título no puede superar 60 caracteres.';
        }

        if ($this->tipo === '') {
            $errores[] = 'El tipo es obligatorio.';
        } elseif (strlen($this->tipo) > 15) {
            $errores[] = 'El tipo no puede superar 15 caracteres.';
        }

        if ($this->id_pub === '') {
            $errores[] = 'Debes seleccionar una editorial.';
        } elseif (!$this->existePublicador($this->id_pub)) {
            $errores[] = 'La editorial seleccionada no existe.';
        }

        if ($this->precio !== null && (!is_numeric($this->precio) || (float) $this->precio < 0)) {
            $errores[] = 'El precio no puede ser negativo y debe ser un número.';
        }
        if ($this->avance !== null && (!is_numeric($this->avance) || (float) $this->avance < 0)) {
            $errores[] = 'El avance no puede ser negativo y debe ser un número.';
        }
        if ($this->total_ventas !== null && filter_var($this->total_ventas, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
            $errores[] = 'El total de ventas debe ser un entero mayor o igual a 0.';
        }

        if (strlen($this->notas) > 255) {
            $errores[] = 'Las notas no pueden superar 255 caracteres.';
        }

        $f = DateTime::createFromFormat('Y-m-d', $this->fecha_pub);
        if (!$f || $f->format('Y-m-d') !== $this->fecha_pub) {
            $errores[] = 'La fecha de publicación es obligatoria y debe ser válida.';
        }

        if (!in_array($this->contrato, ['0', '1'], true)) {
            $errores[] = 'Selecciona si el título tiene contrato.';
        }

        return $errores;
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function existePublicador(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // Método que alimenta el <select> de editoriales
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Tipos ya usados, para sugerirlos en el formulario
    public function getTipos(): array
    {
        $stmt = $this->db->prepare('SELECT DISTINCT tipo FROM titulos ORDER BY tipo');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getAll(): array
    {
        $sql = 'SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                ORDER BY t.id_titulo';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(array $datos): bool
    {
        $this->asignar($datos);
        $sql = 'INSERT INTO titulos
                (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES (:id, :titulo, :tipo, :pub, :precio, :avance, :ventas, :notas, :fecha, :contrato)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'       => $this->id_titulo,
            ':titulo'   => $this->titulo,
            ':tipo'     => $this->tipo,
            ':pub'      => $this->id_pub,
            ':precio'   => $this->precio,
            ':avance'   => $this->avance,
            ':ventas'   => $this->total_ventas,
            ':notas'    => $this->notas,
            ':fecha'    => $this->fecha_pub . ' 12:00:00',
            ':contrato' => $this->contrato,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->asignar($datos);
        $sql = 'UPDATE titulos SET
                    titulo = :titulo, tipo = :tipo, id_pub = :pub, precio = :precio,
                    avance = :avance, total_ventas = :ventas, notas = :notas,
                    fecha_pub = :fecha, contrato = :contrato
                WHERE id_titulo = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'   => $this->titulo,
            ':tipo'     => $this->tipo,
            ':pub'      => $this->id_pub,
            ':precio'   => $this->precio,
            ':avance'   => $this->avance,
            ':ventas'   => $this->total_ventas,
            ':notas'    => $this->notas,
            ':fecha'    => $this->fecha_pub . ' 12:00:00',
            ':contrato' => $this->contrato,
            ':id'       => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        return $stmt->execute([':id' => $id]);
    }
}