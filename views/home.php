<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorador del Mundo - PHP MVC</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; display: flex; flex-direction: column; align-items: center; padding: 20px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 900px; }
        h1 { color: #115ab9; margin-top: 0; text-align: center; }
        h2 { color: #555; font-size: 1.2em; border-bottom: 2px solid #eee; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; }
        th { background-color: #fcfcfc; color: #555; text-transform: uppercase; font-size: 0.85em; }
        tr:hover { background-color: #fafafa; }
        .badge { background: #e8f0fe; color: #1a73e8; padding: 5px 10px; border-radius: 20px; font-weight: bold; font-size: 0.85em; }
        .badge-danger { background: #fce8e8; color: #d93025; padding: 5px 10px; border-radius: 20px; font-weight: bold; font-size: 0.85em; }
        .grids { display: flex; gap: 30px; flex-wrap: wrap; margin-top: 20px; }
        .grid-item { flex: 1; min-width: 300px; }
    </style>
</head>
<body>

    <div class="card">
        <h1>Explorador de Población</h1>
        <p style="text-align: center; color: #666;">Selecciona un país para ver sus 10 ciudades con mayor y menor población.</p>
        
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

        <?php if ($paisSeleccionado && empty($topMasPobladas)): ?>
            <p style="text-align: center; color: #666;">No se encontraron ciudades para el país seleccionado.</p>
        <?php elseif (!empty($topMasPobladas)): ?>
            <div class="grids">
                <!-- Top 10 más pobladas -->
                <div class="grid-item">
                    <h2>Top 10 Mayor Población</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Ciudad</th>
                                <th>Población</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topMasPobladas as $city): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($city['Name']); ?></strong></td>
                                <td><span class="badge"><?php echo number_format($city['Population']); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Top 10 menos pobladas -->
                <div class="grid-item">
                    <h2>Top 10 Menor Población</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Ciudad</th>
                                <th>Población</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topMenosPobladas as $city): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($city['Name']); ?></strong></td>
                                <td><span class="badge-danger"><?php echo number_format($city['Population']); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <p style="text-align: center; color: #666;">Por favor, selecciona un país para comenzar.</p>
        <?php endif; ?>
    </div>

</body>
</html>
