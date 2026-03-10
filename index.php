<?php
$host = "localhost";
$db   = "world";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    
    // Obtener lista de países para el selector
    $stmtPaises = $pdo->query("SELECT Code, Name FROM Country ORDER BY Name ASC");
    $paises = $stmtPaises->fetchAll(PDO::FETCH_ASSOC);

    $paisSeleccionado = $_GET['country'] ?? '';
    $ciudades = [];

    if ($paisSeleccionado) {
        // Consultar ciudades del país seleccionado, ordenadas por población (descendente)
        $stmt = $pdo->prepare("SELECT ID, Name, CountryCode, Population FROM City WHERE CountryCode = ? ORDER BY Population DESC");
        $stmt->execute([$paisSeleccionado]);
        $ciudades = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorador del Mundo - PHP</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; display: flex; flex-direction: column; align-items: center; padding: 20px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 800px; }
        h1 { color: #115ab9; margin-top: 0; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid #eee; }
        th { background-color: #fcfcfc; color: #555; text-transform: uppercase; font-size: 0.85em; }
        tr:hover { background-color: #fafafa; }
        .badge { background: #e8f0fe; color: #1a73e8; padding: 5px 10px; border-radius: 20px; font-weight: bold; font-size: 0.85em; }
    </style>
</head>
<body>

    <div class="card">
        <h1>Explorador de Población</h1>
        <p>Selecciona un país para ver sus ciudades ordenadas por población.</p>
        
        <form method="GET" style="margin-bottom: 25px; width: 100%; display: flex; gap: 10px;">
            <select name="country" required style="flex-grow: 1; padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
                <option value="">-- Seleccionar País --</option>
                <?php foreach ($paises as $pais): ?>
                    <option value="<?php echo $pais['Code']; ?>" <?php echo $paisSeleccionado == $pais['Code'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($pais['Name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" style="padding: 10px 20px; background-color: #115ab9; color: white; border: none; border-radius: 5px; cursor: pointer;">Buscar</button>
        </form>

        <?php if ($paisSeleccionado && empty($ciudades)): ?>
            <p style="text-align: center; color: #666;">No se encontraron ciudades para el país seleccionado.</p>
        <?php elseif (!empty($ciudades)): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre de Ciudad</th>
                        <th>Población</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ciudades as $city): ?>
                    <tr>
                        <td><?php echo $city['ID']; ?></td>
                        <td><strong><?php echo htmlspecialchars($city['Name']); ?></strong></td>
                        <td><span class="badge"><?php echo number_format($city['Population']); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #666;">Por favor, selecciona un país para comenzar.</p>
        <?php endif; ?>
    </div>

</body>
</html>