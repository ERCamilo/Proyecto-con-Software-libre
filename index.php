<?php
// 1. CONFIGURACIÓN DE CONEXIÓN
$host = 'localhost'; // La BD está en el mismo servidor
$db   = 'proyecto_isw304';
$user = 'app_user';
$pass = 'Admin1234';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// 2. LÓGICA (Backend)
// Si enviaron una nueva tarea (CREAR)
if (isset($_POST['nueva_tarea'])) {
    $stmt = $pdo->prepare("INSERT INTO tareas (descripcion) VALUES (?)");
    $stmt->execute([$_POST['descripcion']]);
    header("Location: index.php"); // Recargar para evitar reenvío
    exit;
}

// Si pidieron borrar una tarea (ELIMINAR)
if (isset($_GET['borrar'])) {
    $stmt = $pdo->prepare("DELETE FROM tareas WHERE id = ?");
    $stmt->execute([$_GET['borrar']]);
    header("Location: index.php");
    exit;
}

// Consultar todas las tareas (LEER)
$stmt = $pdo->query("SELECT * FROM tareas ORDER BY id DESC");
$tareas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyecto Final ISW-304</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 20px auto; padding: 20px; background-color: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; }
        form { display: flex; gap: 10px; margin-bottom: 20px; }
        input[type="text"] { flex-grow: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #218838; }
        ul { list-style: none; padding: 0; }
        li { background: #fff; border-bottom: 1px solid #eee; padding: 10px; display: flex; justify-content: space-between; align-items: center; }
        a.borrar { color: red; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Lista de Tareas (Linux + PHP + MariaDB)</h1>
        
        <form method="POST">
            <input type="text" name="descripcion" placeholder="Escribe una nueva tarea..." required>
            <button type="submit" name="nueva_tarea">Agregar</button>
        </form>

        <ul>
            <?php foreach ($tareas as $tarea): ?>
                <li>
                    <?php echo htmlspecialchars($tarea['descripcion']); ?>
                    <a href="?borrar=<?php echo $tarea['id']; ?>" class="borrar">X</a>
                </li>
            <?php endforeach; ?>
        </ul>
        <p style="text-align: center; font-size: 0.8em; color: #666;">Ejecutándose en servidor: <?php echo $_SERVER['SERVER_ADDR']; ?></p>
    </div>
</body>
</html>