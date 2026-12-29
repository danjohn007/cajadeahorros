<?php
/**
 * Controlador de Productos Financieros
 * Gestión de productos, tasas, comisiones y esquemas de amortización
 */

require_once CORE_PATH . '/Controller.php';

class ProductosFinancierosController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireModulo('productos-financieros');
    }

    /**
     * Vista principal de productos financieros
     */
    public function index() {
        $productos = $this->db->fetchAll(
            "SELECT pf.*, e.nombre as empresa_nombre,
                    COUNT(DISTINCT c.id) as total_creditos,
                    COALESCE(SUM(c.monto_autorizado), 0) as monto_total
             FROM productos_financieros pf
             JOIN empresas_grupo e ON pf.empresa_id = e.id
             LEFT JOIN creditos c ON pf.id = c.producto_financiero_id
             GROUP BY pf.id
             ORDER BY pf.activo DESC, pf.nombre ASC"
        );
        
        $this->view('productos_financieros/index', [
            'pageTitle' => 'Productos Financieros',
            'productos' => $productos
        ]);
    }

    /**
     * Configuración de créditos
     */
    public function creditos() {
        $productos = $this->db->fetchAll(
            "SELECT pf.*, e.nombre as empresa_nombre
             FROM productos_financieros pf
             JOIN empresas_grupo e ON pf.empresa_id = e.id
             WHERE pf.tipo = 'credito'
             ORDER BY pf.activo DESC, pf.nombre"
        );
        
        $this->view('productos_financieros/creditos', [
            'pageTitle' => 'Configuración de Créditos',
            'productos' => $productos
        ]);
    }

    /**
     * Alta de producto financiero
     */
    public function nuevo() {
        $this->formulario(null);
    }

    /**
     * Edición de producto financiero
     */
    public function editar($id = null) {
        $producto = $this->db->fetch("SELECT * FROM productos_financieros WHERE id = ?", [$id]);

        if (!$producto) {
            $this->setFlash('error', 'Producto no encontrado');
            $this->redirect('/productos-financieros');
        }

        $this->formulario($producto);
    }

    /**
     * Muestra y procesa el formulario de alta o edición
     */
    private function formulario($producto) {
        $id = $producto['id'] ?? null;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $datos = $this->datosProducto();
            try {
                $this->validarProducto($datos);

                if ($id) {
                    $this->db->update('productos_financieros', $id, $datos);
                } else {
                    $id = $this->db->insert('productos_financieros', $datos);
                }

                $accion = $producto ? 'actualizar_producto' : 'crear_producto';
                $mensaje = $producto ? 'actualizado' : 'creado';
                $this->registrarBitacora(
                    $_SESSION['user_id'],
                    $accion,
                    "Producto financiero $mensaje: {$datos['nombre']}",
                    'productos_financieros',
                    $id
                );

                $this->setFlash('success', "Producto $mensaje correctamente");
                $this->redirect('/productos-financieros');
            } catch (Exception $e) {
                error_log('Productos financieros: ' . $e->getMessage());
                $error = $e instanceof InvalidArgumentException ? $e->getMessage() : 'No se pudo guardar el producto';
                // Conservar lo capturado
                $producto = array_merge($producto ?? [], $datos);
            }
        }

        $empresas = $this->db->fetchAll(
            "SELECT id, nombre FROM empresas_grupo WHERE activo = 1 OR id = ? ORDER BY nombre",
            [$producto['empresa_id'] ?? 0]
        );

        $this->view('productos_financieros/formulario', [
            'pageTitle' => !empty($producto['id']) ? 'Editar Producto' : 'Nuevo Producto',
            'producto' => $producto,
            'empresas' => $empresas,
            'error' => $error
        ]);
    }

    /**
     * Guarda solo los campos indicados desde las pantallas de tasas y plazos
     */
    private function guardarCambios($seccion, $mensaje, $campos) {
        $id = (int)($_POST['producto_id'] ?? 0);
        try {
            $actual = $this->db->fetch("SELECT * FROM productos_financieros WHERE id = ?", [$id]);
            if (!$actual) {
                throw new InvalidArgumentException('Producto no encontrado');
            }
            $datos = array_intersect_key($this->datosProducto(), array_flip($campos));
            $this->validarProducto(array_merge($actual, $datos));
            $this->db->update('productos_financieros', $id, $datos);
            $this->registrarBitacora(
                $_SESSION['user_id'],
                'actualizar_' . $seccion,
                "$mensaje para producto #$id",
                'productos_financieros',
                $id
            );
            $this->setFlash('success', "$mensaje correctamente");
        } catch (Exception $e) {
            error_log('Productos financieros: ' . $e->getMessage());
            $this->setFlash('error', $e instanceof InvalidArgumentException ? $e->getMessage() : 'No se pudieron guardar los cambios');
        }
        $this->redirect("/productos-financieros/$seccion/$id");
    }

    private function datosProducto() {
        $numero = function ($campo) {
            return isset($_POST[$campo]) && $_POST[$campo] !== '' ? (float)$_POST[$campo] : 0;
        };

        return [
            'empresa_id' => (int)($_POST['empresa_id'] ?? 0),
            'nombre' => trim($_POST['nombre'] ?? ''),
            'tipo' => $_POST['tipo'] ?? 'credito',
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            // Se capturan en %, se guardan como fracción (12% = 0.12)
            'tasa_interes_min' => round($numero('tasa_interes_min') / 100, 4),
            'tasa_interes_max' => round($numero('tasa_interes_max') / 100, 4),
            'comision_apertura' => round($numero('comision_apertura') / 100, 4),
            'plazo_min_meses' => (int)$numero('plazo_min_meses'),
            'plazo_max_meses' => (int)$numero('plazo_max_meses'),
            'monto_min' => $numero('monto_min'),
            'monto_max' => $numero('monto_max'),
            'requiere_aval' => isset($_POST['requiere_aval']) ? 1 : 0,
            'monto_requiere_aval' => $numero('monto_requiere_aval'),
            'activo' => isset($_POST['activo']) ? 1 : 0
        ];
    }

    private function validarProducto($datos) {
        if (!$datos['empresa_id'] || $datos['nombre'] === '') {
            throw new InvalidArgumentException('Capture el nombre y la empresa');
        }
        foreach (['tasa_interes' => ['tasa_interes_min', 'tasa_interes_max'],
                  'plazo' => ['plazo_min_meses', 'plazo_max_meses'],
                  'monto' => ['monto_min', 'monto_max']] as $nombre => [$min, $max]) {
            if ($datos[$min] > $datos[$max]) {
                $texto = str_replace('tasa_interes', 'tasa', $nombre);
                throw new InvalidArgumentException("El valor mínimo de $texto no puede ser mayor que el máximo");
            }
        }
    }

    /**
     * Gestión de tasas de interés y comisiones
     */
    public function tasas($id = null) {
        $producto = null;
        if ($id) {
            $producto = $this->db->fetch(
                "SELECT pf.*, e.nombre as empresa_nombre
                 FROM productos_financieros pf
                 JOIN empresas_grupo e ON pf.empresa_id = e.id
                 WHERE pf.id = ?",
                [$id]
            );
            
            if (!$producto) {
                $this->redirect('/productos-financieros');
                return;
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $this->guardarCambios('tasas', 'Tasas actualizadas', [
                'tasa_interes_min', 'tasa_interes_max', 'comision_apertura'
            ]);
        }
        
        $productos = $this->db->fetchAll(
            "SELECT pf.id, pf.nombre, pf.tasa_interes_min, pf.tasa_interes_max, pf.comision_apertura,
                    e.nombre as empresa_nombre
             FROM productos_financieros pf
             JOIN empresas_grupo e ON pf.empresa_id = e.id
             WHERE pf.activo = 1
             ORDER BY e.nombre, pf.nombre"
        );
        
        $this->view('productos_financieros/tasas', [
            'pageTitle' => 'Tasas de Interés y Comisiones',
            'producto' => $producto,
            'productos' => $productos
        ]);
    }

    /**
     * Configuración de plazos y condiciones
     */
    public function plazos($id = null) {
        $producto = null;
        if ($id) {
            $producto = $this->db->fetch(
                "SELECT * FROM productos_financieros WHERE id = ?",
                [$id]
            );
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $this->guardarCambios('plazos', 'Plazos actualizados', [
                'plazo_min_meses', 'plazo_max_meses', 'monto_min', 'monto_max',
                'requiere_aval', 'monto_requiere_aval'
            ]);
        }
        
        $productos = $this->db->fetchAll(
            "SELECT id, nombre, plazo_min_meses, plazo_max_meses, monto_min, monto_max
             FROM productos_financieros WHERE activo = 1 ORDER BY nombre"
        );
        
        $this->view('productos_financieros/plazos', [
            'pageTitle' => 'Plazos y Condiciones',
            'producto' => $producto,
            'productos' => $productos
        ]);
    }

    /**
     * Diseño de esquemas de amortización
     */
    public function amortizacion() {
        $this->view('productos_financieros/amortizacion', [
            'pageTitle' => 'Esquemas de Amortización'
        ]);
    }

    /**
     * Administración de beneficios y promociones
     */
    public function beneficios() {
        // Se guardan como lista JSON en la tabla de configuraciones
        $clave = 'beneficios_promociones';
        $fila = $this->db->fetch("SELECT id, valor FROM configuraciones WHERE clave = ?", [$clave]);
        $beneficios = json_decode($fila['valor'] ?? '[]', true) ?: [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            if (isset($_POST['eliminar'])) {
                $beneficios = array_values(array_filter($beneficios, function ($b) {
                    return $b['id'] !== $_POST['eliminar'];
                }));
                $mensaje = 'Promoción eliminada';
            } else {
                $nombre = trim($_POST['nombre'] ?? '');
                $descripcion = trim($_POST['descripcion'] ?? '');
                if ($nombre === '' || $descripcion === '') {
                    $this->setFlash('error', 'Capture el nombre y la descripción');
                    $this->redirect('productos-financieros/beneficios');
                }
                $beneficios[] = [
                    'id' => uniqid(), 'nombre' => $nombre, 'descripcion' => $descripcion,
                    'vigencia' => $_POST['vigencia'] ?? ''
                ];
                $mensaje = 'Promoción agregada';
            }

            $valor = json_encode($beneficios, JSON_UNESCAPED_UNICODE);
            if (strlen($valor) > 65000) {
                $this->setFlash('error', 'No hay espacio para más promociones; elimine alguna');
            } else {
                if ($fila) {
                    $this->db->update('configuraciones', $fila['id'], ['valor' => $valor]);
                } else {
                    $this->db->insert('configuraciones', ['clave' => $clave, 'valor' => $valor]);
                }
                $this->registrarBitacora($_SESSION['user_id'], 'beneficios', $mensaje, 'configuraciones', $fila['id'] ?? null);
                $this->setFlash('success', $mensaje);
            }
            $this->redirect('productos-financieros/beneficios');
        }

        $this->view('productos_financieros/beneficios', [
            'pageTitle' => 'Beneficios y Promociones',
            'beneficios' => $beneficios
        ]);
    }
}
