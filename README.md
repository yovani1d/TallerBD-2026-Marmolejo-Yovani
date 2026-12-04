# Sistema de Control de Préstamos de Equipo Tecnológico
Proyecto integrador para la asignatura *Taller de Base de Datos*
# Modelo de Datos (Estructura DDL)
La base de datos `prestamos_tecnologicos` está compuesta por 5 tablas relacionales con integridad referencial (`InnoDB`):
1. **`usuarios_sistema`**: Almacena al personal del departamento que opera la plataforma web, diferenciando su nivel de acceso mediante el campo `rol` (`admin` o `consulta`).
2. **`solicitantes`**: Registra a los empleados o docentes de la institución que solicitan préstamos, identificados por su `num_empleado`, nombre completo y departamento.
3. **`categorias`**: Clasifica el inventario (laptops, proyectores, kits de electrónica, herramientas de diagnóstico, adaptadores, etc.).
4. **`equipos`**: Controla cada artículo físico de manera individual mediante su `codigo_inventario` único, marca/modelo, categoría (`FK`) y su condición operativa (`disponible`, `prestado`, `mantenimiento`, `baja`).
5. **`prestamos`**: Registra cada operación vinculando el equipo (`FK`), el solicitante (`FK`) y el usuario que realizó la entrega (`FK`), además de las fechas de préstamo, devolución prevista, devolución real y estado en que regresó el equipo.


# Sistema de Control de Préstamos de Equipo Tecnológico

Aplicación web desarrollada en **PHP 8** y **MariaDB** desplegada sobre servidor **Debian 13 (Apache2)** para el control de inventario, solicitantes, asignación de préstamos y devoluciones de equipo tecnológico.

---

## 1. Requisitos del Entorno
* **Sistema Operativo Servidor:** Debian 13 (64 bits)
* **Servidor Web:** Apache 2.4 con soporte PHP 8.4 (`php-mysql`, `pdo_mysql`)
* **Gestor de Base de Datos:** MariaDB 11.8
* **Servicio de Transferencia:** Servidor FTP activo apuntando al directorio raíz de la aplicación (`/var/www/app-inventario/`)

---

## 2. Estructura del Proyecto
```text
proyecto_php/
├── README.md           # Manual de instalación y uso
├── base_datos.sql      # Script DDL (tablas, llaves primarias/foráneas) y datos iniciales
├── conexion.php        # Configuración de conexión PDO a MariaDB
├── index.php           # Inicio de sesión y validación de credenciales
├── dashboard.php       # Panel principal con métricas en tiempo real
├── equipos.php         # CRUD de equipos (INSERT, SELECT con INNER JOIN, UPDATE, DELETE)
├── solicitantes.php    # CRUD de solicitantes y control de estatus activo/inactivo
├── prestamos.php       # Registro de préstamos y devoluciones con transacciones SQL
├── consultas.php       # Reportes relacionales (INNER JOIN de 5 tablas y LEFT JOIN + GROUP BY)
├── logout.php          # Cierre de sesión seguro
└── css/
    └── estilos.css     # Hojas de estilo de la interfaz
