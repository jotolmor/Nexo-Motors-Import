# nexomotorsimport 🚗

Landing + Portal de coches de importación con backend en PHP y base de datos MySQL.

Proyecto orientado a:
- Captación de clientes
- Venta de vehículos importados
- Gestión interna de stock (admin)

---

# 🧱 Stack tecnológico

- HTML5 (semántico)
- CSS3 (BEM + Mobile First)
- JavaScript Vanilla
- PHP (API backend)
- MySQL

---

# 📁 Estructura del proyecto

nexomotorsimport/
│
├── index.html # Landing + listado coches
├── coche.html # Página detalle vehículo
├── styles.css # Estilos globales
│
├── js/
│ ├── app.js # Carga y render coches
│ ├── filtros.js # Filtros frontend
│ └── coche-detalle.js # Página individual
│
├── backend/
│ ├── config.php
│ ├── coches-listar.php
│ ├── coche-detalle.php
│ ├── coche-crear.php
│ ├── coche-editar.php
│ ├── coche-eliminar.php
│ └── subir-imagen.php
│
├── admin/
│ ├── login.php
│ ├── logout.php
│ ├── index.php
│ ├── coches.php
│ ├── crear-coche.php
│ └── editar-coche.php
│
├── uploads/
│ └── coches/ # Imágenes subidas
│
├── database/
│ └── database.sql # Estructura MySQL
│
└── README.md


---

# ⚙️ Instalación

## 1. Clonar o copiar proyecto

Colocar en: /htdocs/
o /www/ (según XAMPP, WAMP, etc.)

## 2. Crear base de datos

Importar: database/database.sql

Desde:
- phpMyAdmin
- o consola MySQL

---

## 3. Configurar conexión

Editar: backend/config.php

```php```
$host = 'localhost';
$dbname = 'nexomotorsimport';
$user = 'root';
$password = '';

## 4. Ejecutar proyecto

Abrir en navegador: http://localhost/nexomotorsimport/


# 🔐 Acceso admin

http://localhost/nexomotorsimport/admin/login.php

## Credenciales por defecto:

Usuario: admin
Password: admin123

# ⚠️ IMPORTANTE: Cambiar en producción
