
<?php
require_once __DIR__ . "/auth.php";
obtenerUsuarioAutenticado();

header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido"], JSON_UNESCAPED_UNICODE);
    exit;
}

$datos = json_decode(file_get_contents("php://input"), true);

if (!is_array($datos)) {
    http_response_code(400);
    echo json_encode(["error" => "El formato de los datos no es válido"], JSON_UNESCAPED_UNICODE);
    exit;
}

$firebaseUid = trim((string)($datos["firebase_uid"] ?? ""));

if ($firebaseUid === "" || strlen($firebaseUid) > 128) {
    http_response_code(400);
    echo json_encode(["error" => "Identificador de Firebase inválido"], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . "/conexion.php";

$stmt = $conexion->prepare(
    "SELECT id, nombre, apellido, email, telefono
     FROM usuario
     WHERE firebase_uid = ?"
);

$stmt->execute([$firebaseUid]);
$usuario = $stmt->fetch();

if (!$usuario) {
    http_response_code(401);
    echo json_encode(["error" => "No existe un usuario asociado a esta cuenta"], JSON_UNESCAPED_UNICODE);
    exit;
}

session_regenerate_id(true);
$_SESSION["usuario_id"] = (int)$usuario["id"];

http_response_code(200);

echo json_encode([
    "id" => (int)$usuario["id"],
    "nombre" => $usuario["nombre"],
    "apellido" => $usuario["apellido"],
    "email" => $usuario["email"],
    "telefono" => $usuario["telefono"]
], JSON_UNESCAPED_UNICODE);
