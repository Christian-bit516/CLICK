# Mi Proyecto PHP

Este es un proyecto de página web desarrollado en PHP. A continuación se describen los componentes principales del proyecto.

## Estructura del Proyecto

- **public/**: Contiene los archivos accesibles públicamente, incluyendo el archivo de entrada `index.php`, hojas de estilo CSS y archivos JavaScript.
- **src/**: Contiene la lógica de la aplicación, incluyendo configuraciones, controladores, modelos y vistas.
- **includes/**: Contiene funciones utilitarias que pueden ser utilizadas en toda la aplicación.
- **vendor/**: Contiene las dependencias instaladas por Composer.
- **composer.json**: Archivo de configuración para Composer que lista las dependencias requeridas para el proyecto.

## Instalación

1. Clona el repositorio.
2. Ejecuta `composer install` para instalar las dependencias.
3. Configura la base de datos en `src/config/database.php`.
4. Accede a la aplicación a través de `public/index.php`.