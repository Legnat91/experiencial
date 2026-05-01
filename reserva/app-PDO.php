<?php
// Configuración de la base de datos
$host = "localhost";
$db   = "restaurante";
$user = "root";
$pass = "";
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    // Crear conexión PDO
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    // Recoger datos del formulario con POST
    $nombre      = $_POST['nombre'] ?? '';
    $email       = $_POST['email'] ?? '';
    $telefono    = $_POST['telefono'] ?? '';
    $fecha       = $_POST['fecha'] ?? '';
    $personas    = $_POST['personas'] ?? 0;
    $turno       = $_POST['turno'] ?? '';
    $zona        = $_POST['zona'] ?? '';
    $menu        = $_POST['menu'] ?? '';
    $ocasion     = $_POST['ocasion'] ?? '';
    $comentarios = $_POST['comentarios'] ?? '';

    // Validar campos obligatorios
    if (
        empty($nombre) ||
        empty($email) ||
        empty($telefono) ||
        empty($fecha) ||
        empty($personas) ||
        empty($turno) ||
        empty($zona) ||
        empty($menu) ||
        empty($ocasion)
    ) {
        die("Error: no puede haber campos obligatorios vacíos");
    }

    // Validar formato del correo electrónico
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: el correo electrónico no tiene un formato válido");
    }

    // Validar teléfono entre 9 y 15 dígitos
    if (!preg_match("/^[0-9]{9,15}$/", $telefono)) {
        die("Error: el teléfono debe tener entre 9 y 15 dígitos");
    }

    // Validar que la fecha no sea anterior a hoy
    if ($fecha < date("Y-m-d")) {
        die("Error: la fecha de la reserva no puede ser anterior a hoy");
    }

    // Validar que el número de personas sea mayor que 0
    if ($personas <= 0) {
        die("Error: el número de personas debe ser mayor que 0");
    }

    // Consulta con placeholders
    $sql = "INSERT INTO reservas
            (nombre, email, telefono, fecha, personas, turno, zona, menu, ocasion, comentarios)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    // Ejecutar con array de valores
    $stmt->execute([
        $nombre,
        $email,
        $telefono,
        $fecha,
        $personas,
        $turno,
        $zona,
        $menu,
        $ocasion,
        $comentarios
    ]);

    echo "Reserva guardada correctamente";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
