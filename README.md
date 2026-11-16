# Sistema de Control de Préstamos de Equipo Tecnológico
Proyecto integrador para la asignatura *Taller de Base de Datos*
# Modelo de Datos (Estructura DDL)
La base de datos `prestamos_tecnologicos` está compuesta por 5 tablas relacionales con integridad referencial (`InnoDB`):
1. **`usuarios_sistema`**: Almacena al personal del departamento que opera la plataforma web, diferenciando su nivel de acceso mediante el campo `rol` (`admin` o `consulta`).
2. **`solicitantes`**: Registra a los empleados o docentes de la institución que solicitan préstamos, identificados por su `num_empleado`, nombre completo y departamento.
3. **`categorias`**: Clasifica el inventario (laptops, proyectores, kits de electrónica, herramientas de diagnóstico, adaptadores, etc.).
4. **`equipos`**: Controla cada artículo físico de manera individual mediante su `codigo_inventario` único, marca/modelo, categoría (`FK`) y su condición operativa (`disponible`, `prestado`, `mantenimiento`, `baja`).
5. **`prestamos`**: Registra cada operación vinculando el equipo (`FK`), el solicitante (`FK`) y el usuario que realizó la entrega (`FK`), además de las fechas de préstamo, devolución prevista, devolución real y estado en que regresó el equipo.
