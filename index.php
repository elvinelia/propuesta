<?php
require 'includes/auth.php';
require 'includes/db.php';

$result = $conn->query("SELECT COUNT(*) as total FROM facturas");
$data = $result->fetch_assoc();
$nro = str_pad($data['total'] + 1, 6, '0', STR_PAD_LEFT);
$recibo = 'REC-' . $nro;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facturación - La Rubia</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Variables CSS */
        :root {
            --primary-color: #8B4513;
            --primary-dark: #6B3410;
            --accent-color: #D2691E;
            --background-light: #F8F6F0;
            --card-background: #FFFFFF;
            --text-dark: #2C1810;
            --text-light: #6B5B47;
            --text-muted: #9E9E9E;
            --success-color: #28A745;
            --warning-color: #FFC107;
            --danger-color: #DC3545;
            --border-color: #E0D5C7;
            --shadow-light: rgba(139, 69, 19, 0.08);
            --shadow-medium: rgba(139, 69, 19, 0.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--background-light) 0%, #F0EBE3 100%);
            color: var(--text-dark);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Header Principal */
        .main-header {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 20px 0;
            box-shadow: 0 4px 20px var(--shadow-medium);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo h1 {
            font-family: 'Dancing Script', cursive;
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0;
        }

        .logo .subtitle {
            font-size: 0.9rem;
            opacity: 0.9;
            font-weight: 300;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 0.9rem;
        }

        /* Contenedor Principal */
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Tarjeta de Facturación */
        .invoice-card {
            background: var(--card-background);
            border-radius: 20px;
            box-shadow: 0 10px 40px var(--shadow-light);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .card-header {
            background: linear-gradient(135deg, #F8F6F0, #F0EBE3);
            padding: 30px;
            border-bottom: 1px solid var(--border-color);
        }

        .card-header h2 {
            color: var(--primary-color);
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header p {
            color: var(--text-light);
            font-size: 0.95rem;
        }

        .card-body {
            padding: 40px;
        }

        /* Grid de información inicial */
        .invoice-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .info-group {
            background: var(--background-light);
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid var(--accent-color);
        }

        .info-group label {
            display: block;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            font-family: inherit;
            color: var(--text-dark);
            background: white;
            transition: var(--transition);
        }

        .info-group input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }

        .info-group input[readonly] {
            background: #F8F9FA;
            color: var(--text-muted);
            cursor: not-allowed;
        }

        /* Sección de Artículos */
        .articles-section {
            margin: 40px 0;
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border-color);
        }

        .section-title h3 {
            color: var(--primary-color);
            font-size: 1.4rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .add-article-btn {
            background: linear-gradient(135deg, var(--success-color), #20C997);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }

        .add-article-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
        }

        /* Artículos */
        .article-item {
            background: var(--background-light);
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            position: relative;
            transition: var(--transition);
        }

        .article-item:hover {
            border-color: var(--accent-color);
            box-shadow: 0 5px 15px var(--shadow-light);
        }

        .article-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 20px;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 6px;
            font-size: 0.9rem;
        }

        .form-group input {
            padding: 12px 15px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: var(--transition);
            background: white;
        }

        .form-group input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }

        /* Botón eliminar artículo */
        .remove-article {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--danger-color);
            color: white;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
        }

        .article-item:hover .remove-article {
            opacity: 1;
        }

        .remove-article:hover {
            background: #C82333;
            transform: scale(1.1);
        }

        /* Comentarios */
        .comments-section {
            margin: 40px 0;
        }

        .comments-section label {
            display: block;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .comments-section textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.95rem;
            resize: vertical;
            min-height: 100px;
            transition: var(--transition);
        }

        .comments-section textarea:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }

        /* Botones de acción */
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid var(--border-color);
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            min-width: 160px;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--shadow-medium);
        }

        .btn-secondary {
            background: #6C757D;
            color: white;
        }

        .btn-secondary:hover {
            background: #5A6268;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .container {
                padding: 0 15px;
                margin: 20px auto;
            }

            .card-body {
                padding: 25px;
            }

            .invoice-info {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .article-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 250px;
            }

            .section-title {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
        }

        /* Animaciones */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .invoice-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .article-item {
            animation: fadeInUp 0.4s ease-out;
        }

        /* Estados de loading */
        .btn.loading {
            position: relative;
            color: transparent;
        }

        .btn.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top-color: currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Header Principal -->
    <header class="main-header">
        <div class="header-content">
            <div class="logo">
                <div>
                    <h1>La Rubia</h1>
                    <div class="subtitle">Sistema de Facturación</div>
                </div>
            </div>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario'] ?? 'Usuario'); ?></span>
            </div>
        </div>
    </header>

    <!-- Contenido Principal -->
    <div class="container">
        <div class="invoice-card">
            <div class="card-header">
                <h2>
                    <i class="fas fa-file-invoice-dollar"></i>
                    Nueva Factura
                </h2>
                <p>Complete los datos para generar una nueva factura</p>
            </div>

            <div class="card-body">
                <form action="factura.php" method="POST" id="facturaForm">
                    <!-- Información de la Factura -->
                    <div class="invoice-info">
                        <div class="info-group">
                            <label for="fecha">
                                <i class="fas fa-calendar-alt"></i> Fecha
                            </label>
                            <input type="date" id="fecha" name="fecha" value="<?= date('Y-m-d') ?>" readonly>
                        </div>

                        <div class="info-group">
                            <label for="recibo">
                                <i class="fas fa-receipt"></i> Nº Recibo
                            </label>
                            <input type="text" id="recibo" name="recibo" value="<?= htmlspecialchars($recibo) ?>" readonly>
                        </div>

                        <div class="info-group">
                            <label for="codigo_cliente">
                                <i class="fas fa-id-card"></i> Código Cliente *
                            </label>
                            <input type="text" id="codigo_cliente" name="codigo_cliente" required placeholder="Ej: CLI001">
                        </div>

                        <div class="info-group">
                            <label for="nombre_cliente">
                                <i class="fas fa-user"></i> Nombre Cliente
                            </label>
                            <input type="text" id="nombre_cliente" name="nombre_cliente" placeholder="Nombre completo del cliente">
                        </div>
                    </div>

                    <!-- Sección de Artículos -->
                    <div class="articles-section">
                        <div class="section-title">
                            <h3>
                                <i class="fas fa-shopping-cart"></i>
                                Artículos
                            </h3>
                            <button type="button" class="add-article-btn" onclick="agregarArticulo()">
                                <i class="fas fa-plus"></i>
                                Agregar Artículo
                            </button>
                        </div>

                        <div id="articulos">
                            <div class="article-item">
                                <div class="article-grid">
                                    <div class="form-group">
                                        <label>Artículo *</label>
                                        <input type="text" name="articulo[]" required placeholder="Descripción del artículo">
                                    </div>
                                    <div class="form-group">
                                        <label>Cantidad *</label>
                                        <input type="number" name="cantidad[]" required min="1" placeholder="1">
                                    </div>
                                    <div class="form-group">
                                        <label>Precio *</label>
                                        <input type="number" name="precio[]" required step="0.01" min="0" placeholder="0.00">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Comentarios -->
                    <div class="comments-section">
                        <label for="comentario">
                            <i class="fas fa-comment-alt"></i>
                            Comentarios Adicionales
                        </label>
                        <textarea id="comentario" name="comentario" placeholder="Observaciones, términos especiales, etc."></textarea>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="action-buttons">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Guardar e Imprimir
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-times"></i>
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let articleCount = 1;

        function agregarArticulo() {
            const articulosContainer = document.getElementById('articulos');
            const nuevoArticulo = document.createElement('div');
            nuevoArticulo.className = 'article-item';
            nuevoArticulo.innerHTML = `
                <button type="button" class="remove-article" onclick="eliminarArticulo(this)" title="Eliminar artículo">
                    <i class="fas fa-trash"></i>
                </button>
                <div class="article-grid">
                    <div class="form-group">
                        <label>Artículo *</label>
                        <input type="text" name="articulo[]" required placeholder="Descripción del artículo">
                    </div>
                    <div class="form-group">
                        <label>Cantidad *</label>
                        <input type="number" name="cantidad[]" required min="1" placeholder="1">
                    </div>
                    <div class="form-group">
                        <label>Precio *</label>
                        <input type="number" name="precio[]" required step="0.01" min="0" placeholder="0.00">
                    </div>
                </div>
            `;
            
            articulosContainer.appendChild(nuevoArticulo);
            articleCount++;
            
            // Focus en el primer input del nuevo artículo
            const firstInput = nuevoArticulo.querySelector('input[name="articulo[]"]');
            firstInput.focus();
        }

        function eliminarArticulo(button) {
            if (articleCount > 1) {
                button.parentElement.remove();
                articleCount--;
            } else {
                alert('Debe mantener al menos un artículo en la factura.');
            }
        }

        // Validaciones del formulario
        document.getElementById('facturaForm').addEventListener('submit', function(e) {
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const articulos = document.querySelectorAll('input[name="articulo[]"]');
            
            // Validar que hay al menos un artículo
            if (articulos.length === 0) {
                e.preventDefault();
                alert('Debe agregar al menos un artículo a la factura.');
                return;
            }

            // Mostrar estado de carga
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
        });

        // Auto-completado y validaciones adicionales
        document.addEventListener('DOMContentLoaded', function() {
            // Focus inicial en código de cliente
            document.getElementById('codigo_cliente').focus();

            // Formatear precios automáticamente
            document.addEventListener('input', function(e) {
                if (e.target.name === 'precio[]') {
                    const value = parseFloat(e.target.value);
                    if (!isNaN(value)) {
                        e.target.value = value.toFixed(2);
                    }
                }
            });

            // Confirmar antes de cancelar si hay datos
            document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
                const hasData = document.querySelector('input[name="codigo_cliente"]').value ||
                               document.querySelector('input[name="nombre_cliente"]').value ||
                               document.querySelector('textarea[name="comentario"]').value;
                
                if (hasData) {
                    if (!confirm('¿Está seguro que desea cancelar? Se perderán todos los datos ingresados.')) {
                        e.preventDefault();
                    }
                }
            });
        });
    </script>
</body>
</html>