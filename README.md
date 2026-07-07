📦 TechStore - Sistema de Gestión de Productos Informáticos
Sistema web completo para la gestión de inventario de productos tecnológicos, desarrollado con PHP, MySQL, HTML, CSS y Bootstrap. Permite realizar operaciones CRUD (Crear, Leer, Actualizar, Eliminar) de manera sencilla e intuitiva.

📋 Tabla de Contenidos
Características

Tecnologías Utilizadas

Estructura del Proyecto

Requisitos Previos

Instalación y Configuración

Base de Datos

Funcionalidades

Capturas de Pantalla

Autor

✨ Características
✅ Registro de productos con nombre, descripción, precio y cantidad

🔍 Consulta de productos por código

✏️ Actualización de precios de productos existentes

🗑️ Eliminación de productos con confirmación en dos pasos

📋 Listado completo de todos los productos registrados

📊 Indicador visual de stock (alto, medio, bajo)

🔄 Incremento de stock al registrar un producto existente

🎨 Diseño responsive con Bootstrap

🖼️ Slider de fondo con imágenes dinámicas

🛠️ Tecnologías Utilizadas
Frontend
HTML5

CSS3 (Personalizado)

Bootstrap 5.3

Bootstrap Icons

JavaScript (Slider y validaciones)

Backend
PHP 7.4+ (con consultas preparadas)

MySQL (Base de datos)

Servidor
Apache (recomendado) / XAMPP / WAMP / MAMP

📁 Estructura del Proyecto
text
TechStore/
├── index.html                     # Página principal
├── formularios/
│   ├── registro.html              # Formulario de registro
│   ├── consultar.html             # Formulario de consulta
│   ├── actualizar.html            # Formulario de actualización
│   └── bajaproducto.html          # Formulario de baja
├── php/
│   ├── insertarProducto.php       # Lógica de inserción/edición
│   ├── consultarPrecio.php        # Lógica de consulta
│   ├── actualizarPrecio.php       # Lógica de actualización
│   └── bajaProducto.php           # Lógica de eliminación
├── bd/
│   ├── conexion.php               # Configuración de conexión
│   └── variables.php              # Variables de conexión
├── css/
│   └── style.css                  # Estilos personalizados
├── js/
│   └── script.js                  # JavaScript del slider
└── img/                           # Imágenes del slider
    ├── 1.jpg
    ├── 2.jpg
    ├── 3.jpg
    ├── 4.jpg
    ├── 5.jpg
    ├── A1.jpg
    ├── A2.jpg
    ├── A3.jpg
    └── A4.jpg
