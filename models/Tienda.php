<?php
/**
 * Modelo Tienda: operaciones CRUD y validaciones sobre la tabla tiendas.
 */

class Tienda
{
    private PDO $db;

    // Campos del formulario con su etiqueta y longitud máxima según la tabla
    private const CAMPOS = [
        'nombre_tienda' => ['etiqueta' => 'Nombre',        'max' => 40],
        'direcc_tienda' => ['etiqueta' => 'Dirección',     'max' => 40],
        'ciudad'        => ['etiqueta' => 'Ciudad',        'max' => 15],
        'estado'        => ['etiqueta' => 'Estado',        'max' => 2],
        'pais'          => ['etiqueta' => 'País',          'max' => 3],
        'cod_postal'    => ['etiqueta' => 'Código postal', 'max' => 5],
        'terminos'      => ['etiqueta' => 'Términos',      'max' => 6],
    ];

    // Tablas que hacen referencia a una tienda
    private const TABLAS_RELACIONADAS = ['ventas', 'detalle_venta', 'descuento'];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

       // Devuelve las tiendas ordenadas por nombre, filtradas opcionalmente por un texto
    public function getAll(string $busqueda = ''): array
    {
        $sql        = 'SELECT * FROM tiendas';
        $parametros = [];

        if ($busqueda !== '') {
            $texto      = "%{$busqueda}%";
            $sql       .= ' WHERE id_tienda LIKE :b1 OR nombre_tienda LIKE :b2 OR ciudad LIKE :b3';
            $parametros = [':b1' => $texto, ':b2' => $texto, ':b3' => $texto];
        }

        $sql .= ' ORDER BY nombre_tienda';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    }



    // Devuelve una tienda por su código o null si no existe
    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        $tienda = $stmt->fetch();
        return $tienda ?: null;
    }

    // Devuelve la cantidad total de tiendas
    public function contar(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    // Inserta una nueva tienda
    public function create(array $datos): bool
    {
        $sql = 'INSERT INTO tiendas
                    (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                    (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros($datos, $datos['id_tienda']));
    }

    // Actualiza los datos de una tienda existente
    public function update(string $id, array $datos): bool
    {
        $sql = 'UPDATE tiendas SET
                    nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad        = :ciudad,
                    estado        = :estado,
                    pais          = :pais,
                    cod_postal    = :cod_postal,
                    terminos      = :terminos
                WHERE id_tienda = :id_tienda';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros($datos, $id));
    }

    // Elimina una tienda por su código
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        return $stmt->execute([':id' => $id]);
    }

    // Devuelve las tablas donde se usa la tienda; vacío si no tiene referencias
    public function getReferencias(string $id): array
    {
        $referencias = [];

        foreach (self::TABLAS_RELACIONADAS as $tabla) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$tabla} WHERE id_tienda = :id");
            $stmt->execute([':id' => $id]);

            if ((int) $stmt->fetchColumn() > 0) {
                $referencias[] = $tabla;
            }
        }

        return $referencias;
    }

    // Obtiene los datos del formulario sin espacios sobrantes
    public function limpiarDatos(array $entrada): array
    {
        $datos = ['id_tienda' => trim($entrada['id_tienda'] ?? '')];

        foreach (array_keys(self::CAMPOS) as $campo) {
            $datos[$campo] = trim($entrada[$campo] ?? '');
        }

        return $datos;
    }

    // Valida los datos y devuelve la lista de errores encontrados
    public function validar(array $datos, bool $esNueva = true): array
    {
        $errores = [];

        if ($esNueva) {
            $id = $datos['id_tienda'];

            if ($id === '') {
                $errores[] = 'El código de la tienda es obligatorio.';
            } elseif (mb_strlen($id) > 4) {
                $errores[] = 'El código no puede superar 4 caracteres.';
            } elseif ($this->getById($id) !== null) {
                $errores[] = "Ya existe una tienda con el código {$id}.";
            }
        }

        foreach (self::CAMPOS as $campo => $regla) {
            $valor = $datos[$campo];

            if ($valor === '') {
                $errores[] = "El campo {$regla['etiqueta']} es obligatorio.";
            } elseif (mb_strlen($valor) > $regla['max']) {
                $errores[] = "El campo {$regla['etiqueta']} no puede superar {$regla['max']} caracteres.";
            }
        }

        return $errores;
    }

    // Arma los parámetros de la consulta a partir de los datos
    private function parametros(array $datos, string $id): array
    {
        $parametros = [':id_tienda' => $id];

        foreach (array_keys(self::CAMPOS) as $campo) {
            $parametros[":{$campo}"] = $datos[$campo];
        }

        return $parametros;
    }
}