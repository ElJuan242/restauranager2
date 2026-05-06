# 🍽️ RestauManager — Sistema de Gestión de Restaurante
### Desarrollado con Laravel 12

---

## 📋 Descripción

RestauManager es un sistema web de gestión para restaurantes que permite administrar el **inventario de productos** y las **reservas de clientes**, con autenticación segura y una interfaz moderna y responsiva.

---

## ✅ Funcionalidades

| Módulo       | Funciones disponibles |
|---|---|
| **Autenticación** | Login seguro, logout, recordar sesión |
| **Panel Principal** | Estadísticas, alertas stock bajo, próximas reservas |
| **Inventario** | Listar, crear, editar, eliminar, filtrar por categoría/stock |
| **Reservas** | Registrar, consultar, editar, cambiar estado, eliminar |

---

## 🚀 Instalación paso a paso

### Requisitos previos
- PHP 8.2 o superior
- Composer
- MySQL (XAMPP, Laragon, etc.)
- Navegador web moderno

---

### 1. Clonar / descomprimir el proyecto

Coloca la carpeta `restauranager` dentro de tu directorio de proyectos (ej: `C:/xampp/htdocs/` o tu carpeta de preferencia).

---

### 2. Instalar dependencias PHP

```bash
cd restauranager
composer install
```

---

### 3. Configurar el archivo de entorno

```bash
cp .env.example .env
php artisan key:generate
```

Luego edita el archivo `.env` y configura tu base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restauranager
DB_USERNAME=root
DB_PASSWORD=          # deja vacío si no tienes contraseña en XAMPP
```

---

### 4. Crear la base de datos

Abre **phpMyAdmin** (o tu cliente MySQL) y crea una base de datos llamada:
```
restauranager
```

---

### 5. Ejecutar migraciones y datos de ejemplo

```bash
php artisan migrate --seed
```

Este comando creará todas las tablas y cargará datos de ejemplo, incluyendo:
- **2 usuarios** (administrador y mesero)
- **15 productos** en el inventario
- **5 reservas** de ejemplo

---

### 6. Iniciar el servidor de desarrollo

```bash
php artisan serve
```

Accede en tu navegador a: **http://localhost:8000**

---

## 🔐 Credenciales de acceso

| Rol | Email | Contraseña |
|---|---|---|
| Administrador | `admin@restauranager.com` | `admin123` |
| Mesero | `mesero@restauranager.com` | `mesero123` |

---

## 🗂️ Estructura del proyecto

```
restauranager/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php        # Login / Logout
│   │   ├── DashboardController.php   # Panel principal
│   │   ├── InventoryController.php   # CRUD Inventario
│   │   └── ReservationController.php # CRUD Reservas
│   └── Models/
│       ├── User.php
│       ├── Inventory.php
│       └── Reservation.php
├── database/
│   ├── migrations/                   # Estructura de tablas
│   └── seeders/DatabaseSeeder.php    # Datos de ejemplo
├── resources/views/
│   ├── layouts/app.blade.php         # Layout principal
│   ├── auth/login.blade.php          # Pantalla de login
│   ├── dashboard/index.blade.php     # Panel principal
│   ├── inventory/                    # Vistas inventario
│   └── reservations/                 # Vistas reservas
├── routes/web.php                    # Definición de rutas
├── bootstrap/app.php                 # Bootstrap Laravel 12
└── .env.example                      # Configuración de entorno
```

---

## 🗄️ Esquema de Base de Datos

### Tabla `users`
| Campo | Tipo | Descripción |
|---|---|---|
| id | BIGINT | Clave primaria |
| name | VARCHAR(255) | Nombre del usuario |
| email | VARCHAR(255) | Correo (único) |
| password | VARCHAR(255) | Contraseña hasheada |
| role | ENUM(admin, user) | Rol del usuario |
| active | BOOLEAN | Estado activo |

### Tabla `inventory`
| Campo | Tipo | Descripción |
|---|---|---|
| id | BIGINT | Clave primaria |
| name | VARCHAR(100) | Nombre del producto |
| description | TEXT | Descripción opcional |
| category | VARCHAR(50) | Categoría |
| quantity | DECIMAL(10,2) | Cantidad en stock |
| unit | VARCHAR(30) | Unidad de medida |
| price | DECIMAL(10,2) | Precio unitario |
| min_stock | DECIMAL(10,2) | Stock mínimo alerta |

### Tabla `reservations`
| Campo | Tipo | Descripción |
|---|---|---|
| id | BIGINT | Clave primaria |
| client_name | VARCHAR(100) | Nombre del cliente |
| client_phone | VARCHAR(20) | Teléfono |
| client_email | VARCHAR(100) | Correo |
| reservation_date | DATETIME | Fecha y hora |
| people_count | TINYINT | N° de personas |
| table_number | VARCHAR(10) | Número de mesa |
| status | ENUM | pending/confirmed/cancelled/completed |
| notes | TEXT | Notas adicionales |

---

## 🛠️ Tecnologías utilizadas

- **Backend**: PHP 8.2 + Laravel 12
- **Base de datos**: MySQL
- **Frontend**: Blade Templates + Bootstrap 5.3
- **Iconos**: Bootstrap Icons
- **Tipografía**: Playfair Display + DM Sans (Google Fonts)

---

## 📌 Rutas disponibles

```
GET    /login               → Formulario de login
POST   /login               → Procesar login
POST   /logout              → Cerrar sesión

GET    /dashboard           → Panel principal

GET    /inventory           → Listado inventario
GET    /inventory/create    → Formulario nuevo producto
POST   /inventory           → Guardar producto
GET    /inventory/{id}      → Ver detalle
GET    /inventory/{id}/edit → Formulario edición
PUT    /inventory/{id}      → Actualizar producto
DELETE /inventory/{id}      → Eliminar producto

GET    /reservations           → Listado reservas
GET    /reservations/create    → Formulario nueva reserva
POST   /reservations           → Guardar reserva
GET    /reservations/{id}      → Ver detalle
GET    /reservations/{id}/edit → Formulario edición
PUT    /reservations/{id}      → Actualizar reserva
DELETE /reservations/{id}      → Eliminar reserva
PATCH  /reservations/{id}/status → Cambiar estado
```

---

*RestauManager — Sistema académico desarrollado con Laravel 12*
