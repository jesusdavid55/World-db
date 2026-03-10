# Documentación Técnica - Explorador de Población Mundial

Este proyecto es una aplicación web sencilla desarrollada para Sofía Restrepo, diseñada para explorar datos demográficos de países y ciudades utilizando la base de datos `world`.

## 1. Arquitectura del Proyecto
La aplicación sigue el **patrón de diseño MVC (Modelo-Vista-Controlador)** utilizando PHP puro (PHP 8.x):
- **Config:** Carpeta `config/` que contiene la configuración y conexión centralizada (PDO) a la base de datos.
- **Modelos:** Carpeta `models/` que gestiona los accesos a datos (`CityModel` para las reglas de escala de población y `CountryModel` para listar países).
- **Controlador:** Carpeta `controllers/` (`CityController`) que atiende la solicitud, prepara la data y la inyecta.
- **Vista:** Carpeta `views/` donde se ubica la interfaz en HTML5 y CSS3 responsivo.
- **Frontend:** HTML/CSS puro sin dependencias externas pesadas.
- **Base de Datos:** MariaDB/MySQL (XAMPP).

## 2. Estructura de la Base de Datos
La aplicación utiliza la tabla `City` y `Country` de la base de datos `world.sql`.

### Tablas Principales:
- `Country`: Almacena información de los países (Código de 3 letras, nombre, continente, etc.).
- `City`: Almacena información de las ciudades (Nombre, código de país relacionado, población).

## 3. Funcionalidades
1. **Selector de Países:** Carga dinámicamente los países desde la base de datos en orden alfabético.
2. **Filtrado Exclusivo y Top 10:** Al seleccionar un país, el sistema despliega dos secciones clave:
   - El Top 10 de ciudades con MAYOR población.
   - El Top 10 de ciudades con MENOR población.
3. **Diseño Responsivo:** Adaptado visualmente (sistema Grids y Cards) para facilitar el acceso a la ingeniera Sofía Restrepo desde su PC personal, Tablet y Teléfono inteligente.

## 4. Requisitos de Instalación
1. Instalar **XAMPP**.
2. Clonar/Copiar el contenido en la carpeta `htdocs/world-db`.
3. Importar el archivo `world.sql` en PHPMyAdmin.
4. Acceder vía `http://localhost/world-db/index.php`.

---
Desarrollado por Jesus David Fernandez Muñoz
