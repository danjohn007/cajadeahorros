<?php
/**
 * Controlador de Entidades (Empresas del Grupo)
 * Gestión de estructura organizacional multiempresa
 */

require_once CORE_PATH . '/Controller.php';

class EntidadesController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireModulo('entidades');
    }

    /**
     * Vista principal de entidades
     */
    public function index() {
        $empresas = $this->db->fetchAll(
            "SELECT e.*, 
                    COUNT(DISTINCT un.id) as total_unidades,
                    COUNT(DISTINCT c.id) as total_creditos
             FROM empresas_grupo e
             LEFT JOIN unidades_negocio un ON e.id = un.empresa_id
             LEFT JOIN creditos c ON e.id = c.empresa_id
             GROUP BY e.id
             ORDER BY e.activo DESC, e.nombre ASC"
        );
        
        $this->view('entidades/index', [
            'pageTitle' => 'Empresas del Grupo',
            'empresas' => $empresas
        ]);
    }

    /**
     * Administración de empresas del grupo
     */
    public function empresas() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            try {
                $nombre = $_POST['nombre'] ?? '';
                $nombre_corto = $_POST['nombre_corto'] ?? '';
                $rfc = $_POST['rfc'] ?? '';
                $razon_social = $_POST['razon_social'] ?? '';
                $direccion = $_POST['direccion'] ?? '';
                $telefono = $_POST['telefono'] ?? '';
                $email = $_POST['email'] ?? '';
                $sitio_web = $_POST['sitio_web'] ?? '';
                
                if (!$nombre) {
                    throw new Exception('El nombre de la empresa es requerido');
                }
                
                $id = $this->db->insert('empresas_grupo', [
                    'nombre' => $nombre,
                    'nombre_corto' => $nombre_corto,
                    'rfc' => $rfc,
                    'razon_social' => $razon_social,
                    'direccion' => $direccion,
                    'telefono' => $telefono,
                    'email' => $email,
                    'sitio_web' => $sitio_web,
                    'activo' => 1
                ]);
                
                $this->registrarBitacora(
                    $_SESSION['user_id'],
                    'crear_empresa',
                    "Empresa creada: $nombre",
                    'empresas_grupo',
                    $id
                );
                
                $this->setFlash('success', 'Empresa creada correctamente');
                $this->redirect('/entidades/empresas');
            } catch (Exception $e) {
                $this->setFlash('error', 'Error al crear empresa: ' . $e->getMessage());
            }
        }
        
        $empresas = $this->db->fetchAll(
            "SELECT * FROM empresas_grupo ORDER BY activo DESC, nombre ASC"
        );
        
        $this->view('entidades/empresas', [
            'pageTitle' => 'Administración de Empresas',
            'empresas' => $empresas
        ]);
    }

    /**
     * Gestión de unidades de negocio
     */
    public function unidades() {
        $empresa_id = $_GET['empresa_id'] ?? null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            try {
                $empresa_id = $_POST['empresa_id'] ?? null;
                $nombre = $_POST['nombre'] ?? '';
                $clave = $_POST['clave'] ?? '';
                $tipo = $_POST['tipo'] ?? '';
                $direccion = $_POST['direccion'] ?? '';
                $telefono = $_POST['telefono'] ?? '';
                $responsable = $_POST['responsable'] ?? '';
                
                if (!$empresa_id || !$nombre) {
                    throw new Exception('Datos incompletos');
                }
                
                $id = $this->db->insert('unidades_negocio', [
                    'empresa_id' => $empresa_id,
                    'nombre' => $nombre,
                    'clave' => $clave,
                    'tipo' => $tipo,
                    'direccion' => $direccion,
                    'telefono' => $telefono,
                    'responsable' => $responsable,
                    'activo' => 1
                ]);
                
                $this->registrarBitacora(
                    $_SESSION['user_id'],
                    'crear_unidad_negocio',
                    "Unidad de negocio creada: $nombre",
                    'unidades_negocio',
                    $id
                );
                
                $this->setFlash('success', 'Unidad de negocio creada correctamente');
                $this->redirect('/entidades/unidades');
            } catch (Exception $e) {
                $this->setFlash('error', 'Error al crear unidad de negocio');
            }
        }
        
        $sql = "SELECT un.*, e.nombre as empresa_nombre
                FROM unidades_negocio un
                JOIN empresas_grupo e ON un.empresa_id = e.id";
        
        $params = [];
        if ($empresa_id) {
            $sql .= " WHERE un.empresa_id = ?";
            $params[] = $empresa_id;
        }
        
        $sql .= " ORDER BY un.activo DESC, un.nombre ASC";
        
        $unidades = $this->db->fetchAll($sql, $params);
        
        $empresas = $this->db->fetchAll(
            "SELECT id, nombre FROM empresas_grupo WHERE activo = 1 ORDER BY nombre"
        );
        
        $this->view('entidades/unidades', [
            'pageTitle' => 'Unidades de Negocio',
            'unidades' => $unidades,
            'empresas' => $empresas
        ]);
    }

    /**
     * Configuración de catálogos corporativos
     */
    public function catalogos() {
        // Obtener productos financieros por empresa
        $productos = $this->db->fetchAll(
            "SELECT pf.*, e.nombre as empresa_nombre
             FROM productos_financieros pf
             JOIN empresas_grupo e ON pf.empresa_id = e.id
             ORDER BY e.nombre, pf.nombre"
        );
        
        // Obtener políticas de crédito
        $politicas = $this->db->fetchAll(
            "SELECT pc.*, pf.nombre as producto_nombre
             FROM politicas_credito pc
             LEFT JOIN productos_financieros pf ON pc.producto_id = pf.id
             ORDER BY pc.activo DESC, pc.nombre"
        );
        
        $this->view('entidades/catalogos', [
            'pageTitle' => 'Catálogos Corporativos',
            'productos' => $productos,
            'politicas' => $politicas
        ]);
    }

    /**
     * Gestión de políticas institucionales
     */
    public function politicas() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            try {
                $producto_id = $_POST['producto_id'] ?? null;
                $nombre = $_POST['nombre'] ?? '';
                $descripcion = $_POST['descripcion'] ?? '';
                $tipo = $_POST['tipo'] ?? '';
                $valor_min = $_POST['valor_min'] ?? null;
                $valor_max = $_POST['valor_max'] ?? null;
                
                if (!$nombre || !$tipo) {
                    throw new Exception('Datos incompletos');
                }
                
                $id = $this->db->insert('politicas_credito', [
                    'producto_id' => $producto_id,
                    'nombre' => $nombre,
                    'descripcion' => $descripcion,
                    'tipo' => $tipo,
                    'valor_min' => $valor_min,
                    'valor_max' => $valor_max,
                    'activo' => 1
                ]);
                
                $this->registrarBitacora(
                    $_SESSION['user_id'],
                    'crear_politica',
                    "Política creada: $nombre",
                    'politicas_credito',
                    $id
                );
                
                $this->setFlash('success', 'Política creada correctamente');
                $this->redirect('/entidades/politicas');
            } catch (Exception $e) {
                $this->setFlash('error', 'Error al crear política');
            }
        }
        
        $politicas = $this->db->fetchAll(
            "SELECT pc.*, pf.nombre as producto_nombre
             FROM politicas_credito pc
             LEFT JOIN productos_financieros pf ON pc.producto_id = pf.id
             ORDER BY pc.activo DESC, pc.nombre"
        );
        
        $productos = $this->db->fetchAll(
            "SELECT id, nombre FROM productos_financieros WHERE activo = 1"
        );
        
        $this->view('entidades/politicas', [
            'pageTitle' => 'Políticas Institucionales',
            'politicas' => $politicas,
            'productos' => $productos
        ]);
    }

    /**
     * Reportes de estructura organizacional
     */
    public function reportes() {
        // Resumen por empresa
        $resumenEmpresas = $this->db->fetchAll(
            "SELECT e.nombre,
                    COUNT(DISTINCT un.id) as unidades_negocio,
                    COUNT(DISTINCT pf.id) as productos_financieros,
                    COUNT(DISTINCT c.id) as total_creditos,
                    COALESCE(SUM(c.monto_autorizado), 0) as monto_total_creditos,
                    COALESCE(SUM(c.saldo_actual), 0) as saldo_actual_total
             FROM empresas_grupo e
             LEFT JOIN unidades_negocio un ON e.id = un.empresa_id
             LEFT JOIN productos_financieros pf ON e.id = pf.empresa_id
             LEFT JOIN creditos c ON e.id = c.empresa_id AND c.estatus IN ('activo', 'formalizado')
             WHERE e.activo = 1
             GROUP BY e.id, e.nombre"
        );
        
        // Resumen por unidad de negocio
        $resumenUnidades = $this->db->fetchAll(
            "SELECT e.nombre as empresa_nombre, un.nombre as unidad_nombre,
                    COUNT(fv.id) as total_promotores,
                    COUNT(DISTINCT c.id) as total_creditos
             FROM empresas_grupo e
             JOIN unidades_negocio un ON e.id = un.empresa_id
             LEFT JOIN fuerza_ventas fv ON un.id = fv.unidad_negocio_id
             LEFT JOIN creditos c ON fv.id = c.promotor_id
             WHERE un.activo = 1
             GROUP BY e.id, e.nombre, un.id, un.nombre"
        );
        
        $this->view('entidades/reportes', [
            'pageTitle' => 'Reportes de Estructura Organizacional',
            'resumenEmpresas' => $resumenEmpresas,
            'resumenUnidades' => $resumenUnidades
        ]);
    }

    public function editarEmpresa($id = null) {
        $this->editarRegistro('empresas_grupo', $id, 'Editar Empresa', 'editar-empresa', 'entidades/empresas', $this->camposEmpresa());
    }

    public function crearEmpresa() {
        $this->editarRegistro('empresas_grupo', null, 'Nueva Empresa', 'crear-empresa', 'entidades/empresas', $this->camposEmpresa());
    }

    public function editarUnidad($id = null) {
        $this->editarRegistro('unidades_negocio', $id, 'Editar Unidad de Negocio', 'editar-unidad', 'entidades/unidades', $this->camposUnidad());
    }

    public function crearUnidad() {
        $this->editarRegistro('unidades_negocio', null, 'Nueva Unidad de Negocio', 'crear-unidad', 'entidades/unidades', $this->camposUnidad());
    }

    private function camposEmpresa() {
        return [
            'nombre' => ['Nombre', 'text', true], 'nombre_corto' => ['Nombre corto', 'text'],
            'rfc' => ['RFC', 'text'], 'razon_social' => ['Razón social', 'text'],
            'direccion' => ['Dirección', 'textarea'], 'telefono' => ['Teléfono', 'text'],
            'email' => ['Correo', 'email'], 'sitio_web' => ['Sitio web', 'text'],
            'activo' => ['Activa', 'checkbox']
        ];
    }

    private function camposUnidad() {
        $empresas = $this->db->fetchAll("SELECT id, nombre FROM empresas_grupo ORDER BY nombre");
        return [
            'empresa_id' => ['Empresa', 'select', true, array_column($empresas, 'nombre', 'id')],
            'nombre' => ['Nombre', 'text', true], 'clave' => ['Clave', 'text'], 'tipo' => ['Tipo', 'text'],
            'direccion' => ['Dirección', 'textarea'], 'telefono' => ['Teléfono', 'text'],
            'responsable' => ['Responsable', 'text'], 'activo' => ['Activa', 'checkbox']
        ];
    }

    public function editarPolitica($id = null) {
        $this->editarRegistro('politicas_credito', $id, 'Editar Política', 'editar-politica', 'entidades/politicas', $this->camposPolitica());
    }

    public function verPolitica($id = null) {
        $this->editarRegistro('politicas_credito', $id, 'Detalle de Política', 'ver-politica', 'entidades/politicas', $this->camposPolitica(), true);
    }

    public function crearPolitica() {
        $this->editarRegistro('politicas_credito', null, 'Nueva Política', 'crear-politica', 'entidades/politicas', $this->camposPolitica());
    }

    private function camposPolitica() {
        return [
            'nombre' => ['Nombre', 'text', true],
            'tipo' => ['Tipo (edad, monto, garantia, documentacion)', 'text', true],
            'descripcion' => ['Descripción', 'textarea'],
            'valor_min' => ['Valor mínimo', 'number'], 'valor_max' => ['Valor máximo', 'number'],
            'activo' => ['Activa', 'checkbox']
        ];
    }

    /**
     * Formulario genérico de alta, edición o consulta de un registro
     */
    private function editarRegistro($tabla, $id, $titulo, $accion, $volver, $campos, $soloLectura = false) {
        $alta = strpos($accion, 'crear-') === 0;
        if (!$alta) {
            $registro = $this->db->fetch("SELECT * FROM {$tabla} WHERE id = ?", [$id]);
        } else {
            $registro = ['activo' => 1];
            if ($accion === 'crear-politica') {
                $registro['producto_id'] = (int)($_GET['producto_id'] ?? $_POST['producto_id'] ?? 0);
            } elseif ($accion === 'crear-unidad') {
                $registro['empresa_id'] = (int)($_GET['empresa_id'] ?? 0);
            }
        }

        if (!$registro) {
            $this->setFlash('error', 'Registro no encontrado');
            $this->redirect($volver);
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$soloLectura) {
            $this->validateCsrf();
            $datos = [];
            foreach ($campos as $campo => $def) {
                $valor = trim($_POST[$campo] ?? '');
                if ($def[1] === 'checkbox') {
                    $datos[$campo] = isset($_POST[$campo]) ? 1 : 0;
                } else {
                    // Los campos vacíos se guardan como NULL (RFC único, valores opcionales)
                    $datos[$campo] = $valor === '' ? null : $valor;
                }
            }
            try {
                foreach ($campos as $campo => $def) {
                    if (!empty($def[2]) && $datos[$campo] === null) {
                        throw new InvalidArgumentException('Capture el campo ' . $def[0]);
                    }
                    if ($def[1] === 'select' && $datos[$campo] !== null && !isset($def[3][$datos[$campo]])) {
                        throw new InvalidArgumentException('Elija una opción válida en ' . $def[0]);
                    }
                }
                if ($alta) {
                    if ($accion === 'crear-politica') {
                        $datos['producto_id'] = $registro['producto_id'] ?: null;
                    }
                    $id = $this->db->insert($tabla, $datos);
                } else {
                    $this->db->update($tabla, $id, $datos);
                }
                $this->registrarBitacora($_SESSION['user_id'], $alta ? 'crear_registro' : 'actualizar_registro', "$titulo #$id", $tabla, $id);
                $this->setFlash('success', 'Cambios guardados correctamente');
                $this->redirect($volver);
            } catch (Exception $ex) {
                error_log('Entidades: ' . $ex->getMessage());
                $error = $ex instanceof InvalidArgumentException ? $ex->getMessage() : 'No se pudieron guardar los cambios';
                $registro = array_merge($registro, $datos);
            }
        }

        $this->view('entidades/formulario', [
            'pageTitle' => $titulo,
            'registro' => $registro,
            'campos' => $campos,
            'accion' => $accion . ($id ? '/' . (int)$id : ''),
            'volver' => $volver,
            'soloLectura' => $soloLectura,
            'error' => $error
        ]);
    }
}
