<?php
/**
 * Modelo Titulo: catálogo de piscinas inflables y accesorios.
 * Tabla: titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
 * Equivalencias en la interfaz: titulo = nombre del producto, id_pub = fabricante,
 * avance = costo unitario, notas = descripción, fecha_pub = fecha de ingreso, contrato = disponible (1/0).
 */
class Titulo
{
    public const TIPOS = [
        'infantil'    => 'Infantil',
        'familiar'    => 'Familiar',
        'redonda'     => 'Redonda',
        'rectangular' => 'Rectangular',
        'con_toldo'   => 'Con toldo',
        'con_tobogan' => 'Con tobogán',
        'accesorio'   => 'Accesorio',
    ];

    private PDO $db;

    private string $id_titulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private string $id_pub = '';
    private float $precio = 0.0;
    private float $avance = 0.0;
    private int $total_ventas = 0;
    private string $notas = '';
    private string $fecha_pub = '';
    private string $contrato = '0';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // ---------- Getters ----------
    public function getIdTitulo(): string { return $this->id_titulo; }
    public function getTitulo(): string { return $this->titulo; }
    public function getTipo(): string { return $this->tipo; }
    public function getIdPub(): string { return $this->id_pub; }
    public function getPrecio(): float { return $this->precio; }
    public function getAvance(): float { return $this->avance; }
    public function getTotalVentas(): int { return $this->total_ventas; }
    public function getNotas(): string { return $this->notas; }
    public function getFechaPub(): string { return $this->fecha_pub; }
    public function getContrato(): string { return $this->contrato; }

    private static function numero(mixed $valor): string
    {
        return str_replace(',', '.', trim((string)$valor));
    }

    private function cargar(array $datos): void
    {
        $this->id_titulo    = trim($datos['id_titulo'] ?? '');
        $this->titulo       = trim($datos['titulo'] ?? '');
        $this->tipo         = trim($datos['tipo'] ?? '');
        $this->id_pub       = trim($datos['id_pub'] ?? '');
        $this->precio       = (float)self::numero($datos['precio'] ?? 0);
        $this->avance       = (float)self::numero($datos['avance'] ?? 0);
        $this->total_ventas = (int)($datos['total_ventas'] ?? 0);
        $this->notas        = trim($datos['notas'] ?? '');
        $this->fecha_pub    = trim($datos['fecha_pub'] ?? '') . ' 00:00:00';
        $this->contrato     = isset($datos['contrato']) ? '1' : '0';
    }

    public function validar(array $datos, bool $esNuevo = true): array
    {
        $errores = [];
        $id      = trim($datos['id_titulo'] ?? '');
        $nombre  = trim($datos['titulo'] ?? '');
        $tipo    = trim($datos['tipo'] ?? '');
        $idPub   = trim($datos['id_pub'] ?? '');
        $precio  = self::numero($datos['precio'] ?? '');
        $costo   = self::numero($datos['avance'] ?? '0');
        $ventas  = trim((string)($datos['total_ventas'] ?? '0'));
        $notas   = trim($datos['notas'] ?? '');
        $fecha   = trim($datos['fecha_pub'] ?? '');

        if ($esNuevo) {
            if (!preg_match('/^[A-Za-z0-9]{1,6}$/', $id)) {
                $errores['id_titulo'] = 'El código debe tener de 1 a 6 letras o números.';
            } elseif ($this->exists($id)) {
                $errores['id_titulo'] = 'Ya existe un producto con ese código.';
            }
        }
        if ($nombre === '') {
            $errores['titulo'] = 'El nombre del producto no puede estar vacío.';
        } elseif (mb_strlen($nombre) > 60) {
            $errores['titulo'] = 'El nombre admite máximo 60 caracteres.';
        }
        if (!array_key_exists($tipo, self::TIPOS)) {
            $errores['tipo'] = 'Selecciona un tipo de producto.';
        }
        if ($idPub === '' || !$this->publicadorExiste($idPub)) {
            $errores['id_pub'] = 'Selecciona un fabricante de la lista.';
        }
        if (!is_numeric($precio) || (float)$precio < 0) {
            $errores['precio'] = 'El precio debe ser un número igual o mayor a 0.';
        }
        if ($costo !== '' && (!is_numeric($costo) || (float)$costo < 0)) {
            $errores['avance'] = 'El costo debe ser un número igual o mayor a 0.';
        }
        if ($ventas !== '' && !ctype_digit($ventas)) {
            $errores['total_ventas'] = 'Las unidades vendidas deben ser un número entero (0 o más).';
        }
        if (mb_strlen($notas) > 255) {
            $errores['notas'] = 'La descripción admite máximo 255 caracteres.';
        }
        $d = DateTime::createFromFormat('Y-m-d', $fecha);
        if (!$d || $d->format('Y-m-d') !== $fecha) {
            $errores['fecha_pub'] = 'Ingresa una fecha válida.';
        }
        return $errores;
    }

    // ---------- Operaciones CRUD (todas con sentencias preparadas) ----------

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, p.nombre_pub
               FROM titulos t
          LEFT JOIN publicadores p ON p.id_pub = t.id_pub
           ORDER BY t.titulo'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, p.nombre_pub
               FROM titulos t
          LEFT JOIN publicadores p ON p.id_pub = t.id_pub
              WHERE t.id_titulo = :id'
        );
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    public function exists(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Fabricantes (tabla publicadores) para llenar el <select> del formulario. */
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function publicadorExiste(string $idPub): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $idPub]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $datos): bool
    {
        $this->cargar($datos);
        $stmt = $this->db->prepare(
            'INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
             VALUES (:id, :titulo, :tipo, :pub, :precio, :avance, :ventas, :notas, :fecha, :contrato)'
        );
        return $stmt->execute([
            ':id'       => $this->id_titulo,
            ':titulo'   => $this->titulo,
            ':tipo'     => $this->tipo,
            ':pub'      => $this->id_pub,
            ':precio'   => $this->precio,
            ':avance'   => $this->avance,
            ':ventas'   => $this->total_ventas,
            ':notas'    => $this->notas,
            ':fecha'    => $this->fecha_pub,
            ':contrato' => $this->contrato,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->cargar($datos);
        $stmt = $this->db->prepare(
            'UPDATE titulos
                SET titulo = :titulo, tipo = :tipo, id_pub = :pub, precio = :precio, avance = :avance,
                    total_ventas = :ventas, notas = :notas, fecha_pub = :fecha, contrato = :contrato
              WHERE id_titulo = :id'
        );
        return $stmt->execute([
            ':titulo'   => $this->titulo,
            ':tipo'     => $this->tipo,
            ':pub'      => $this->id_pub,
            ':precio'   => $this->precio,
            ':avance'   => $this->avance,
            ':ventas'   => $this->total_ventas,
            ':notas'    => $this->notas,
            ':fecha'    => $this->fecha_pub,
            ':contrato' => $this->contrato,
            ':id'       => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        return $stmt->execute([':id' => $id]);
    }

    // ---------- Datos para el panel de inicio ----------

    public function getResumen(): array
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS productos,
                    COALESCE(SUM(total_ventas), 0) AS unidades,
                    COALESCE(SUM(contrato = '1'), 0) AS disponibles
               FROM titulos"
        );
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getRecientes(int $limite = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id_titulo, t.titulo, t.tipo, t.precio, t.fecha_pub, p.nombre_pub
               FROM titulos t
          LEFT JOIN publicadores p ON p.id_pub = t.id_pub
           ORDER BY t.fecha_pub DESC, t.id_titulo DESC
              LIMIT :limite'
        );
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
