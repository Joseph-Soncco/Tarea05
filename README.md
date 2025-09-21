# Buscador de Superhéroes

Sistema simple de búsqueda de superhéroes desarrollado con CodeIgniter 4, que permite buscar héroes por nombre y generar PDFs con sus poderes.

## Tecnologías utilizadas

- **PHP 7.4+**
- **MySQL 5.7+**
- **CodeIgniter 4**
- **Bootstrap 5**
- **HTML2PDF.js**
- **AJAX**

## Características principales

- Búsqueda de superhéroes por nombre
- Visualización de información, atributos y poderes
- Generación de PDF con la lista de poderes
- Diseño responsive

## Instalación
```bash
   composer install
```

### 1. Base de datos

1. Crear base de datos:
   ```sql
   CREATE DATABASE superhero;
   ```
2. Ejecutar scripts SQL en orden:
-  **app/Database/01_reference_data.sql**
-  **app/Database/02_hero_attribute.sql**
-  **app/Database/03_hero_power.sql**

## Configuración de CodeIgniter
1. Importante: Renombrar el archivo env a .env
2. Configurar la conexión a la base de datos en el archivo .env

## Uso
1. Acceder a la aplicación: http://localhost/superheroes/hero
2. Escribir al menos 3 letras del nombre del superhéroe
3. Hacer clic en "Buscar"
4. Ver resultados con información completa
5. Hacer clic en "Descargar PDF" para obtener un PDF con los poderes