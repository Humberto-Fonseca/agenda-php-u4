<?php
/**
 * Funciones comunes: sanitización, validación, CSRF, mensajes y utilidades.
 */

session_start();

// Errores no controlados: se registran en el log y se muestra un mensaje genérico,
// nunca el error SQL ni la ruta de los archivos.
ini_set('display_errors', '0');
set_exception_handler(function (Throwable $e) {
    error_log($e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    echo '<p style="font-family:sans-serif;padding:2rem">Ocurrió un error inesperado. Intente de nuevo más tarde.</p>';
});

/**
 * Salida segura: convierte <, >, &, " y ' en entidades HTML para evitar XSS.
 */
function e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirige a otra página y termina la ejecución.
 */
function redirigir(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Mensajes de una sola vez (se muestran en la siguiente página).
 */
function flash(string $mensaje, string $tipo = 'success'): void
{
    $_SESSION['flash'] = ['mensaje' => $mensaje, 'tipo' => $tipo];
}

function mostrarFlash(): void
{
    if (empty($_SESSION['flash'])) {
        return;
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $icono = $f['tipo'] === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle';
    echo '<div class="alert alert-' . e($f['tipo']) . ' alert-dismissible fade show" role="alert">'
        . '<i class="bi ' . $icono . ' me-1"></i>' . e($f['mensaje'])
        . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>';
}

/**
 * Token CSRF: se genera una vez por sesión y se envía oculto en cada formulario POST.
 */
function tokenCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(tokenCsrf()) . '">';
}

/**
 * Las páginas que modifican datos solo aceptan POST con un token CSRF válido.
 */
function exigirPostConCsrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        flash('Acción no permitida.', 'danger');
        redirigir('index.php');
    }
    if (!hash_equals(tokenCsrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        flash('La solicitud no es válida o expiró. Intente de nuevo.', 'danger');
        redirigir('index.php');
    }
}

/**
 * Valida en el servidor los datos del formulario de contacto.
 * Devuelve [datos limpios, errores por campo].
 */
function validarContacto(array $entrada): array
{
    $d = [];
    foreach (['nombre', 'apellido', 'telefono', 'email', 'direccion', 'notas'] as $campo) {
        $d[$campo] = trim((string) ($entrada[$campo] ?? ''));
    }

    $errores = [];
    if ($d['nombre'] === '') {
        $errores['nombre'] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($d['nombre']) > 100) {
        $errores['nombre'] = 'El nombre no debe superar 100 caracteres.';
    }
    if ($d['apellido'] === '') {
        $errores['apellido'] = 'El apellido es obligatorio.';
    } elseif (mb_strlen($d['apellido']) > 100) {
        $errores['apellido'] = 'El apellido no debe superar 100 caracteres.';
    }
    if ($d['telefono'] === '') {
        $errores['telefono'] = 'El teléfono es obligatorio.';
    } elseif (!preg_match('/^\+?[0-9\s()-]{7,20}$/', $d['telefono'])) {
        $errores['telefono'] = 'Teléfono inválido: use de 7 a 20 dígitos (puede incluir +, espacios, guiones o paréntesis).';
    }
    if ($d['email'] !== '' && (mb_strlen($d['email']) > 120 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL))) {
        $errores['email'] = 'El correo electrónico no tiene un formato válido.';
    }
    if (mb_strlen($d['direccion']) > 255) {
        $errores['direccion'] = 'La dirección no debe superar 255 caracteres.';
    }
    if (mb_strlen($d['notas']) > 2000) {
        $errores['notas'] = 'Las notas no deben superar 2000 caracteres.';
    }

    // Los campos opcionales vacíos se guardan como NULL.
    foreach (['email', 'direccion', 'notas'] as $opcional) {
        if ($d[$opcional] === '') {
            $d[$opcional] = null;
        }
    }
    return [$d, $errores];
}

/**
 * Conserva los datos y errores del formulario para mostrarlos al regresar (patrón PRG).
 */
function guardarFormulario(array $datos, array $errores): void
{
    $_SESSION['formulario'] = ['datos' => $datos, 'errores' => $errores];
}

function recuperarFormulario(): array
{
    $f = $_SESSION['formulario'] ?? ['datos' => [], 'errores' => []];
    unset($_SESSION['formulario']);
    return [$f['datos'], $f['errores']];
}

/**
 * Obtiene un id entero positivo o null.
 */
function obtenerId($valor): ?int
{
    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

/**
 * Busca un contacto por id con una sentencia preparada; si no existe muestra 404.
 */
function buscarContactoOFallar(PDO $pdo, $idCrudo): array
{
    $id = obtenerId($idCrudo);
    $contacto = null;
    if ($id !== null) {
        $stmt = $pdo->prepare('SELECT * FROM contactos WHERE id = ?');
        $stmt->execute([$id]);
        $contacto = $stmt->fetch();
    }
    if (!$contacto) {
        http_response_code(404);
        $titulo = 'Contacto no encontrado';
        require __DIR__ . '/header.php';
        echo '<div class="text-center py-5"><i class="bi bi-person-x display-4 text-secondary"></i>'
            . '<h1 class="h4 mt-3">Contacto no encontrado</h1>'
            . '<p class="text-secondary">El contacto que busca no existe o fue eliminado.</p>'
            . '<a class="btn btn-primary" href="index.php">Volver a la agenda</a></div>';
        require __DIR__ . '/footer.php';
        exit;
    }
    return $contacto;
}
