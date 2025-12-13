# CRUD de Artículos con Laravel (Prácticas 4–10)

Este proyecto corresponde a la materia de Desarrollo web Fullstack.
Durante varias actividades se ha desarrollado una aplicación web donde los usuarios pueden registrarse, iniciar sesión y gestionar sus propios artículos.
El proyecto se ha ido construyendo paso a paso siguiendo las prácticas 1 a 10 propuestas en clase.

## 🧰 Tecnologías utilizadas

- **Laravel**
- **Laravel Breeze** (autenticación)
- **Blade** (vistas)
- **Eloquent ORM**
- **MySQL / MariaDB**
- **Tailwind CSS** (Breeze)
- **Git y GitHub**

## 1. Para clonar el repositorio 
git clone https://github.com/TU_USUARIO/TU_REPOSITORIO.git
cd TU_REPOSITORIO
## 2. Instalar dependencias de PHP
composer install
## 3. Instalar dependencias de frontend
npm install
## 4. Configurar el archivo .env
Copiar el archivo de ejemplo y configurar la base de datos: cp .env.example .env
Generar la clave de la aplicación: php artisan key:generate
## 5. Ejecutar migraciones
php artisan migrate
## 6. Arrancar la aplicación
Abrir dos terminales:
Terminal 1 (backend): php artisan serve
Terminal 2 (frontend): npm run dev
La aplicación estará disponible en: http://localhost:8000


# ✍️ Blog Sencillo con Laravel

Este proyecto es una aplicación web de blog simple construida con el framework **Laravel**.

---

## 🔐 Autenticación y Autorización

La aplicación utiliza **Laravel Breeze** para gestionar las funcionalidades de autenticación básicas.

### Usuarios No Autenticados (Invitados)
* Pueden ver el **listado de todos los artículos**.
* Pueden ver el **detalle de un artículo** específico.
* Tienen acceso a las rutas de **Inicio de sesión (Login)** y **Registro**.

### Usuarios Autenticados
* Pueden **crear nuevos artículos**.
* Pueden **editar y borrar solo sus propios artículos**.
* Acceden directamente al **listado de sus artículos** tras el inicio de sesión.

---

## 📚 Funcionalidades Principales

* **Listado de artículos** (general y por usuario).
* **Vista de detalle** de cada artículo.
* **Alta de nuevos artículos** (Create).
* **Edición de artículos** (Update - solo del usuario autenticado).
* **Borrado de artículos** (Delete) con confirmación.
* **Asociación de artículos a usuarios** (Relación 1:N).
* **Mensajes de _feedback_** al usuario (sesiones flash).
* **Layout maestro** reutilizado en todas las vistas (`@extends`, `@section`).

---

## 🧪 Prácticas Realizadas (Bitácora de Desarrollo)

Se realizaron 10 actividades clave para construir la aplicación paso a paso:

### Actividad 1: Preparación del entorno
* **Objetivo:** Familiarizarse con la estructura de Laravel y preparar la aplicación.
* **Tareas:** Instalación de Laravel, configuración del archivo `.env`, ejecución del servidor, migraciones iniciales y exploración de la estructura del proyecto.
* **Resultado:** Instalación limpia de Laravel funcionando correctamente.

### Actividad 2: Primer “Hola Mundo”
* **Objetivo:** Crear rutas, controladores y vistas básicas.
* **Tareas:** Creación de rutas básicas en `routes/web.php`, creación del controlador `HolaController`, uso de parámetros en la URL y creación de vistas Blade simples.
* **Resultado:** Primer controlador y vistas funcionales con paso de parámetros.

### Actividad 3: Plantillas y Blade
* **Objetivo:** Aprender el uso de _layouts_ y vistas reutilizables.
* **Tareas:** Creación de un **_layout_ maestro**, uso de directivas Blade (`@extends`, `@section`, `@yield`), y uso de condicionales y bucles.
* **Resultado:** Vistas consistentes y estructuradas con Blade.

### Actividad 4: Migraciones y Eloquent
* **Objetivo:** Crear la base de datos y trabajar con el ORM Eloquent.
* **Tareas:** Creación del modelo `Article`, uso del modelo `User`, migraciones de base de datos, _seeders_ básicos y consultas con Eloquent (`all`, `find`, `where`, etc.).
* **Resultado:** Base de datos preparada y Eloquent funcionando correctamente.

### Actividad 5: Mostrar todos los artículos
* **Objetivo:** Mostrar el listado completo de artículos.
* **Tareas:** Ruta `/articles`, método `index()` en el controlador y vista `articles/index.blade.php` con el listado de títulos y fechas.
* **Resultado:** Vista principal del blog funcionando.

### Actividad 6: Mostrar un artículo
* **Objetivo:** Mostrar el detalle de un artículo específico.
* **Tareas:** Ruta `/articles/{id}`, método `show($id)` y vista `articles/show.blade.php`.
* **Resultado:** Navegación completa entre el listado y la vista de detalle.

### Actividad 7: Alta de artículos
* **Objetivo:** Implementar la creación de nuevos artículos.
* **Tareas:** Rutas `articles.create` y `articles.store`, formulario de creación, **validación de datos**, mensajes de confirmación y asociación inicial de artículos.
* **Resultado:** La aplicación permite añadir artículos con validación.

### Actividad 8: Borrado de artículos
* **Objetivo:** Implementar la eliminación de artículos.
* **Tareas:** Ruta `articles.destroy`, método `destroy($id)`, confirmación previa al borrado y mensajes de éxito/error.
* **Resultado:** Eliminación de artículos funcionando correctamente.

### Actividad 9: Autenticación con Breeze
* **Objetivo:** Añadir autenticación de usuarios al proyecto.
* **Tareas:** Instalación de **Laravel Breeze**, registro y _login_ de usuarios, uso de directivas (`@auth`, `@guest`) y protección de rutas/controladores (`middleware`).
* **Resultado:** Sistema de autenticación integrado en la aplicación.

### Actividad 10: Pulido final
* **Objetivo:** Consolidar la aplicación y probar el flujo completo.
* **Tareas:** **Asociación real de artículos al usuario autenticado**, filtrado de artículos por usuario, **restricción para editar solo artículos propios**, reutilización de vistas para crear y editar, mejora visual con CSS y prueba del flujo completo.
* **Resultado:** Aplicación funcional lista para extender.

---

## ⭐ Extras Implementados

Además de los objetivos de las actividades, se incluyeron las siguientes mejoras:

* **Asociación 1:N** de artículos a usuarios.
* **Restricción de acceso** para que cada usuario solo pueda editar o borrar sus propios artículos.
* **Validación de formularios** robusta.
* **Mejora visual** de las vistas con CSS.
* **Flujo completo de autenticación** (Login, Registro, Logout).

---

## ✅ Estado del Proyecto

| Característica | Estado |
| :--- | :--- |
| CRUD completo de artículos | ✔ |
| Autenticación y registro de usuarios | ✔ |
| Restricciones de acceso implementadas | ✔ |
| Uso de _layout_ maestro (Blade) | ✔ |
| Código organizado y funcional | ✔ |
