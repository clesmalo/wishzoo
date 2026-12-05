# WishZoo

Una familia, ocho criaturas y muchísimas razones para consentirnos.

WishZoo es una aplicación privada para compartir listas de deseos y apartar regalos sin revelar la sorpresa. La interfaz está en español de México y los precios se muestran en MXN.

- Cada persona administra su lista y puede apartar regalos de las demás.
- Las listas ajenas identifican quién apartó cada regalo. La consulta de la lista propia omite las reservas en el servidor.
- **Mis regalos** muestra los apartados de la sesión, las personas que los recibirán y el total estimado.
- Los perfiles se activan por invitación. Las fotos se guardan en un directorio privado y se sirven a través de rutas autenticadas.

## Desarrollo local

Requisitos: PHP 8.4 con las extensiones de Laravel, Composer 2 y Node.js 22.12 o posterior. Para las pruebas locales, habilita SQLite y GD en PHP.

```sh
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate
npm ci
npm run build
php artisan serve
```

Para trabajar con recarga de Vite, ejecuta `npm run dev` en otra terminal. Para probar permisos, invitaciones, apartados y fotos, ejecuta `php artisan test`.

## Perfiles e invitaciones

Desde la raíz del proyecto, ejecuta este comando por cada perfil que quieras provisionar. El alias del ejemplo se puede reemplazar por cualquier usuario nuevo.

```sh
php artisan wishzoo:invite ejemplo
```

El comando pide nombre visible, emoji y color si el perfil es nuevo. Comparte por un canal privado la URL de activación, el usuario y el código. El código vence en 48 horas y se consume al establecer la contraseña. Para recuperar el acceso de un perfil existente, ejecuta el mismo comando con su usuario. Al canjear el nuevo código, se cierran las sesiones anteriores si el entorno usa las sesiones en base de datos configuradas en el ejemplo.

## Despliegue en DreamHost Shared

1. Configura un subdominio con HTTPS, PHP 8.4 y acceso SSH. Crea una base MySQL y conserva el hostname que muestra el panel.
2. Clona este repo en la cuenta SSH y asigna el subdirectorio `public/` del proyecto como directorio web del subdominio. Usa la misma versión de PHP para el sitio y para Composer y Artisan en SSH. En DreamHost, el binario CLI de PHP 8.4 es `/usr/local/php84/bin/php`.
3. Instala dependencias de PHP con `composer install --no-dev --optimize-autoloader`. Ejecuta `npm ci` y `npm run build` en una máquina con Node compatible y copia `public/build/` al servidor. El frontend desplegado se sirve como archivos estáticos.
4. Crea `.env` a partir de `.env.example` dentro de la raíz del proyecto. Ajusta `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` al subdominio HTTPS, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT=3306`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `SESSION_DRIVER=database` y `SESSION_SECURE_COOKIE=true`. Genera una clave con `php artisan key:generate` una sola vez y consérvala para instalaciones existentes.
5. Verifica que PHP pueda escribir en `storage/` y `bootstrap/cache/`. Ejecuta `php artisan migrate --force` y `php artisan optimize`. Genera una invitación por perfil.
6. Abre el subdominio en una ventana privada y verifica que redirija a la pantalla de acceso. Después de activar dos perfiles, prueba un apartado, una foto y el total en **Mis regalos**. Incluye la base de datos y `storage/app/private/` en los respaldos.

Configura los nombres y las invitaciones directamente en el servidor. El repositorio contiene el código y la estructura de la base. Los perfiles, fotos y credenciales se guardan en cada instalación.
