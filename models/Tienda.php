<?php
/**
 * Modelo Tienda: sucursales / puntos de venta de piscinas inflables.
 * Tabla: tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
 */
class Tienda
{
    public const TERMINOS = ['Net 15', 'Net 30', 'Net 60', 'Net 90'];

    private PDO $db;

    // Propiedades privadas (encapsulamiento)
    private string $id_tienda = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';
    private string $cod_postal = '';
    private string $terminos = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // ---------- Getters ----------
    public function getIdTienda(): string { return $this->id_tienda; }
    public function getNombreTienda(): string { return $this->nombre_tienda; }
    public function getDireccTienda(): string { return $this->direcc_tienda; }
    public function getCiudad(): string { return $this->ciudad; }
    public function getEstado(): string { return $this->estado; }
    public function getPais(): string { return $this->pais; }
    public function getCodPostal(): string { return $this->cod_postal; }
    public function getTerminos(): string { return $this->terminos; }

    /** Carga y limpia los datos recibidos (por ejemplo $_POST) en las propiedades. */
    private function cargar(array $datos): void
    {
        $this->id_tienda     = trim($datos['id_tienda'] ?? '');
        $this->nombre_tienda = trim($datos['nombre_tienda'] ?? '');
        $this->direcc_tienda = trim($datos['direcc_tienda'] ?? '');
        $this->ciudad        = trim($datos['ciudad'] ?? '');
        $this->estado        = strtoupper(trim($datos['estado'] ?? ''));
        $this->pais          = strtoupper(trim($datos['pais'] ?? ''));
        $this->cod_postal    = trim($datos['cod_postal'] ?? '');
        $this->terminos      = trim($datos['terminos'] ?? '');
    }

    /** Validaciones de negocio. Devuelve un arreglo campo => mensaje (vacío si todo está bien). */
    public function validar(array $datos, bool $esNuevo = true): array
    {
        $errores = [];
        $id        = trim($datos['id_tienda'] ?? '');
        $nombre    = trim($datos['nombre_tienda'] ?? '');
        $direccion = trim($datos['direcc_tienda'] ?? '');
        $ciudad    = trim($datos['ciudad'] ?? '');
        $estado    = trim($datos['estado'] ?? '');
        $pais      = trim($datos['pais'] ?? '');
        $postal    = trim($datos['cod_postal'] ?? '');
        $terminos  = trim($datos['terminos'] ?? '');

        if ($esNuevo) {
            if ($id === '' || !preg_match('/^[A-Za-z0-9]{1,4}$/', $id)) {
                $errores['id_tienda'] = 'El código debe tener de 1 a 4 letras o números.';
            } elseif ($this->exists($id)) {
                $errores['id_tienda'] = 'Ya existe una tienda con ese código.';
            }
        }
        if ($nombre === '') {
            $errores['nombre_tienda'] = 'El nombre de la tienda no puede estar vacío.';
        } elseif (mb_strlen($nombre) > 40) {
            $errores['nombre_tienda'] = 'El nombre admite máximo 40 caracteres.';
        }
        if ($direccion === '') {
            $errores['direcc_tienda'] = 'La dirección es obligatoria.';
        } elseif (mb_strlen($direccion) > 40) {
            $errores['direcc_tienda'] = 'La dirección admite máximo 40 caracteres.';
        }
        if ($ciudad === '') {
            $errores['ciudad'] = 'La ciudad es obligatoria.';
        } elseif (mb_strlen($ciudad) > 15) {
            $errores['ciudad'] = 'La ciudad admite máximo 15 caracteres.';
        }
        if (!preg_match('/^[A-Za-z]{2}$/', $estado)) {
            $errores['estado'] = 'Escribe el estado con 2 letras (ej. FL).';
        }
        if (!preg_match('/^[A-Za-z]{3}$/', $pais)) {
            $errores['pais'] = 'Escribe el país con 3 letras (ej. USA).';
        }
        if (!preg_match('/^[A-Za-z0-9]{3,5}$/', $postal)) {
            $errores['cod_postal'] = 'El código postal debe tener de 3 a 5 caracteres.';
        }
        if (!in_array($terminos, self::TERMINOS, true)) {
            $errores['terminos'] = 'Selecciona un término de pago válido.';
        }
        return $errores;
    }

    // ---------- Operaciones CRUD (todas con sentencias preparadas) ----------

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas ORDER BY nombre_tienda');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    public function exists(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $datos): bool
    {
        $this->cargar($datos);
        $stmt = $this->db->prepare(
            'INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
             VALUES (:id, :nombre, :direccion, :ciudad, :estado, :pais, :postal, :terminos)'
        );
        return $stmt->execute([
            ':id'        => $this->id_tienda,
            ':nombre'    => $this->nombre_tienda,
            ':direccion' => $this->direcc_tienda,
            ':ciudad'    => $this->ciudad,
            ':estado'    => $this->estado,
            ':pais'      => $this->pais,
            ':postal'    => $this->cod_postal,
            ':terminos'  => $this->terminos,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->cargar($datos);
        $stmt = $this->db->prepare(
            'UPDATE tiendas
                SET nombre_tienda = :nombre, direcc_tienda = :direccion, ciudad = :ciudad,
                    estado = :estado, pais = :pais, cod_postal = :postal, terminos = :terminos
              WHERE id_tienda = :id'
        );
        return $stmt->execute([
            ':nombre'    => $this->nombre_tienda,
            ':direccion' => $this->direcc_tienda,
            ':ciudad'    => $this->ciudad,
            ':estado'    => $this->estado,
            ':pais'      => $this->pais,
            ':postal'    => $this->cod_postal,
            ':terminos'  => $this->terminos,
            ':id'        => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        return $stmt->execute([':id' => $id]);
    }

    public function contar(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas');
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
