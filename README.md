# Sistema de Planificación Académica

## Descripción General

Este proyecto es una aplicación web diseñada para la gestión y planificación de la carga académica universitaria. El sistema permite a los usuarios administradores crear, visualizar, editar, aprobar y eliminar las asignaciones de unidades curriculares (materias) a docentes, aulas y horarios para un período académico determinado.

La aplicación está construida con PHP y puede operar con dos tipos de bases de datos:
- **SQLite:** Para un entorno de desarrollo local y portable. La base de datos se crea automáticamente a partir de un archivo de respaldo la primera vez que se ejecuta.
- **PostgreSQL:** Para un entorno de producción más robusto.

## Características Clave

- **Autenticación de Usuarios:** Acceso seguro para administradores.
- **Dashboard Principal:** Visualización rápida de datos clave como el número total de docentes, aulas, estudiantes y grupos planificados.
- **Gestión de Planificaciones:**
    - **Crear:** Asignar unidades curriculares a docentes, con horarios y aulas específicas.
    - **Editar:** Modificar planificaciones existentes.
    - **Eliminar:** Borrar registros de planificación.
- **Aprobación de Carga:** Un administrador puede aprobar las planificaciones, cambiando su estado de "Pendiente" a "Aprobado".
- **Filtrado y Búsqueda:** Búsqueda de planificaciones por período académico, núcleo, unidad curricular o docente.
- **Seguridad:**
    - Protección contra ataques CSRF (Cross-Site Request Forgery).
    - Credenciales de la base de datos gestionadas de forma segura a través de un archivo de configuración, separadas del código fuente.

## Instalación y Puesta en Marcha (Entorno Local)

El sistema está diseñado para ser muy fácil de ejecutar en un entorno de desarrollo local.

### Requisitos
- PHP 7.3 o superior.
- Las extensiones `pdo` y `pdo_sqlite` de PHP deben estar habilitadas.

### Pasos para la Instalación

1.  **Clonar o descargar el proyecto** en tu máquina local.
2.  Asegúrate de que el archivo `backup_inscripcion_2025_0219.sql` se encuentre en la raíz del proyecto. Este archivo contiene la estructura y los datos iniciales necesarios.
3.  Abre una terminal en la raíz del proyecto y ejecuta el servidor web integrado de PHP:
    ```bash
    php -S localhost:8000
    ```
4.  Abre tu navegador web y ve a la siguiente dirección: `http://localhost:8000`
5.  ¡Listo! La primera vez que accedas, el sistema creará automáticamente la base de datos `ahora_db.sqlite` dentro de una nueva carpeta `data/`.

### Credenciales de Acceso (Local)

- **Usuario:** `Admin`
- **Contraseña:** `123456`
