# BookManager

Sistema web de gestión de librería desarrollado en **PHP 8 con Programación Orientada a Objetos** y **MySQL**. Permite administrar las tiendas y los títulos de la base de datos `dblibreria` mediante operaciones CRUD completas.

**Proyecto final de Programación Web — ITLA**
Autora: Darlis Vargas Ramírez (2024-2487)
Profesor: Daniel Parra

🌐 **Sitio del proyecto publicado:** http://bookmanager-darlis.infinityfreeapp.com

🌐 **Repositorio Git Hub:** https://github.com/Darlis-Vargas bookmanager-proyecto-final-programacion-web.git



## Funcionalidades

- **Tiendas:** listar, registrar, editar y eliminar.
- **Títulos:** listar con el nombre del publicador, registrar, editar y eliminar. El publicador se elige en una lista desplegable cargada desde la base de datos.
- **Validaciones en el servidor:** campos obligatorios, longitudes máximas, códigos no repetidos, precio no negativo y formato de fecha.
- **Integridad de datos:** no se permite eliminar tiendas ni títulos que tengan registros relacionados (ventas, autores, derechos).
- **Buscador** en ambos listados.
- **Panel de inicio** con el total de registros.

## Tecnologías

- PHP 8 (POO)
- MySQL con PDO y consultas preparadas
- Bootstrap 5 con la plantilla [SB Admin](https://startbootstrap.com/template/sb-admin) (licencia MIT)
- Font Awesome
- Hosting: InfinityFree

## Estructura del proyecto

```
bookmanager/
├── assets/            Estilos, scripts e ícono de la plantilla
├── config/
│   ├── config.example.php   Plantilla de configuración
│   └── database.php         Clase Database (conexión PDO)
├── includes/          Encabezado y pie de página comunes
├── models/            Clases Tienda y Titulo
├── views/
│   ├── tiendas/       Listar, crear, editar y eliminar
│   └── titulos/       Listar, crear, editar y eliminar
└── index.php          Página de inicio
```

## Seguridad

- Todas las consultas usan **sentencias preparadas de PDO**, lo que previene la inyección SQL.
- Los datos mostrados se escapan con `htmlspecialchars` para prevenir XSS.
- Las credenciales de la base de datos se guardan en `config/config.php`, que está excluido del repositorio mediante `.gitignore`.

## Instalación local

1. Clonar el repositorio en la carpeta del servidor web (por ejemplo, `C:\laragon\www\bookmanager`).
2. Crear la base de datos `dblibreria` e importar el archivo SQL del proyecto.
3. Copiar `config/config.example.php` como `config/config.php` y completar los datos de conexión.
4. Ajustar `base_url` según la ubicación del proyecto (por ejemplo, `/bookmanager/`).
5. Abrir `http://localhost/bookmanager` en el navegador.