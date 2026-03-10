# Documentación Técnica - Explorador de Población Mundial

Este proyecto es una aplicación web sencilla desarrollada para Sofía Restrepo, diseñada para explorar datos demográficos de países y ciudades utilizando la base de datos `world`.

## 1. Arquitectura del Proyecto
La aplicación sigue una arquitectura monolítica simple basada en PHP:
- **Frontend:** HTML5, CSS3 (embebido en PHP para portabilidad).
- **Backend:** PHP 8.x utilizando la extensión PDO (PHP Data Objects) para acceso seguro a datos.
- **Base de Datos:** MariaDB/MySQL (XAMPP).

## 2. Estructura de la Base de Datos
La aplicación utiliza la tabla `City` y `Country` de la base de datos `world.sql`.

### Tablas Principales:
- `Country`: Almacena información de los países (Código de 3 letras, nombre, continente, etc.).
- `City`: Almacena información de las ciudades (Nombre, código de país relacionado, población).

## 3. Funcionalidades
1. **Selector de Países:** Carga dinámicamente los países desde la base de datos en orden alfabético.
2. **Filtrado por País:** Al seleccionar un país, el sistema recupera todas las ciudades asociadas.
3. **Análisis de Población:** Las ciudades se presentan ordenadas de mayor a menor población, facilitando la identificación de los núcleos urbanos más densos.
4. **Diseño Responsivo:** Adaptado para dispositivos móviles, tablets y computadoras de escritorio.

## 4. Requisitos de Instalación
1. Instalar **XAMPP**.
2. Clonar/Copiar el contenido en la carpeta `htdocs/world-db`.
3. Importar el archivo `world.sql` en PHPMyAdmin.
4. Acceder vía `http://localhost/world-db/index.php`.

---
Desarrollado con ❤️ para Sofía Restrepo.
