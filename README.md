---
title: Documentación

---

**hecho por: Rafael Chocoj**

[TOC]

# Documentación
## Requisitos del Sistema

**Computadora de desarrollo**

|   Computadora desarrollo   |
| --------    |
| Ubuntu 22  |
| Procesador Intel Core i7   |
| 16.0 GB RAM     |
| 4 GB espacio libre     |


**Herramientas de desarrollo**

|   PHP    |
| --------    |
| 4.8.11    |

|   Laravel    |
| --------    |
| 12.26.4    |
  

|   Composer    |
| --------    |
| 2.8.11 |

|   Nodejs    |
| --------    |
| 22 (para react)|


|   Base de datos    |
| --------    |
| PostgreSQL v14  |

|   IDE    |
| --------    |
| Visual Studio Code |

## Arquitectura del proyecto
## Diseño de Sofware
![Preba.tecnica.drawio](https://hackmd.io/_uploads/B1L-ewJqex.png)


### Entidad Relación
![Preba.tecnica-Copia de Entidad relacion.drawio](https://hackmd.io/_uploads/r1HZlm-9gx.png)




### Diseño de procesos
![Preba.tecnica-diagrama de procesos.drawio](https://hackmd.io/_uploads/BkaA5D19ee.png)

![Preba.tecnica-Copia de diagrama de procesos.drawio](https://hackmd.io/_uploads/BJ_eiwk5xl.png)

![Preba.tecnica-Copia de Copia de diagrama de procesos.drawio](https://hackmd.io/_uploads/SJ0Wsw1cel.png)



### Diseño de clases
para el diseño de clases es como la de entidad de relación, teniendo los eventos, de intex, create, edit, destroy, update
![Preba.tecnica-Copia de Entidad relacion.drawio (1)](https://hackmd.io/_uploads/rJPkGQWqge.png)



## Correr aplicación en desarrollo
### Base de datos
se ingresa a PostgreSQL se crea base de datos para el proyecto 
```
sudo -u postgres psq
CREATE DATABASE dbnoticia_pt;
```

### Variables de desarrollo
#### Base de datos
se modifica el .env para la base de datos ingresando los valores correspondientes
```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1 # host de la base
DB_PORT=<5432 o puerto de la base>
DB_DATABASE=dbnoticia_pt
DB_USERNAME=<usuario a conectarse>
DB_PASSWORD=<base de datos a conectarse>
```

se instala paquete si no se tiene
```
sudo apt install php-pgsql
```

### migración
se instala paquete si no se tiene
```
php artisan migrate
```

### crear servidor de archivo
se debe de correro este comando para la ruta de fotos
```
php artisan storage:link
```

## Variables de entorno
### Correo electronico
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=<usuario correo>
MAIL_PASSWORD=<contraseña o clave de google>
MAIL_FROM_ADDRESS="<usuario correo>"
MAIL_FROM_NAME="Noticias"
```

### Sesión por google
para las sesiones se debe de crear la aplición en google

Google (Google Cloud Console)

ir a Google Cloud Console
https://console.cloud.google.com/

* Crea un nuevo proyecto (o usa uno existente).
* En el menú lateral, ve a: APIs y servicios → Credenciales.
* Haz clic en Crear credenciales → ID de cliente de OAuth.
* Tipo de aplicación: Aplicación web.
* Autorizados → agrega:
* URI de redirección: http://127.0.0.1:8000/auth/google/callback (para local).
* Cuando se cree, verás:
    * ID de cliente → esto va en GOOGLE_CLIENT_ID.
    * Secreto de cliente → esto va en GOOGLE_CLIENT_SECRET.

```
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT=http://127.0.0.1:8000/auth/google/callback

```

### Sesión por Facebook
para las sesiones se debe de crear la aplición en meta de facebook

Facebook (Meta Developers)
https://developers.facebook.com/
* ir a Meta Developers
* Crea una App → selecciona Consumer (para login normal).
* En la app, activa el producto Facebook Login.
* Configura:
* Ve a la sección Settings → Basic:
* App ID → esto va en FACEBOOK_CLIENT_ID.
* App Secret → esto va en FACEBOOK_CLIENT_SECRET.
```
FACEBOOK_CLIENT_ID=
FACEBOOK_CLIENT_SECRET=
FACEBOOK_REDIRECT=http://localhost:8000/auth/facebook/callback
```


## Tiempo de Sessión
Para la expiración de sesión se debe de ingresar el numero en minutos
y se seleccionar true para cerrar la sesión expirada
```
SESSION_LIFETIME=60
SESSION_EXPIRE_ON_CLOSE=true
```


## levantar aplicación de desarrollo
se instala paquete si no se tiene
```
php artisan serve
```

## Resumen para correr aplicación
se instala paquete si no se tiene
```
git clone https://github.com/usuario/proyecto.git
cd proyecto
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```


## Rutas de la aplicación
vistas

Metodos:Ruta

Google y Facebook
```
get:'auth/google'
get:'auth/google/callback'
get:'auth/facebook/callback'
get:'auth/facebook/callback'
```

categorias
**Protegidos con sesión y verificación**
vistas
```
Prefijo:'categorias'
get:'/'
get:'/create'
get:'/edit/{id}'
```
api
```
Prefijo:'categorias'
post:'/store'
delete:'/destroy/{id}'
patch:'/update/{id}'
```

noticias
**Protegidos con sesión y verificación**
vistas
```
Prefijo:'noticias'
get:'/'
get:'/create'
get:'/edit/{id}'
```
api
```
Prefijo:'categorias'
post:'/store'
delete:'/destroy/{id}'
patch:'/update/{id}'
```

noticias publicas
**Publico**
vistas
```
Prefijo:'noticias-all'
get:'/{id?}'
get:'/show/{id}/{tipo}'
```

## Lazy loading
Para la obtención de datos se utilizó

**cursorPaginate()**
es un método de paginación “perezosa” (lazy) que permite recorrer grandes conjuntos de datos sin necesidad de contar todos los registros.


**Para la vista**
carga los primeros 5 hasta lleguar al final para que cargue en vista los siguientes


## Aplicación

### Pagina de noticias
![image](https://hackmd.io/_uploads/SJlmNPW5xl.png)



### Detalle de noticias
![image](https://hackmd.io/_uploads/ryDgNLb5le.png)

![image](https://hackmd.io/_uploads/BkZbVUb5xl.png)


### Noticias recomendadas
#### por caregoria
![image](https://hackmd.io/_uploads/rkoIfw-5xx.png)

![image](https://hackmd.io/_uploads/HkawGvZcle.png)


#### por autor

![image](https://hackmd.io/_uploads/SJxs9fw-9ee.png)



### Noticias por categorias

![image](https://hackmd.io/_uploads/SJa81wWcge.png)



### Noticias Lazy

![image](https://hackmd.io/_uploads/SJmCfwWcee.png)

![image](https://hackmd.io/_uploads/rkG1mwb9ee.png)

![image](https://hackmd.io/_uploads/S12kXPb5xl.png)



### Crear cuenta
![image](https://hackmd.io/_uploads/rk_7v8Zqxx.png)

#### seguridad contraseña
![image](https://hackmd.io/_uploads/SyWrD8Wcgg.png)
![image](https://hackmd.io/_uploads/BkkDDI-qee.png)


#### validar cuenta 
![image](https://hackmd.io/_uploads/BJOFvUb5lg.png)

![image](https://hackmd.io/_uploads/SJpcwLb5xe.png)

![image](https://hackmd.io/_uploads/rJ0jD8-qxe.png)


### Recuperar contraseña
![image](https://hackmd.io/_uploads/rk10vLbqgx.png)

![image](https://hackmd.io/_uploads/HkTRvI-clg.png)

![image](https://hackmd.io/_uploads/r1ug_LZ9ll.png)

![image](https://hackmd.io/_uploads/BkfQ_L-9ge.png)

![image](https://hackmd.io/_uploads/r1VS_U-clx.png)



### Menus autenficados y publicos

#### Publico
![image](https://hackmd.io/_uploads/H1D_VwWceg.png)


#### Autentificados

![image](https://hackmd.io/_uploads/HyD9NPZclx.png)


### Login
![image](https://hackmd.io/_uploads/B1DDdIW5ll.png)


### Cuenta google
![image](https://hackmd.io/_uploads/H1cB-LZ5lx.png)
![image](https://hackmd.io/_uploads/BJyc-8Z5le.png)


### Cuenta facebook
![image](https://hackmd.io/_uploads/Byri-8Zqge.png)
![image](https://hackmd.io/_uploads/Hy9hZ8Z5le.png)



### CRUD categoria
![image](https://hackmd.io/_uploads/BkVoOUW9lx.png)

![image](https://hackmd.io/_uploads/r1Bp_8Z9xe.png)


### CRUD Noticias
![image](https://hackmd.io/_uploads/ryNGtUZ9gg.png)

![image](https://hackmd.io/_uploads/SyCBtIZqex.png)

![image](https://hackmd.io/_uploads/Byf0YIZqee.png)



### Tiempo de sesión
![image](https://hackmd.io/_uploads/SkbJcIWqee.png)
![image](https://hackmd.io/_uploads/B13e9LWqel.png)


