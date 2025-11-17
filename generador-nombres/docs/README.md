# 🎯 Generador de Nombres v2.0

Herramienta profesional para generar nombres auténticos del Ecuador de forma rápida y sencilla.

## 📋 Características

✨ **Generación Inteligente**
- Genera nombres aleatorios basados en la letra inicial seleccionada
- Hasta 5 nombres únicos sin repetición por generación
- Nombres auténticos del Ecuador

💾 **Persistencia Opcional**
- Guarda automáticamente en MySQL (opcional)
- Historial de todos los nombres generados
- Timestamps para rastrear generaciones

🎨 **Interfaz Moderna**
- Diseño responsive y profesional
- Gradientes suaves y animaciones fluidas
- Totalmente funcional en desktop y móvil

🏗️ **Arquitectura Profesional**
- Estructura MVC limpia y organizada
- Configuración centralizada
- Clases singleton para BD y configuración
- Validación robusta de entrada
- Manejo de errores JSON

## 🚀 Inicio Rápido

### 1. Requisitos
- PHP 7.4+
- MySQL 5.7+
- Apache con mod_rewrite
- XAMPP o similar

### 2. Instalación

```bash
# Copiar proyecto a htdocs
cp -r generador-nombres C:\xampp\htdocs\

# Crear base de datos (MySQL)
mysql -u root -p < database/schema.sql
```

### 3. Acceso

```
http://localhost/generador-nombres/
```

## 📁 Estructura del Proyecto

```
generador-nombres/
├── public/                  # Punto de entrada web
│   ├── index.php           # Frontend principal
│   └── api/
│       └── names.php       # Endpoint API REST
├── src/                    # Clases de aplicación
│   ├── Config.php          # Gestor de configuración
│   ├── Database.php        # Gestor de BD (Singleton)
│   └── NameGenerator.php   # Lógica de generación
├── config/
│   └── config.php          # Configuraciones globales
├── database/
│   └── schema.sql          # Script de creación
├── assets/                 # Recursos frontend
│   ├── css/style.css       # Estilos profesionales
│   ├── js/app.js           # Lógica frontend
│   └── img/                # Imágenes
├── docs/
│   └── README.md           # Esta documentación
├── .htaccess               # Configuración Apache
└── tests/                  # Pruebas unitarias (futuro)
```

## 🔧 Configuración

Edita `config/config.php` para personalizar:

```php
'database' => [
    'host' => '127.0.0.1',      // Host MySQL
    'name' => 'name_generator',  // Nombre BD
    'user' => 'root',            // Usuario MySQL
    'password' => '',            // Contraseña
],

'generator' => [
    'max_names_per_request' => 5,  // Máximo de nombres
]
```

## 📡 API REST

### Generar Nombres

**Endpoint:** `POST /generador-nombres/public/api/names.php`

**Request:**
```json
{
  "letter": "A",
  "save": true
}
```

**Response (Éxito):**
```json
{
  "success": true,
  "count": 3,
  "results": [
    {"name": "Alberto", "saved": true},
    {"name": "Alejandro", "saved": true},
    {"name": "Ana", "saved": true}
  ]
}
```

**Response (Error):**
```json
{
  "success": false,
  "error": "Por favor, proporciona una letra válida (A-Z)."
}
```

## 🎯 Funcionalidades

### Generación de Nombres
- Selecciona una letra (A-Z)
- Recibirás hasta 5 nombres únicos que comienzan con esa letra
- Los nombres son auténticos del Ecuador

### Guardado en BD
- Checkbox para activar/desactivar guardado automático
- Los nombres se persisten en la tabla `generated_names`
- Cada generación registra timestamp

### Validaciones
- Solo acepta letras A-Z
- No genera duplicados en una misma solicitud
- Valida entrada en frontend y backend

## 🗄️ Base de Datos

### Tabla: `generated_names`

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT UNSIGNED AUTO_INCREMENT | ID único |
| name | VARCHAR(255) | Nombre generado |
| created_at | TIMESTAMP | Fecha/hora creación |

```sql
SELECT * FROM generated_names 
ORDER BY created_at DESC 
LIMIT 10;
```

## 🛠️ Desarrollo

### Agregar más nombres
Edita `src/NameGenerator.php` y actualiza el array `$names`:

```php
'A' => ['Ana', 'Andrés', 'Alejandro', ...],
```

### Personalizar estilos
Edita `assets/css/style.css` para cambiar colores, fuentes, etc.

### Modificar lógica frontend
Edita `assets/js/app.js` para cambiar comportamiento del cliente.

## 🐛 Troubleshooting

### Error: "Error de conexión a BD"
- Verifica que MySQL esté corriendo
- Comprueba credenciales en `config/config.php`
- La BD se crea automáticamente en primer acceso

### Error 404 al enviar formulario
- Verifica que `public/api/names.php` exista
- Comprueba permisos de archivo
- Revisa consola del navegador (F12)

### Nombres no se guardan
- Verifica que el checkbox esté marcado
- Revisa permisos de escritura en MySQL
- Comprueba la tabla `generated_names`

## 📊 Mejoras Futuras

- [ ] Exportar a CSV/Excel
- [ ] Dashboard administrativo
- [ ] Autenticación de usuarios
- [ ] API completa (GET, DELETE)
- [ ] Filtros avanzados (género, región)
- [ ] Búsqueda de histórico
- [ ] Estadísticas de generaciones
- [ ] Tests unitarios e integración

## 📝 Licencia

Proyecto educativo y profesional. Uso libre.

## 👨‍💻 Autor

Generador de Nombres v2.0 - Desarrollado con propósitos educativos y profesionales.

---

**¿Necesitas ayuda?** Revisa los comentarios en el código o consulta la documentación de PHP/MySQL.
