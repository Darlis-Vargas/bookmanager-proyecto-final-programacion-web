<?php
/**
 * Modelo Titulo: operaciones CRUD y validaciones sobre la tabla titulos.
 */

class Titulo
{
    private PDO $db;

    // Columnas de la tabla que se reciben desde el formulario
    private const CAMPOS = [
        'id_titulo', 'titulo', 'tipo', 'id_pub', 'precio',
        'avance', 'total_ventas', 'notas', 'fecha_pub', 'contrato',
    ];

    // Campos de texto obligatorios con su etiqueta y longitud máxima
    private const CAMPOS_TEXTO = [
        'titulo' => ['etiqueta' => 'Título', 'max' => 60],
        'tipo'   => ['etiqueta' => 'Tipo',   'max' => 15],
    ];

    // Campos numéricos opcionales con su etiqueta
    private const CAMPOS_NUMERICOS = [
        'precio'       => 'Precio',
        'avance'       => 'Avance',
        'total_ventas' => 'Total de ventas',
    ];

    // Tablas que hacen referencia a un título
    private const TABLAS_RELACIONADAS = ['detalle_venta', 'titulo_autor', 'derechos'];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    
     // Devuelve los títulos con su publicador, filtrados opcionalmente por un texto
    public function getAll(string $busqueda = ''): array
    {
        $sql = 'SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub';
        $parametros = [];

        if ($busqueda !== '') {
            $texto      = "%{$busqueda}%";
            $sql       .= ' WHERE t.id_titulo LIKE :b1 OR t.titulo LIKE :b2
                            OR t.tipo LIKE :b3 OR p.nombre_pub LIKE :b4';
            $parametros = [':b1' => $texto, ':b2' => $texto, ':b3' => $texto, ':b4' => $texto];
        }

        $sql .= ' ORDER BY t.titulo';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    }


    // Devuelve un título por su código o null si no existe
    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);
        $titulo = $stmt->fetch();
        return $titulo ?: null;
    }

    // Devuelve la cantidad total de títulos
    public function contar(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    // Devuelve los publicadores para la lista desplegable
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Indica si existe un publicador con el código indicado
    public function existePublicador(string $idPub): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $idPub]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // Inserta un nuevo título
    public function create(array $datos): bool
    {
        $sql = 'INSERT INTO titulos
                    (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES
                    (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros($datos, $datos['id_titulo']));
    }

    // Actualiza los datos de un título existente
    public function update(string $id, array $datos): bool
    {
        $sql = 'UPDATE titulos SET
                    titulo       = :titulo,
                    tipo         = :tipo,
                    id_pub       = :id_pub,
                    precio       = :precio,
                    avance       = :avance,
                    total_ventas = :total_ventas,
                    notas        = :notas,
                    fecha_pub    = :fecha_pub,
                    contrato     = :contrato
                WHERE id_titulo = :id_titulo';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros($datos, $id));
    }

    // Elimina un título por su código
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        return $stmt->execute([':id' => $id]);
    }

    // Devuelve las tablas donde se usa el título; vacío si no tiene referencias
    public function getReferencias(string $id): array
    {
        $referencias = [];

        foreach (self::TABLAS_RELACIONADAS as $tabla) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$tabla} WHERE id_titulo = :id");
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
        $datos = [];

        foreach (self::CAMPOS as $campo) {
            $datos[$campo] = trim($entrada[$campo] ?? '');
        }

        return $datos;
    }

    // Valida los datos y devuelve la lista de errores encontrados
    public function validar(array $datos, bool $esNuevo = true): array
    {
        $errores = [];

        if ($esNuevo) {
            $id = $datos['id_titulo'];

            if ($id === '') {
                $errores[] = 'El código del título es obligatorio.';
            } elseif (mb_strlen($id) > 6) {
                $errores[] = 'El código no puede superar 6 caracteres.';
            } elseif ($this->getById($id) !== null) {
                $errores[] = "Ya existe un título con el código {$id}.";
            }
        }

        foreach (self::CAMPOS_TEXTO as $campo => $regla) {
            $valor = $datos[$campo];

            if ($valor === '') {
                $errores[] = "El campo {$regla['etiqueta']} es obligatorio.";
            } elseif (mb_strlen($valor) > $regla['max']) {
                $errores[] = "El campo {$regla['etiqueta']} no puede superar {$regla['max']} caracteres.";
            }
        }

        if ($datos['id_pub'] === '') {
            $errores[] = 'Debe seleccionar un publicador.';
        } elseif (!$this->existePublicador($datos['id_pub'])) {
            $errores[] = 'El publicador seleccionado no es válido.';
        }

        foreach (self::CAMPOS_NUMERICOS as $campo => $etiqueta) {
            $valor = $datos[$campo];

            if ($valor === '') {
                continue;
            }

            if (!is_numeric($valor)) {
                $errores[] = "El campo {$etiqueta} debe ser un número.";
            } elseif ((float) $valor < 0) {
                $errores[] = "El campo {$etiqueta} no puede ser negativo.";
            } elseif ($campo === 'total_ventas' && filter_var($valor, FILTER_VALIDATE_INT) === false) {
                $errores[] = 'El campo Total de ventas debe ser un número entero.';
            }
        }

        if (mb_strlen($datos['notas']) > 255) {
            $errores[] = 'Las notas no pueden superar 255 caracteres.';
        }

        if ($datos['fecha_pub'] === '') {
            $errores[] = 'La fecha de publicación es obligatoria.';
        } elseif (!$this->fechaValida($datos['fecha_pub'])) {
            $errores[] = 'La fecha de publicación no es válida.';
        }

        if (!in_array($datos['contrato'], ['0', '1'], true)) {
            $errores[] = 'Debe indicar si el título tiene contrato.';
        }

        return $errores;
    }

    // Comprueba que la fecha tenga el formato AAAA-MM-DD y exista en el calendario
    private function fechaValida(string $fecha): bool
    {
        $objeto = DateTime::createFromFormat('Y-m-d', $fecha);
        return $objeto !== false && $objeto->format('Y-m-d') === $fecha;
    }

    // Convierte un valor vacío en null y un valor numérico en decimal
    private function numeroONulo(string $valor): ?float
    {
        return $valor === '' ? null : (float) $valor;
    }

    // Arma los parámetros de la consulta a partir de los datos
    private function parametros(array $datos, string $id): array
    {
        return [
            ':id_titulo'    => $id,
            ':titulo'       => $datos['titulo'],
            ':tipo'         => $datos['tipo'],
            ':id_pub'       => $datos['id_pub'],
            ':precio'       => $this->numeroONulo($datos['precio']),
            ':avance'       => $this->numeroONulo($datos['avance']),
            ':total_ventas' => $datos['total_ventas'] === '' ? null : (int) $datos['total_ventas'],
            ':notas'        => $datos['notas'],
            ':fecha_pub'    => $datos['fecha_pub'],
            ':contrato'     => $datos['contrato'],
        ];
    }
}