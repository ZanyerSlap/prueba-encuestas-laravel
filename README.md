# Prueba Práctica

Pequeña aplicación web desarrollada con **Laravel** para registrar la opinión de clientes sobre un servicio y consultar las reseñas guardadas.

El proyecto sigue una estructura **MVC (Modelo - Vista - Controlador)** con validaciones tanto en el backend como en el frontend.

---

## Funcionalidades

- **Formulario de registro** con los campos:
  - Nombre (obligatorio, máximo 255 caracteres).
  - Correo electrónico (obligatorio, formato válido y máximo 255 caracteres).
  - Calificación de 1 a 5 estrellas (valor por defecto: 5).
  - Comentarios (opcional, máximo 500 caracteres).
- **Validación en backend** con mensajes de error claros junto a cada campo, conservando lo que el usuario ya había escrito.
- **Validación en frontend** con modal e indicadores visuales.
- **Modal de confirmación** al guardar correctamente la reseña.
- **Listado de reseñas** ordenado de la más reciente a la más antigua, con los campos ya mencionados.
- **Navegación** entre el formulario y el listado.

---

## Tecnologías usadas y versiones

- **PHP:** 8.2+ (ejecutado con XAMPP en Windows)
- **Laravel Framework:** 12.77.0
- **Composer:** 2.x
- **Base de datos:** SQLite 3 (archivo local `database/database.sqlite`)
- **Frontend:** Blade (plantillas de Laravel), HTML5, Tailwind CSS (vía CDN), JavaScript vanilla
- **Control de versiones:** Git y GitHub

---


## Pasos para instalar y ejecutar desde cero

### Requisitos previos

- PHP 8.2 o superior con las extensiones `zip`, `openssl`, `mbstring`, `pdo_sqlite` y `fileinfo` habilitadas.
- Composer instalado.
- Git instalado (opcional para clonar).


## Ejecución paso a paso

Sigue estos pasos en orden desde la terminal. Cada comando incluye una breve explicación de lo que hace.

> **NOTA:** si usas Git Bash, Linux o macOS, donde se indica `copy` usa `cp`, y donde se indica `type nul >` usa `touch`.

### Paso 1: Clonar el repositorio

Descarga el proyecto y entra a la carpeta:

```bash
git clone https://github.com/ZanyerSlap/prueba-encuestas-laravel.git
cd prueba-encuestas-laravel
```

### Paso 2: Instalar dependencias de PHP

Instala todos los paquetes necesarios definidos en `composer.json`:

```bash
composer install
```

> Esto crea la carpeta `vendor/` con Laravel y sus dependencias.

### Paso 3: Configurar el archivo de entorno

Copia el archivo de ejemplo para crear tu configuración local:

```cmd
copy .env.example .env
```

Genera la clave de seguridad de la aplicación:

```bash
php artisan key:generate
```

Verifica que tu `.env` tenga la conexión a SQLite:

```env
DB_CONNECTION=sqlite
```

> El archivo `.env` es local.

### Paso 4: Crear la base de datos SQLite

Crea el archivo vacío donde se guardará la base de datos:

```cmd
type nul > database\database.sqlite
```

> En Git Bash / Linux / macOS usa: `touch database/database.sqlite`

### Paso 5: Ejecutar las migraciones

Crea las tablas definidas en las migraciones, incluida `encuestas_satisfaccion`:

```bash
php artisan migrate
```

> Si todo sale bien verás `DONE` en la consola. La tabla se crea dentro de `database/database.sqlite`.

### Paso 6: Levantar el servidor local

Inicia el servidor de desarrollo de Laravel:

```bash
php artisan serve
```

Abre en tu navegador:

```text
http://127.0.0.1:8000
```

> Deja esa terminal abierta mientras usas la aplicación y para detener el servidor presiona `Ctrl + C`.

---

## Capturas de pantalla

### Formulario de registro

![Formulario de registro](app/docs/formulario.png)

### Errores al enviar datos

![Posibles errores de registro](app/docs/error-datos.png)

### Confirmación al guardar

![Modal de confirmación](app/docs/confirmacion.png)

### Listado de reseñas

![Listado de reseñas](app/docs/listado.png)

---

## Mis notas <3

### ¿En qué archivos o carpetas están el Modelo, la Vista y el Controlador de tu proyecto?

- **Modelo:** `app/Models/EncuestaSatisfaccion.php`. Indica que la tabla se llama `encuestas_satisfaccion` mediante `protected $table` y define los campos asignables en `$fillable`.
- **Vistas:** `resources/views/encuestas/create.blade.php` (formulario) y `resources/views/encuestas/index.blade.php` (listado). Son plantillas Blade que muestran la interfaz, los errores de validación y la confirmación.
- **Controlador:** `app/Http/Controllers/EncuestaSatisfaccionController.php`. Recibe las peticiones, valida los datos en el backend con `$request->validate()`, guarda o consulta usando el modelo y devuelve las vistas.
- **Rutas:** `routes/web.php`, donde conecto cada URL con su método del controlador.
- **Migración:** `database/migrations/..._create_encuestas_satisfaccion_table.php`, que define las columnas de la tabla.

### ¿Por qué es importante validar en el backend aunque ya se valide en el frontend?

La validación en el frontend mejora la experiencia del usuario porque da retroalimentación inmediata, pero no es confiable como medida de seguridad, ya que se ejecuta en el navegador y el usuario puede saltarla fácilmente.
Por eso la validación en el backend es obligatoria, es la única capa que yo controlo y la última defensa antes de guardar datos. Laravel valida con $request->validate() en el controlador, asegurando que el nombre y el correo cumplan los límites, que el correo tenga formato válido, que la calificación esté entre 1 y 5 y que los comentarios no superen los 500 caracteres. Así se protege la integridad de la base de datos y las reglas de negocio quedan centralizadas para cualquier cliente que use la aplicación.

### ¿Qué parte te costó más trabajo y cómo la resolviste?

La configuración inicial del entorno en Windows debido a que PHP no se reconocía en la terminal y Composer falló porque faltaba la extensión `zip`. Lo resolví agregando `C:\xampp\php` al `PATH`, activando las extensiones necesarias en `C:\xampp\php\php.ini` y reiniciando la terminal. También configuré un token de acceso personal para poder hacer `git push` a GitHub. En la interfaz, corregí el desbordamiento de textos largos en el listado y reemplacé las alertas nativas del navegador por un modal de validación propio.

### ¿Qué herramientas de IA usaste y para qué?

Usé un asistente de IA para:
- Diagnosticar y resolver los errores iniciales de PHP, Composer y la extensión `zip`.
- Guiarme en la configuración de Git y GitHub (token de acceso personal).
- Revisar la estructura MVC y las reglas de validación en el backend.
- Sugerir mejoras de diseño con Tailwind CSS.
- Apoyarme en la redacción y revisión de este README.

Todas las decisiones, pruebas y ajustes finales fueron verificados manualmente en el proyecto por mi persona c:

---

## Verificación rápida (solo por si necesitas)

Comandos útiles para confirmar que todo está funcionando:

```bash
php artisan --version
php artisan migrate:status
php artisan route:list
php artisan db:table encuestas_satisfaccion
```
## Decisiones que tomé

Durante la prueba me topé con varios detalles que no estaban del todo definidos o que chocaban entre sí. Aquí explico cómo los interpreté y por qué los resolví así:

### 1. Base de datos 
Una de mis dudas principales fue si la base de datos debía estar publicada en internet o si ustedes esperaban entrar y ver los registros que yo hubiera dejado cargados desde mi computadora. El documento no especifica si la app debe estar desplegada ni menciona datos de prueba iniciales.

**Qué hice:** configuré **SQLite local** (`database/database.sqlite`) y no dejé datos precargados (seeders).  
**Por qué:** el requerimiento pide que se incluya la forma de crear la base de datos y que sea fácil de instalar. Con SQLite, cualquiera clona el repo, corre las migraciones y la base queda lista en segundos sin instalar MySQL ni configurar usuarios. Si ustedes necesitaran ver registros previos, bastaría con agregar un seeder y ejecutar `php artisan db:seed`, pero no lo incluí porque no se pedía y prefiero que la app se pruebe desde cero.

### 2. Autenticación y reseñas
El documento no menciona autenticación ni si un mismo correo puede enviar varias reseñas.

**Qué hice:** dejé la aplicación **pública (sin login)** y permití que un mismo correo registre varias opiniones.  
**Por qué:** se trata de una encuesta de satisfacción, no de un sistema de cuentas. Si un cliente califica el servicio dos veces en momentos distintos, tiene sentido que pueda hacerlo; bloquearlo no estaba en los requisitos y complicaría las pruebas.

