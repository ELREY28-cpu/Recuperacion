<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Generador de nombres aleatorios profesional">
    <title>Generador de Nombres | Herramienta Profesional</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <h1>🎯 Generador de Nombres</h1>
        <p>Genera nombres auténticos del Ecuador de forma rápida y sencilla</p>
    </header>

    <!-- Main Content -->
    <main class="container">
        <!-- Instrucciones -->
        <div class="card">
            <div class="card-header">
                <h2>📖 Instrucciones</h2>
            </div>
            <div class="card-body">
                <div class="instructions">
                    <h3>Pasos para generar nombres:</h3>
                    <ul>
                        <li><strong>Selecciona una letra</strong> (A-Z) en el campo de entrada</li>
                        <li><strong>Elige si deseas guardar</strong> los nombres en la base de datos</li>
                        <li><strong>Haz clic en "Generar Nombres"</strong> para obtener resultados</li>
                        <li><strong>Visualiza los nombres</strong> generados en la lista de resultados</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Formulario -->
        <div class="card">
            <div class="card-header">
                <h2>✨ Generador</h2>
            </div>
            <div class="card-body">
                <form id="generatorForm">
                    <div class="form-group">
                        <label for="letter">Selecciona la letra inicial (A-Z)</label>
                        <input type="text" id="letter" name="letter" placeholder="Ej: A" maxlength="1" required>
                    </div>

                    <div class="form-group">
                        <label>Género</label>
                        <div class="form-radio">
                            <label><input type="radio" name="gender" value="any" checked> Cualquiera</label>
                            <label><input type="radio" name="gender" value="male"> Hombre</label>
                            <label><input type="radio" name="gender" value="female"> Mujer</label>
                        </div>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" id="save" name="save" checked>
                        <label for="save">Guardar nombres en la base de datos</label>
                    </div>

                    <button type="submit" class="btn-primary">
                        ⚡ Generar Nombres
                    </button>
                </form>
            </div>
        </div>

        <!-- Alerta -->
        <div id="alert" class="alert"></div>

        <!-- Resultados -->
        <div class="card results-container" id="results">
            <div class="card-header">
                <h2>📝 Nombres Generados</h2>
            </div>
            <div class="card-body">
                <ul class="results-list" id="resultsList"></ul>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>
            <strong>Generador de Nombres v2.0</strong> | 
            Construido con PHP, MySQL y JavaScript vanilla | 
            <span id="year"></span>
        </p>
    </footer>

    <script src="../assets/js/app.js"></script>
    <script>
        // Establecer año actual en el footer
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>
</html>
