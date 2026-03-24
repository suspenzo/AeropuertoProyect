# Nombre de tu Proyecto Aeropuerto Proyect
 Un sistema desarrollado en Laravel para llevar el control de de vuelos aviones y pasajeros de un Aeropuerto.

## 🛠️ Instrucciones de Instalación

Sigue estos pasos para poder ejecutar este proyecto en tu computadora local:

1. **Clonar el repositorio:**
   Abre tu terminal y ejecuta:
   `git clone [AQUÍ_PEGA_EL_LINK_DE_TU_REPOSITORIO_DE_GITHUB]`

2. **Instalar las dependencias de PHP:**
   `composer install`

3. **Instalar las dependencias de Node/JavaScript:**
   `npm install`
   `npm run build`

4. **Configurar el entorno:**
   - Haz una copia del archivo `.env.example` y renómbralo a `.env`.
   - Abre el archivo `.env` y configura tus credenciales de base de datos (DB_DATABASE, DB_USERNAME, DB_PASSWORD).

5. **Generar la clave de la aplicación:**
   `php artisan key:generate`

6. **Ejecutar las migraciones:**
   Para crear las tablas en la base de datos, ejecuta:
   `php artisan migrate`

7. **Iniciar el servidor local:**
   `php artisan serve`