<?php
require_once 'db_conexion.php';

if (isset($_POST['registrar'])) {
    $nombre_producto = $_POST['nombre_producto'];
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];

    if (
        !empty($nombre_producto) &&
        !empty($precio) &&
        !empty($categoria) &&
        !empty($descripcion)
    ) {
        try {
            $sql = $cnnPDO->prepare("INSERT INTO producto
            (nombre_producto, precio, categoria, descripcion) 
            VALUES (:nombre_producto, :precio, :categoria, :descripcion)");

            $sql->bindParam(':nombre_producto', $nombre_producto);
            $sql->bindParam(':precio', $precio);
            $sql->bindParam(':categoria', $categoria);
            $sql->bindParam(':descripcion', $descripcion);

            $sql->execute();

            echo "<script>alert('Producto registrado correctamente');</script>";
        } catch (PDOException $e) {
            echo "Error al insertar: " . $e->getMessage();
        }
    } else {
        echo "<script>alert('Por favor completa todos los campos');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Avanzado</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            --danger-gradient: linear-gradient(135deg, #f44336 0%, #da190b 100%);
            --warning-gradient: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            --info-gradient: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--primary-gradient);
            min-height: 100vh;
            padding: 20px;
            overflow-x: hidden;
        }

        
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
            transform: translateY(-50px);
            opacity: 0;
            animation: slideDown 1s ease-out 0.2s forwards;
        }

        @keyframes slideDown {
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .header h1 {
            font-size: 3.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            background: linear-gradient(45deg, #fff, #f0f0f0);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
        }

        .header h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, transparent, white, transparent);
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 40px;
            margin-bottom: 50px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            transform: translateY(50px);
            opacity: 0;
            animation: slideUp 0.8s ease-out 0.4s forwards;
            position: relative;
            overflow: hidden;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 1s ease;
        }

        .form-container:hover::before {
            left: 100%;
        }

        @keyframes slideUp {
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .form-container:hover {
            transform: translateY(-8px);
            box-shadow: 0 35px 70px rgba(0,0,0,0.2);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

      
        .input-group {
            position: relative;
            transform: translateY(20px);
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .input-group:nth-child(1) { animation-delay: 0.1s; }
        .input-group:nth-child(2) { animation-delay: 0.2s; }
        .input-group:nth-child(3) { animation-delay: 0.3s; }
        .input-group:nth-child(4) { animation-delay: 0.4s; }

        @keyframes fadeInUp {
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .input-group input, .input-group textarea {
            width: 100%;
            padding: 18px 25px;
            border: 2px solid #e1e5e9;
            border-radius: 15px;
            font-size: 16px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            position: relative;
            z-index: 1;
        }

        .input-group input:focus, .input-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
            transform: translateY(-3px) scale(1.02);
        }

        .input-group label {
            position: absolute;
            top: -10px;
            left: 20px;
            background: white;
            padding: 0 12px;
            font-size: 14px;
            color: #667eea;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .input-group:hover label {
            color: #764ba2;
            transform: scale(1.1);
        }

       
        .btn {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 18px 35px;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            min-width: 160px;
        }

        .btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }

        .btn:active {
            transform: translateY(-1px) scale(1.02);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .btn:hover::before {
            left: 100%;
        }

  
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transform: translateY(30px) rotate(1deg);
            opacity: 0;
            animation: cardSlideIn 0.8s ease-out forwards;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        @keyframes cardSlideIn {
            to {
                transform: translateY(0) rotate(0deg);
                opacity: 1;
            }
        }

        .card:hover {
            transform: translateY(-15px) scale(1.05) rotate(-1deg);
            box-shadow: 0 25px 60px rgba(0,0,0,0.25);
            z-index: 10;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--primary-gradient);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .card:hover::before {
            transform: scaleX(1);
        }

        /* Efecto de ondas en las cards */
        .card::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: all 0.8s ease;
            pointer-events: none;
        }

        .card:hover::after {
            width: 400px;
            height: 400px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        .card-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #333;
            margin: 0;
            transition: all 0.3s ease;
        }

        .card:hover .card-title {
            color: #667eea;
            transform: scale(1.05);
        }

        .card-price {
            background: var(--primary-gradient);
            color: white;
            padding: 10px 18px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.2rem;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .card-price:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .card-description {
            color: #666;
            line-height: 1.7;
            margin-bottom: 25px;
            min-height: 60px;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .card:hover .card-description {
            color: #555;
        }

        .card-actions {
            display: flex;
            gap: 12px;
            position: relative;
            z-index: 2;
        }

        .btn-small {
            padding: 12px 20px;
            font-size: 14px;
            border-radius: 12px;
            flex: 1;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-edit {
            background: var(--success-gradient);
        }

        .btn-delete {
            background: var(--danger-gradient);
        }

        .btn-info {
            background: var(--info-gradient);
        }

        .btn-edit:hover {
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
            transform: translateY(-2px) scale(1.05);
        }

        .btn-delete:hover {
            box-shadow: 0 8px 25px rgba(244, 67, 54, 0.4);
            transform: translateY(-2px) scale(1.05);
        }

        .btn-info:hover {
            box-shadow: 0 8px 25px rgba(33, 150, 243, 0.4);
            transform: translateY(-2px) scale(1.05);
        }

       
        .empty-state {
            text-align: center;
            color: white;
            padding: 80px 20px;
            opacity: 0;
            animation: fadeIn 1s ease-out 1s forwards;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        .empty-state .icon {
            font-size: 5rem;
            margin-bottom: 25px;
            display: inline-block;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-20px); }
            60% { transform: translateY(-10px); }
        }

       
        .loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }

        .loader.hidden {
            opacity: 0;
            pointer-events: none;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.2);
            border-left: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

       
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
        }

        .modal.show {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: white;
            border-radius: 25px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            transform: scale(0.7) translateY(-50px);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        .modal.show .modal-content {
            transform: scale(1) translateY(0);
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 30px;
            cursor: pointer;
            color: #999;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            color: #f44336;
            transform: rotate(90deg) scale(1.2);
        }

    
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            border-radius: 15px;
            padding: 20px 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transform: translateX(400px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 11000;
            border-left: 5px solid #667eea;
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast.success { border-left-color: #4CAF50; }
        .toast.error { border-left-color: #f44336; }
        .toast.warning { border-left-color: #ff9800; }
        .toast.info { border-left-color: #2196f3; }

   
        .tooltip {
            position: relative;
            display: inline-block;
        }

        .tooltip .tooltiptext {
            visibility: hidden;
            width: 200px;
            background-color: rgba(0, 0, 0, 0.9);
            color: white;
            text-align: center;
            border-radius: 10px;
            padding: 8px 12px;
            position: absolute;
            z-index: 1000;
            bottom: 125%;
            left: 50%;
            margin-left: -100px;
            opacity: 0;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .tooltip .tooltiptext::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: rgba(0, 0, 0, 0.9) transparent transparent transparent;
        }

        .tooltip:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
            transform: translateY(-5px);
        }

        /* Contador de productos */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            transform: translateY(20px);
            opacity: 0;
            animation: slideUp 0.6s ease-out forwards;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--primary-gradient);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 16px;
            font-weight: 500;
        }

      
        .search-container {
            margin-bottom: 30px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            transition: all 0.4s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: white;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
            transform: scale(1.02);
        }

        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 20px;
        }

      
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .cards-container {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 2.5rem;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .search-container {
                flex-direction: column;
            }
            
            .search-box {
                width: 100%;
            }
        }

        
        .new-item {
            animation: newItemAnimation 1s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes newItemAnimation {
            0% {
                transform: scale(0) rotate(180deg);
                opacity: 0;
            }
            50% {
                transform: scale(1.15) rotate(90deg);
                opacity: 0.8;
            }
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }

        .removing {
            animation: removeAnimation 0.6s ease-in-out forwards;
        }

        @keyframes removeAnimation {
            0% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
            50% {
                transform: scale(1.1) rotate(5deg);
                opacity: 0.7;
            }
            100% {
                transform: scale(0) rotate(180deg);
                opacity: 0;
            }
        }



        .inline-loader {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-left: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-left: 10px;
        }
    </style>
</head>
<body>
   
    <div class="particles" id="particles"></div>
    

    <div class="loader" id="loader">
        <div class="spinner"></div>
    </div>

    <div class="container">
        <div class="header">
            <h1>🛍️ Gestor de Productos Avanzado</h1>
            <p>Sistema CRUD con funciones síncronas y asíncronas</p>
        </div>

 
        <div class="stats-container" id="statsContainer">
            <div class="stat-card">
                <div class="stat-number" id="totalProducts">0</div>
                <div class="stat-label">Total de Productos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="avgPrice">$0.00</div>
                <div class="stat-label">Precio Promedio</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalCategories">0</div>
                <div class="stat-label">Categorías</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="lastAdded">Ninguno</div>
                <div class="stat-label">Último Agregado</div>
            </div>
        </div>


        <div class="search-container">
            <div class="search-box">
                <input type="text" class="search-input" id="searchInput" placeholder="Buscar productos...">
                <span class="search-icon">🔍</span>
            </div>
            <select class="search-input" id="categoryFilter" style="flex: none; width: 200px;">
                <option value="">Todas las categorías</option>
            </select>
          
            <button class="btn" onclick="productManager.exportData()">📁 Exportar</button>
        </div>

        <!-- Formulario -->
        <div class="form-container">
            <form id="productForm" method="POST" action="crud.php">
                <div class="form-grid">
                    <div class="input-group tooltip">
                        <label>Nombre del Producto</label>
                        <br>
                        <input type="text" id="name" name="nombre_producto" required>
                        <span class="tooltiptext">Ingresa un nombre descriptivo para el producto</span>
                    </div>
                    <div class="input-group tooltip">
                        <label>Precio ($)</label>
                        <br>
                        <input type="number" id="price" name="precio" step="0.01" required min="0">
                        <span class="tooltiptext">El precio debe ser mayor a 0</span>
                    </div>
                    <div class="input-group tooltip">
                        <label>Categoría</label>
                        <br>
                        <input type="text" id="category" name="categoria" required list="categoryList">
                        <datalist id="categoryList"></datalist>
                        <span class="tooltiptext">Selecciona una categoría existente o crea una nueva</span>
                    </div>
                    <div class="input-group tooltip">
                        <label>Descripción</label>
                        <br>
                        <textarea id="description" name="descripcion" rows="3" required maxlength="500"></textarea>
                        <span class="tooltiptext">Máximo 500 caracteres</span>
                    </div>
                </div>
                <button type="submit" class="btn" id="submitBtn" name="registrar">
                    ✨ Agregar Producto
                </button>
            </form>
        </div>

        <!-- Contenedor de productos -->
        <div class="cards-container" id="cardsContainer">
            <!-- Las cards se generarán dinámicamente -->
        </div>

        <!-- Estado vacío -->
        <div class="empty-state" id="emptyState">
            <div class="icon">📦</div>
            <h3>No hay productos registrados</h3>
            <p>Agrega tu primer producto usando el formulario de arriba</p>
        </div>
    </div>

    <!-- Modal para detalles del producto -->
    <div class="modal" id="productModal">
        <div class="modal-content">
            <button class="modal-close" onclick="productManager.closeModal()">&times;</button>
            <div id="modalContent">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </div>

    <!-- Contenedor de toasts -->
    <div id="toastContainer"></div>

    <script>
        class ProductManager {
            constructor() {
                this.products = JSON.parse(localStorage.getItem('products')) || [];
                this.editingId = null;
                this.isDarkMode = localStorage.getItem('darkMode') === 'true';
                this.searchTerm = '';
                this.categoryFilter = '';
                this.isLoading = false;
                this.init();
            }

            // Función asíncrona de inicialización
            async init() {
                this.showLoader();
                await this.delay(1500); // Simular carga inicial
                this.hideLoader();
                
                this.createParticles();
                this.bindEvents();
                this.bindMouseEvents();
                await this.renderProducts();
                this.updateStats();
                this.updateEmptyState();
                this.populateCategoryFilter();
                this.applyDarkMode();
                
                // Animaciones de entrada escalonadas
                await this.animateStatsCards();
            }

            // Funciones síncronas y asíncronas
            delay(ms) {
                return new Promise(resolve => setTimeout(resolve, ms));
            }

            async showLoader() {
                const loader = document.getElementById('loader');
                loader.classList.remove('hidden');
            }

            async hideLoader() {
                const loader = document.getElementById('loader');
                await this.delay(500);
                loader.classList.add('hidden');
            }

            // Función síncrona para crear partículas
            createParticles() {
                const particlesContainer = document.getElementById('particles');
                const particleCount = 50;

                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.className = 'particle';
                    particle.style.left = Math.random() * 100 + '%';
                    particle.style.animationDelay = Math.random() * 20 + 's';
                    particle.style.animationDuration = (15 + Math.random() * 10) + 's';
                    particlesContainer.appendChild(particle);
                }
            }

            // Eventos del mouse avanzados
            bindMouseEvents() {
                document.addEventListener('mousemove', this.handleGlobalMouseMove.bind(this));
                document.addEventListener('click', this.handleGlobalClick.bind(this));
                
                // Eventos de teclado
                document.addEventListener('keydown', this.handleKeyDown.bind(this));
                
                // Eventos de scroll
                window.addEventListener('scroll', this.handleScroll.bind(this));
                
                // Eventos de redimensionamiento
                window.addEventListener('resize', this.debounce(this.handleResize.bind(this), 250));
            }

            bindEvents() {
                document.getElementById('productForm').addEventListener('submit', this.handleSubmit.bind(this));
                document.getElementById('searchInput').addEventListener('input', this.handleSearch.bind(this));
                document.getElementById('categoryFilter').addEventListener('change', this.handleCategoryFilter.bind(this));
                
                // Validación en tiempo real
                document.getElementById('name').addEventListener('input', this.validateName.bind(this));
                document.getElementById('price').addEventListener('input', this.validatePrice.bind(this));
                document.getElementById('description').addEventListener('input', this.validateDescription.bind(this));
            }

            // Función asíncrona para manejar envío del formulario
            async handleSubmit(e) {
                e.preventDefault();
                
                if (this.isLoading) return;
                
                const submitBtn = document.getElementById('submitBtn');
                const originalText = submitBtn.textContent;
                
                this.isLoading = true;
                submitBtn.innerHTML = originalText + '<span class="inline-loader"></span>';
                submitBtn.disabled = true;
                
                try {
                    await this.delay(1000); // Simular procesamiento
                    
                    const formData = this.getFormData();
                    
                    if (this.editingId !== null) {
                        await this.updateProduct(formData);
                        this.showToast('Producto actualizado exitosamente', 'success');
                    } else {
                        await this.addProduct(formData);
                        this.showToast('Producto agregado exitosamente', 'success');
                    }
                    
                    this.resetForm();
                    await this.renderProducts();
                    this.updateStats();
                    this.updateEmptyState();
                    this.populateCategoryFilter();
                    
                } catch (error) {
                    this.showToast('Error al procesar el producto', 'error');
                    console.error('Error:', error);
                } finally {
                    this.isLoading = false;
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
            }

            // Función asíncrona para agregar producto
            async addProduct(product) {
                return new Promise((resolve) => {
                    this.products.push(product);
                    this.saveToStorage();
                    resolve();
                });
            }

            // Función asíncrona para actualizar producto
            async updateProduct(updatedProduct) {
                return new Promise((resolve) => {
                    const index = this.products.findIndex(p => p.id === this.editingId);
                    if (index !== -1) {
                        this.products[index] = { ...this.products[index], ...updatedProduct };
                        this.saveToStorage();
                    }
                    this.editingId = null;
                    resolve();
                });
            }

            // Función asíncrona para eliminar producto con confirmación
            async deleteProduct(id) {
                const result = await this.showConfirmDialog('¿Estás seguro?', 'Esta acción no se puede deshacer');
                
                if (!result) return;
                
                const card = document.querySelector(`[data-id="${id}"]`);
                if (card) {
                    card.classList.add('removing');
                    await this.delay(600);
                    
                    this.products = this.products.filter(p => p.id !== id);
                    this.saveToStorage();
                    await this.renderProducts();
                    this.updateStats();
                    this.updateEmptyState();
                    this.populateCategoryFilter();
                    this.showToast('Producto eliminado', 'info');
                }
            }

            // Función para mostrar detalles del producto
            async showProductDetails(id) {
                const product = this.products.find(p => p.id === id);
                if (!product) return;

                const modalContent = document.getElementById('modalContent');
                modalContent.innerHTML = `
                    <h2 style="margin-bottom: 20px; color: #667eea;">${product.name}</h2>
                    <div style="display: grid; gap: 15px; margin-bottom: 20px;">
                        <div><strong>Precio:</strong> ${product.price.toFixed(2)}</div>
                        <div><strong>Categoría:</strong> ${product.category}</div>
                        <div><strong>Descripción:</strong> ${product.description}</div>
                        <div><strong>Creado:</strong> ${product.createdAt}</div>
                        <div><strong>ID:</strong> ${product.id}</div>
                    </div>
                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <button class="btn btn-small btn-edit" onclick="productManager.editProduct(${product.id}); productManager.closeModal();">
                            ✏️ Editar
                        </button>
                        <button class="btn btn-small btn-delete" onclick="productManager.deleteProduct(${product.id}); productManager.closeModal();">
                            🗑️ Eliminar
                        </button>
                    </div>
                `;

                const modal = document.getElementById('productModal');
                modal.classList.add('show');
            }

            closeModal() {
                const modal = document.getElementById('productModal');
                modal.classList.remove('show');
            }

            // Función síncrona para editar producto
            editProduct(id) {
                const product = this.products.find(p => p.id === id);
                if (product) {
                    document.getElementById('name').value = product.name;
                    document.getElementById('price').value = product.price;
                    document.getElementById('category').value = product.category;
                    document.getElementById('description').value = product.description;
                    
                    this.editingId = id;
                    const submitBtn = document.getElementById('submitBtn');
                    submitBtn.textContent = '✏️ Actualizar Producto';
                    submitBtn.style.background = 'var(--success-gradient)';
                    
                    // Scroll suave al formulario
                    document.querySelector('.form-container').scrollIntoView({ 
                        behavior: 'smooth',
                        block: 'center'
                    });

                    // Efecto de resaltado en el formulario
                    const formContainer = document.querySelector('.form-container');
                    formContainer.style.boxShadow = '0 0 30px rgba(76, 175, 80, 0.5)';
                    setTimeout(() => {
                        formContainer.style.boxShadow = '0 25px 50px rgba(0,0,0,0.15)';
                    }, 2000);
                }
            }

            // Función síncrona para resetear formulario
            resetForm() {
                document.getElementById('productForm').reset();
                this.editingId = null;
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.textContent = '✨ Agregar Producto';
                submitBtn.style.background = 'var(--primary-gradient)';
                
                // Limpiar validaciones
                this.clearValidationErrors();
            }

            // Funciones de validación en tiempo real
            validateName(e) {
                const value = e.target.value.trim();
                const inputGroup = e.target.closest('.input-group');
                
                if (value.length < 3) {
                    this.showValidationError(inputGroup, 'El nombre debe tener al menos 3 caracteres');
                } else if (value.length > 50) {
                    this.showValidationError(inputGroup, 'El nombre no puede exceder 50 caracteres');
                } else {
                    this.clearValidationError(inputGroup);
                }
            }

            validatePrice(e) {
                const value = parseFloat(e.target.value);
                const inputGroup = e.target.closest('.input-group');
                
                if (isNaN(value) || value <= 0) {
                    this.showValidationError(inputGroup, 'El precio debe ser mayor a 0');
                } else if (value > 999999) {
                    this.showValidationError(inputGroup, 'El precio es demasiado alto');
                } else {
                    this.clearValidationError(inputGroup);
                }
            }

            validateDescription(e) {
                const value = e.target.value.trim();
                const inputGroup = e.target.closest('.input-group');
                const charCount = value.length;
                
                if (charCount < 10) {
                    this.showValidationError(inputGroup, 'La descripción debe tener al menos 10 caracteres');
                } else if (charCount > 500) {
                    this.showValidationError(inputGroup, 'La descripción no puede exceder 500 caracteres');
                } else {
                    this.clearValidationError(inputGroup);
                    // Mostrar contador de caracteres
                    this.showCharacterCount(inputGroup, charCount, 500);
                }
            }

            showValidationError(inputGroup, message) {
                this.clearValidationError(inputGroup);
                const errorDiv = document.createElement('div');
                errorDiv.className = 'validation-error';
                errorDiv.style.cssText = `
                    color: #f44336;
                    font-size: 12px;
                    margin-top: 5px;
                    opacity: 0;
                    transform: translateY(-10px);
                    transition: all 0.3s ease;
                `;
                errorDiv.textContent = message;
                inputGroup.appendChild(errorDiv);
                
                setTimeout(() => {
                    errorDiv.style.opacity = '1';
                    errorDiv.style.transform = 'translateY(0)';
                }, 10);
                
                inputGroup.querySelector('input, textarea').style.borderColor = '#f44336';
            }

            clearValidationError(inputGroup) {
                const errorDiv = inputGroup.querySelector('.validation-error');
                const charCountDiv = inputGroup.querySelector('.char-count');
                if (errorDiv) errorDiv.remove();
                if (charCountDiv) charCountDiv.remove();
                
                inputGroup.querySelector('input, textarea').style.borderColor = '#e1e5e9';
            }

            clearValidationErrors() {
                document.querySelectorAll('.validation-error, .char-count').forEach(el => el.remove());
                document.querySelectorAll('input, textarea').forEach(el => {
                    el.style.borderColor = '#e1e5e9';
                });
            }

            showCharacterCount(inputGroup, current, max) {
                this.clearValidationError(inputGroup);
                const charCountDiv = document.createElement('div');
                charCountDiv.className = 'char-count';
                charCountDiv.style.cssText = `
                    font-size: 12px;
                    margin-top: 5px;
                    text-align: right;
                    color: ${current > max * 0.8 ? '#ff9800' : '#666'};
                    opacity: 0;
                    transform: translateY(-10px);
                    transition: all 0.3s ease;
                `;
                charCountDiv.textContent = `${current}/${max} caracteres`;
                inputGroup.appendChild(charCountDiv);
                
                setTimeout(() => {
                    charCountDiv.style.opacity = '1';
                    charCountDiv.style.transform = 'translateY(0)';
                }, 10);
            }

            // Función asíncrona para renderizar productos
            async renderProducts() {
                const container = document.getElementById('cardsContainer');
                container.innerHTML = '';

                let filteredProducts = this.products;

                // Aplicar filtros
                if (this.searchTerm) {
                    filteredProducts = filteredProducts.filter(product =>
                        product.name.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                        product.category.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                        product.description.toLowerCase().includes(this.searchTerm.toLowerCase())
                    );
                }

                if (this.categoryFilter) {
                    filteredProducts = filteredProducts.filter(product =>
                        product.category === this.categoryFilter
                    );
                }

                // Renderizar productos con animación escalonada
                for (let i = 0; i < filteredProducts.length; i++) {
                    const product = filteredProducts[i];
                    const card = this.createCard(product, i);
                    container.appendChild(card);
                    await this.delay(100); // Animación escalonada
                }
            }

            // Función síncrona mejorada para crear cards
            createCard(product, index) {
                const card = document.createElement('div');
                card.className = 'card';
                card.setAttribute('data-id', product.id);
                card.style.animationDelay = `${index * 0.1}s`;

                card.innerHTML = `
                    <div class="card-header">
                        <h3 class="card-title">${product.name}</h3>
                        <span class="card-price">${product.price.toFixed(2)}</span>
                    </div>
                    <div class="card-description">
                        <strong>Categoría:</strong> ${product.category}<br>
                        <strong>Descripción:</strong> ${product.description.length > 100 ? 
                            product.description.substring(0, 100) + '...' : product.description}
                    </div>
                    <div style="font-size: 12px; color: #999; margin-bottom: 15px;">
                        Creado: ${product.createdAt}
                    </div>
                    <div class="card-actions">
                        <button class="btn btn-small btn-info tooltip" onclick="productManager.showProductDetails(${product.id})">
                            👁️ Ver
                            <span class="tooltiptext">Ver detalles completos</span>
                        </button>
                        <button class="btn btn-small btn-edit tooltip" onclick="productManager.editProduct(${product.id})">
                            ✏️ Editar
                            <span class="tooltiptext">Editar producto</span>
                        </button>
                        <button class="btn btn-small btn-delete tooltip" onclick="productManager.deleteProduct(${product.id})">
                            🗑️ Eliminar
                            <span class="tooltiptext">Eliminar producto</span>
                        </button>
                    </div>
                `;

                // Eventos avanzados del mouse para cada card
                this.bindCardMouseEvents(card);

                return card;
            }

            // Eventos específicos del mouse para las cards
            bindCardMouseEvents(card) {
                card.addEventListener('mouseenter', (e) => this.handleCardHover(e));
                card.addEventListener('mouseleave', (e) => this.handleCardLeave(e));
                card.addEventListener('mousemove', (e) => this.handleCardMouseMove(e));
                card.addEventListener('click', (e) => this.handleCardClick(e));
                card.addEventListener('dblclick', (e) => this.handleCardDoubleClick(e));
            }

            handleCardHover(e) {
                const card = e.currentTarget;
                card.style.zIndex = '10';
                
                // Efecto de brillo mejorado
                const highlight = document.createElement('div');
                highlight.className = 'card-highlight';
                highlight.style.cssText = `
                    position: absolute;
                    top: 0;
                    left: -100%;
                    width: 100%;
                    height: 100%;
                    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
                    transition: left 0.8s ease;
                    pointer-events: none;
                    z-index: 1;
                `;
                card.appendChild(highlight);
                
                setTimeout(() => {
                    highlight.style.left = '100%';
                }, 50);
                
                setTimeout(() => {
                    if (highlight.parentNode) {
                        highlight.remove();
                    }
                }, 850);

                // Efecto de sombra dinámica
                this.updateCardShadow(card, e);
            }

            handleCardLeave(e) {
                const card = e.currentTarget;
                card.style.zIndex = '1';
                card.style.transform = 'translateY(-15px) scale(1.05) rotate(-1deg)';
            }

            handleCardMouseMove(e) {
                this.updateCardShadow(e.currentTarget, e);
            }

            handleCardClick(e) {
                if (e.target.closest('button')) return;
                
                const card = e.currentTarget;
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                this.createRippleEffect(card, x, y);
            }

            handleCardDoubleClick(e) {
                if (e.target.closest('button')) return;
                
                const productId = parseInt(e.currentTarget.getAttribute('data-id'));
                this.showProductDetails(productId);
            }

            // Función para crear efecto de ondas
            createRippleEffect(element, x, y) {
                const ripple = document.createElement('div');
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(102, 126, 234, 0.4);
                    transform: scale(0);
                    animation: ripple 0.8s linear;
                    pointer-events: none;
                    z-index: 1000;
                `;
                
                const size = Math.max(element.offsetWidth, element.offsetHeight) * 2;
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (x - size / 2) + 'px';
                ripple.style.top = (y - size / 2) + 'px';
                
                element.style.position = 'relative';
                element.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 800);
            }

            // Función para actualizar sombra dinámica
            updateCardShadow(card, e) {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 10;
                const rotateY = (centerX - x) / 10;
                
                card.style.transform = `
                    translateY(-15px) 
                    scale(1.05) 
                    rotateX(${rotateX}deg) 
                    rotateY(${rotateY}deg)
                `;
                
                const shadowX = (x - centerX) / 5;
                const shadowY = (y - centerY) / 5;
                card.style.boxShadow = `
                    ${shadowX}px ${shadowY + 25}px 60px rgba(0,0,0,0.25)
                `;
            }

            // Eventos globales del mouse
            handleGlobalMouseMove(e) {
                // Efecto de cursor personalizado
                this.updateCustomCursor(e);
                
                // Parallax sutil en el header
                this.updateParallax(e);
            }

            handleGlobalClick(e) {
                // Cerrar modal si se hace clic fuera
                if (e.target.id === 'productModal') {
                    this.closeModal();
                }
            }

            updateCustomCursor(e) {
                // Crear cursor personalizado si no existe
                if (!document.getElementById('customCursor')) {
                    const cursor = document.createElement('div');
                    cursor.id = 'customCursor';
                    cursor.style.cssText = `
                        position: fixed;
                        width: 20px;
                        height: 20px;
                        border: 2px solid rgba(255, 255, 255, 0.8);
                        border-radius: 50%;
                        pointer-events: none;
                        z-index: 9999;
                        transition: all 0.1s ease;
                        backdrop-filter: blur(2px);
                    `;
                    document.body.appendChild(cursor);
                }
                
                const cursor = document.getElementById('customCursor');
                cursor.style.left = e.clientX - 10 + 'px';
                cursor.style.top = e.clientY - 10 + 'px';
                
                // Cambiar cursor en elementos interactivos
                if (e.target.closest('button, .card, input, textarea')) {
                    cursor.style.transform = 'scale(1.5)';
                    cursor.style.borderColor = 'rgba(102, 126, 234, 1)';
                } else {
                    cursor.style.transform = 'scale(1)';
                    cursor.style.borderColor = 'rgba(255, 255, 255, 0.8)';
                }
            }

            updateParallax(e) {
                const header = document.querySelector('.header');
                if (header) {
                    const x = (e.clientX / window.innerWidth - 0.5) * 20;
                    const y = (e.clientY / window.innerHeight - 0.5) * 20;
                    header.style.transform = `translate(${x}px, ${y}px)`;
                }
            }

            // Eventos de teclado
            handleKeyDown(e) {
                // Atajos de teclado
                if (e.ctrlKey) {
                    switch (e.key) {
                        case 's':
                            e.preventDefault();
                            this.exportData();
                            break;
                        case 'f':
                            e.preventDefault();
                            document.getElementById('searchInput').focus();
                            break;
                        case 'n':
                            e.preventDefault();
                            document.getElementById('name').focus();
                            break;
                    }
                }
                
                // Escape para cerrar modal
                if (e.key === 'Escape') {
                    this.closeModal();
                }
                
                // Enter en búsqueda
                if (e.key === 'Enter' && e.target.id === 'searchInput') {
                    this.focusFirstCard();
                }
            }

            focusFirstCard() {
                const firstCard = document.querySelector('.card');
                if (firstCard) {
                    firstCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstCard.style.boxShadow = '0 0 30px rgba(102, 126, 234, 0.5)';
                    setTimeout(() => {
                        firstCard.style.boxShadow = '';
                    }, 2000);
                }
            }

            // Evento de scroll con throttling
            handleScroll(e) {
                const scrollY = window.scrollY;
                
                // Parallax en las partículas
                const particles = document.querySelectorAll('.particle');
                particles.forEach((particle, index) => {
                    const speed = (index % 3 + 1) * 0.5;
                    particle.style.transform = `translateY(${scrollY * speed}px)`;
                });
                
                // Mostrar/ocultar botón de scroll to top
                this.toggleScrollTopButton(scrollY);
                
                // Animación de reveal para cards
                this.revealCardsOnScroll();
            }

            toggleScrollTopButton(scrollY) {
                let scrollTopBtn = document.getElementById('scrollTopBtn');
                
                if (!scrollTopBtn) {
                    scrollTopBtn = document.createElement('button');
                    scrollTopBtn.id = 'scrollTopBtn';
                    scrollTopBtn.innerHTML = '↑';
                    scrollTopBtn.style.cssText = `
                        position: fixed;
                        bottom: 30px;
                        right: 30px;
                        width: 50px;
                        height: 50px;
                        border-radius: 50%;
                        background: var(--primary-gradient);
                        color: white;
                        border: none;
                        font-size: 20px;
                        cursor: pointer;
                        z-index: 1000;
                        transition: all 0.4s ease;
                        opacity: 0;
                        transform: scale(0);
                    `;
                    scrollTopBtn.onclick = () => {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    };
                    document.body.appendChild(scrollTopBtn);
                }
                
                if (scrollY > 300) {
                    scrollTopBtn.style.opacity = '1';
                    scrollTopBtn.style.transform = 'scale(1)';
                } else {
                    scrollTopBtn.style.opacity = '0';
                    scrollTopBtn.style.transform = 'scale(0)';
                }
            }

            revealCardsOnScroll() {
                const cards = document.querySelectorAll('.card');
                cards.forEach(card => {
                    const rect = card.getBoundingClientRect();
                    const isVisible = rect.top < window.innerHeight && rect.bottom > 0;
                    
                    if (isVisible && !card.classList.contains('revealed')) {
                        card.classList.add('revealed');
                        card.style.animation = 'cardSlideIn 0.8s ease-out forwards';
                    }
                });
            }

            // Evento de redimensionamiento
            handleResize() {
                // Reajustar layout si es necesario
                this.updateLayout();
                
                // Recrear partículas si es necesario
                if (window.innerWidth < 768 && document.querySelectorAll('.particle').length > 20) {
                    this.reduceParticles();
                }
            }

            updateLayout() {
                // Lógica para reajustar layout en diferentes tamaños de pantalla
                const container = document.querySelector('.container');
                if (window.innerWidth < 768) {
                    container.style.padding = '10px';
                } else {
                    container.style.padding = '20px';
                }
            }

            reduceParticles() {
                const particles = document.querySelectorAll('.particle');
                particles.forEach((particle, index) => {
                    if (index >= 20) {
                        particle.remove();
                    }
                });
            }

            // Función para búsqueda con debounce
            handleSearch(e) {
                this.searchTerm = e.target.value;
                this.debounceSearch();
            }

            debounceSearch = this.debounce(async () => {
                await this.renderProducts();
                this.updateEmptyState();
            }, 300);

            // Función para filtro por categoría
            async handleCategoryFilter(e) {
                this.categoryFilter = e.target.value;
                await this.renderProducts();
                this.updateEmptyState();
            }

            // Función utilitaria de debounce
            debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            // Funciones de estadísticas
            updateStats() {
                const totalProducts = this.products.length;
                const avgPrice = totalProducts > 0 
                    ? this.products.reduce((sum, p) => sum + p.price, 0) / totalProducts 
                    : 0;
                const categories = [...new Set(this.products.map(p => p.category))];
                const lastAdded = totalProducts > 0 
                    ? this.products[this.products.length - 1].name 
                    : 'Ninguno';

                document.getElementById('totalProducts').textContent = totalProducts;
                document.getElementById('avgPrice').textContent = `${avgPrice.toFixed(2)}`;
                document.getElementById('totalCategories').textContent = categories.length;
                document.getElementById('lastAdded').textContent = lastAdded;
            }

            async animateStatsCards() {
                const statCards = document.querySelectorAll('.stat-card');
                for (let i = 0; i < statCards.length; i++) {
                    const card = statCards[i];
                    card.style.animationDelay = `${i * 0.2}s`;
                    await this.delay(100);
                }
            }

            // Función para poblar filtro de categorías
            populateCategoryFilter() {
                const categories = [...new Set(this.products.map(p => p.category))];
                const select = document.getElementById('categoryFilter');
                const currentValue = select.value;
                
                // Limpiar opciones existentes (excepto "Todas las categorías")
                while (select.children.length > 1) {
                    select.removeChild(select.lastChild);
                }
                
                // Agregar categorías
                categories.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category;
                    option.textContent = category;
                    select.appendChild(option);
                });
                
                // Restaurar valor seleccionado
                select.value = currentValue;
                
                // Poblar datalist para autocompletado
                const datalist = document.getElementById('categoryList');
                datalist.innerHTML = '';
                categories.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category;
                    datalist.appendChild(option);
                });
            }

            // Función síncrona para obtener datos del formulario
            getFormData() {
                return {
                    id: this.editingId || Date.now(),
                    name: document.getElementById('name').value.trim(),
                    price: parseFloat(document.getElementById('price').value),
                    category: document.getElementById('category').value.trim(),
                    description: document.getElementById('description').value.trim(),
                    createdAt: this.editingId 
                        ? this.products.find(p => p.id === this.editingId).createdAt 
                        : new Date().toLocaleDateString('es-ES', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        })
                };
            }

            // Función síncrona para actualizar estado vacío
            updateEmptyState() {
                const emptyState = document.getElementById('emptyState');
                const hasFilteredProducts = document.querySelectorAll('.card').length > 0;
                const hasProducts = this.products.length > 0;
                
                if (!hasProducts) {
                    emptyState.style.display = 'block';
                    emptyState.innerHTML = `
                        <div class="icon">📦</div>
                        <h3>No hay productos registrados</h3>
                        <p>Agrega tu primer producto usando el formulario de arriba</p>
                    `;
                } else if (!hasFilteredProducts) {
                    emptyState.style.display = 'block';
                    emptyState.innerHTML = `
                        <div class="icon">🔍</div>
                        <h3>No se encontraron productos</h3>
                        <p>Intenta con otros términos de búsqueda o filtros</p>
                        <button class="btn" onclick="productManager.clearFilters()" style="margin-top: 20px;">
                            🔄 Limpiar Filtros
                        </button>
                    `;
                } else {
                    emptyState.style.display = 'none';
                }
            }

            // Función para limpiar filtros
            async clearFilters() {
                this.searchTerm = '';
                this.categoryFilter = '';
                document.getElementById('searchInput').value = '';
                document.getElementById('categoryFilter').value = '';
                await this.renderProducts();
                this.updateEmptyState();
                this.showToast('Filtros limpiados', 'info');
            }

            // Función síncrona para guardar en almacenamiento
            saveToStorage() {
                try {
                    localStorage.setItem('products', JSON.stringify(this.products));
                    localStorage.setItem('darkMode', this.isDarkMode.toString());
                } catch (error) {
                    this.showToast('Error al guardar datos', 'error');
                    console.error('Error saving to localStorage:', error);
                }
            }

            // Sistema de notificaciones toast
            showToast(message, type = 'info', duration = 3000) {
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                
                const icon = {
                    success: '✅',
                    error: '❌',
                    warning: '⚠️',
                    info: 'ℹ️'
                }[type] || 'ℹ️';
                
                toast.innerHTML = `
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 20px;">${icon}</span>
                        <span>${message}</span>
                        <button onclick="this.parentElement.parentElement.remove()" 
                                style="background: none; border: none; font-size: 18px; cursor: pointer; margin-left: auto;">
                            ×
                        </button>
                    </div>
                `;
                
                document.body.appendChild(toast);
                
                // Mostrar toast
                setTimeout(() => toast.classList.add('show'), 100);
                
                // Auto-ocultar
                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => toast.remove(), 400);
                }, duration);
                
                // Hacer que el toast sea clicable para cerrarlo
                toast.addEventListener('click', () => {
                    toast.classList.remove('show');
                    setTimeout(() => toast.remove(), 400);
                });
            }

            // Función asíncrona para mostrar diálogo de confirmación
            async showConfirmDialog(title, message) {
                return new Promise((resolve) => {
                    const modal = document.createElement('div');
                    modal.className = 'modal';
                    modal.innerHTML = `
                        <div class="modal-content" style="text-align: center; max-width: 400px;">
                            <h2 style="color: #f44336; margin-bottom: 20px;">${title}</h2>
                            <p style="margin-bottom: 30px; color: #666;">${message}</p>
                            <div style="display: flex; gap: 15px; justify-content: center;">
                                <button class="btn btn-delete" onclick="confirmAction(true)">
                                    Sí, eliminar
                                </button>
                                <button class="btn" onclick="confirmAction(false)">
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    `;
                    
                    document.body.appendChild(modal);
                    
                    // Función global temporal para manejar la respuesta
                    window.confirmAction = (result) => {
                        modal.classList.remove('show');
                        setTimeout(() => {
                            modal.remove();
                            delete window.confirmAction;
                        }, 400);
                        resolve(result);
                    };
                    
                    // Mostrar modal
                    setTimeout(() => modal.classList.add('show'), 100);
                    
                    // Cerrar con escape o clic fuera
                    modal.addEventListener('click', (e) => {
                        if (e.target === modal) {
                            window.confirmAction(false);
                        }
                    });
                });
            }

            // Función para alternar modo oscuro
            toggleDarkMode() {
                this.isDarkMode = !this.isDarkMode;
                this.applyDarkMode();
                this.saveToStorage();
                this.showToast(
                    `Modo ${this.isDarkMode ? 'oscuro' : 'claro'} activado`, 
                    'info'
                );
            }

            applyDarkMode() {
                if (this.isDarkMode) {
                    document.body.classList.add('dark-mode');
                } else {
                    document.body.classList.remove('dark-mode');
                }
            }

            // Función para exportar datos
            async exportData() {
                try {
                    const data = {
                        products: this.products,
                        exported: new Date().toISOString(),
                        version: '1.0'
                    };
                    
                    const blob = new Blob([JSON.stringify(data, null, 2)], {
                        type: 'application/json'
                    });
                    
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `productos_${new Date().toISOString().split('T')[0]}.json`;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                    
                    this.showToast('Datos exportados correctamente', 'success');
                } catch (error) {
                    this.showToast('Error al exportar datos', 'error');
                    console.error('Error exporting data:', error);
                }
            }

            // Función asíncrona para importar datos (si se implementa)
            async importData(file) {
                try {
                    const text = await file.text();
                    const data = JSON.parse(text);
                    
                    if (data.products && Array.isArray(data.products)) {
                        this.products = data.products;
                        this.saveToStorage();
                        await this.renderProducts();
                        this.updateStats();
                        this.updateEmptyState();
                        this.populateCategoryFilter();
                        this.showToast('Datos importados correctamente', 'success');
                    } else {
                        throw new Error('Formato de archivo inválido');
                    }
                } catch (error) {
                    this.showToast('Error al importar datos', 'error');
                    console.error('Error importing data:', error);
                }
            }

            // Funciones de análisis y reportes
            async generateReport() {
                const report = {
                    totalProducts: this.products.length,
                    totalValue: this.products.reduce((sum, p) => sum + p.price, 0),
                    averagePrice: this.products.length > 0 
                        ? this.products.reduce((sum, p) => sum + p.price, 0) / this.products.length 
                        : 0,
                    categories: this.getCategoryStats(),
                    priceRanges: this.getPriceRangeStats(),
                    mostExpensive: this.products.reduce((max, p) => p.price > max.price ? p : max, {price: 0}),
                    cheapest: this.products.reduce((min, p) => p.price < min.price ? p : min, {price: Infinity})
                };
                
                return report;
            }

            getCategoryStats() {
                const stats = {};
                this.products.forEach(product => {
                    if (stats[product.category]) {
                        stats[product.category].count++;
                        stats[product.category].totalValue += product.price;
                    } else {
                        stats[product.category] = {
                            count: 1,
                            totalValue: product.price
                        };
                    }
                });
                
                Object.keys(stats).forEach(category => {
                    stats[category].averagePrice = stats[category].totalValue / stats[category].count;
                });
                
                return stats;
            }

            getPriceRangeStats() {
                const ranges = {
                    '0-10': 0,
                    '10-50': 0,
                    '50-100': 0,
                    '100-500': 0,
                    '500+': 0
                };
                
                this.products.forEach(product => {
                    const price = product.price;
                    if (price < 10) ranges['0-10']++;
                    else if (price < 50) ranges['10-50']++;
                    else if (price < 100) ranges['50-100']++;
                    else if (price < 500) ranges['100-500']++;
                    else ranges['500+']++;
                });
                
                return ranges;
            }

            // Función asíncrona para mostrar reporte
            async showReport() {
                const report = await this.generateReport();
                const categoryStats = Object.entries(report.categories)
                    .map(([cat, stats]) => `
                        <tr>
                            <td style="padding: 8px; border: 1px solid #ddd;">${cat}</td>
                            <td style="padding: 8px; border: 1px solid #ddd; text-align: center;">${stats.count}</td>
                            <td style="padding: 8px; border: 1px solid #ddd; text-align: right;">${stats.averagePrice.toFixed(2)}</td>
                        </tr>
                    `).join('');

                const modalContent = `
                    <h2 style="color: #667eea; margin-bottom: 20px;">📊 Reporte de Productos</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">
                        <div style="text-align: center; padding: 15px; background: #f8f9fa; border-radius: 10px;">
                            <div style="font-size: 24px; font-weight: bold; color: #667eea;">${report.totalProducts}</div>
                            <div>Total Productos</div>
                        </div>
                        <div style="text-align: center; padding: 15px; background: #f8f9fa; border-radius: 10px;">
                            <div style="font-size: 24px; font-weight: bold; color: #4CAF50;">${report.totalValue.toFixed(2)}</div>
                            <div>Valor Total</div>
                        </div>
                        <div style="text-align: center; padding: 15px; background: #f8f9fa; border-radius: 10px;">
                            <div style="font-size: 24px; font-weight: bold; color: #ff9800;">${report.averagePrice.toFixed(2)}</div>
                            <div>Precio Promedio</div>
                        </div>
                    </div>
                    
                    <h3 style="margin: 20px 0 10px 0;">Estadísticas por Categoría</h3>
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Categoría</th>
                                <th style="padding: 10px; border: 1px solid #ddd; text-align: center;">Cantidad</th>
                                <th style="padding: 10px; border: 1px solid #ddd; text-align: right;">Precio Promedio</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${categoryStats}
                        </tbody>
                    </table>
                    
                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <button class="btn" onclick="productManager.closeModal()">Cerrar</button>
                        <button class="btn btn-info" onclick="productManager.exportReport()">📊 Exportar Reporte</button>
                    </div>
                `;

                document.getElementById('modalContent').innerHTML = modalContent;
                document.getElementById('productModal').classList.add('show');
            }

            // Función para exportar reporte
            async exportReport() {
                try {
                    const report = await this.generateReport();
                    const csv = this.generateCSVReport(report);
                    
                    const blob = new Blob([csv], { type: 'text/csv' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `reporte_productos_${new Date().toISOString().split('T')[0]}.csv`;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                    
                    this.showToast('Reporte exportado correctamente', 'success');
                } catch (error) {
                    this.showToast('Error al exportar reporte', 'error');
                    console.error('Error exporting report:', error);
                }
            }

            generateCSVReport(report) {
                let csv = 'Reporte de Productos\n\n';
                csv += 'Resumen General\n';
                csv += `Total de Productos,${report.totalProducts}\n`;
                csv += `Valor Total,${report.totalValue.toFixed(2)}\n`;
                csv += `Precio Promedio,${report.averagePrice.toFixed(2)}\n\n`;
                
                csv += 'Estadísticas por Categoría\n';
                csv += 'Categoría,Cantidad,Valor Total,Precio Promedio\n';
                
                Object.entries(report.categories).forEach(([category, stats]) => {
                    csv += `${category},${stats.count},${stats.totalValue.toFixed(2)},${stats.averagePrice.toFixed(2)}\n`;
                });
                
                csv += '\nDetalle de Productos\n';
                csv += 'Nombre,Precio,Categoría,Descripción,Fecha de Creación\n';
                
                this.products.forEach(product => {
                    csv += `"${product.name}",${product.price},"${product.category}","${product.description}","${product.createdAt}"\n`;
                });
                
                return csv;
            }

            // Función para búsqueda avanzada
            async advancedSearch(criteria) {
                return this.products.filter(product => {
                    let matches = true;
                    
                    if (criteria.name) {
                        matches = matches && product.name.toLowerCase().includes(criteria.name.toLowerCase());
                    }
                    
                    if (criteria.category) {
                        matches = matches && product.category.toLowerCase().includes(criteria.category.toLowerCase());
                    }
                    
                    if (criteria.priceMin !== undefined) {
                        matches = matches && product.price >= criteria.priceMin;
                    }
                    
                    if (criteria.priceMax !== undefined) {
                        matches = matches && product.price <= criteria.priceMax;
                    }
                    
                    if (criteria.description) {
                        matches = matches && product.description.toLowerCase().includes(criteria.description.toLowerCase());
                    }
                    
                    return matches;
                });
            }

            // Funciones de ordenamiento
            async sortProducts(field, direction = 'asc') {
                this.products.sort((a, b) => {
                    let valueA = a[field];
                    let valueB = b[field];
                    
                    if (typeof valueA === 'string') {
                        valueA = valueA.toLowerCase();
                        valueB = valueB.toLowerCase();
                    }
                    
                    if (direction === 'asc') {
                        return valueA > valueB ? 1 : -1;
                    } else {
                        return valueA < valueB ? 1 : -1;
                    }
                });
                
                await this.renderProducts();
                this.showToast(`Productos ordenados por ${field}`, 'info');
            }
        }

        // Inicializar la aplicación cuando la página esté lista
        document.addEventListener('DOMContentLoaded', async () => {
            // Esperar un momento para que se carguen todos los estilos
            await new Promise(resolve => setTimeout(resolve, 100));
            
            // Crear instancia del gestor de productos
            window.productManager = new ProductManager();
            
            // Agregar estilos adicionales dinámicamente
            const additionalStyles = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                
                .card.revealed {
                    animation: cardSlideIn 0.8s ease-out forwards;
                }
                
                .validation-error {
                    animation: shake 0.5s ease-in-out;
                }
                
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    25% { transform: translateX(-5px); }
                    75% { transform: translateX(5px); }
                }
                
                .card-highlight {
                    animation: highlight 0.8s ease-in-out;
                }
                
                @keyframes highlight {
                    0% { left: -100%; }
                    100% { left: 100%; }
                }
                
                /* Efectos adicionales para mejor UX */
                .btn:focus {
                    outline: 2px solid rgba(102, 126, 234, 0.5);
                    outline-offset: 2px;
                }
                
                .input-group input:invalid:not(:focus) {
                    border-color: #f44336;
                    animation: shake 0.3s ease-in-out;
                }
                
                .modal {
                    backdrop-filter: blur(5px);
                }
                
                .toast {
                    backdrop-filter: blur(10px);
                }
                
                /* Mejoras de accesibilidad */
                @media (prefers-reduced-motion: reduce) {
                    * {
                        animation-duration: 0.01ms !important;
                        animation-iteration-count: 1 !important;
                        transition-duration: 0.01ms !important;
                    }
                }
                
                /* Efectos hover adicionales */
                .btn::after {
                    content: '';
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    width: 0;
                    height: 0;
                    background: rgba(255, 255, 255, 0.3);
                    border-radius: 50%;
                    transform: translate(-50%, -50%);
                    transition: all 0.4s ease;
                }
                
                .btn:hover::after {
                    width: 300px;
                    height: 300px;
                }
            `;
            
            const styleSheet = document.createElement('style');
            styleSheet.textContent = additionalStyles;
            document.head.appendChild(styleSheet);
            
            // Configurar atajos de teclado globales
            document.addEventListener('keydown', (e) => {
                if (e.ctrlKey && e.shiftKey) {
                    switch (e.key) {
                        case 'R':
                            e.preventDefault();
                            productManager.showReport();
                            break;
                        case 'D':
                            e.preventDefault();
                            productManager.toggleDarkMode();
                            break;
                    }
                }
            });
            
            // Agregar información de atajos de teclado
            const shortcutsInfo = document.createElement('div');
            shortcutsInfo.style.cssText = `
                position: fixed;
                bottom: 10px;
                left: 10px;
                background: rgba(0, 0, 0, 0.8);
                color: white;
                padding: 10px;
                border-radius: 8px;
                font-size: 12px;
                z-index: 1000;
                opacity: 0;
                transition: opacity 0.3s ease;
            `;
            shortcutsInfo.innerHTML = `
                <strong>Atajos:</strong><br>
                Ctrl+S: Exportar | Ctrl+F: Buscar<br>
                Ctrl+N: Nuevo | Ctrl+Shift+R: Reporte<br>
                Ctrl+Shift+D: Modo Oscuro | Esc: Cerrar
            `;
            document.body.appendChild(shortcutsInfo);
            
            // Mostrar info de atajos al presionar F1
            document.addEventListener('keydown', (e) => {
                if (e.key === 'F1') {
                    e.preventDefault();
                    shortcutsInfo.style.opacity = shortcutsInfo.style.opacity === '1' ? '0' : '1';
                }
            });
        });
    </script>
</body>
</html>