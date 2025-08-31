---
title: Levantar aplicación MODO PRUEBA

---

**hecho por: Rafael Chocoj**

[TOC]

# Levantar aplicación MODO PRUEBA
Para probar la aplicación y no en modo productivo que ya el proposite es de probar los requerimientos.

## Versión docker


|   Docker  |
| --------    |
| Docker version 27.5.1  |
| docker-compose version 1.29.2   |


## Levantar la aplicación
```
git clone https://github.com/usuario/proyecto.git
cd proyecto
cp .env.example .env
```

### Variables de desarrollo
#### Base de datos
se modifica el .env para la base de datos ingresando los valores correspondientes
```
DB_CONNECTION=pgsql
DB_HOST=db # si se levanta por docker debe de ir "db" como el nombre de la imagen
DB_PORT=<5432 o puerto de la base>
DB_DATABASE=dbnoticia_pt
DB_USERNAME=<usuario a conectarse>
DB_PASSWORD=<base de datos a conectarse>
```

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


## levantar aplicación 
se corre comando para contruir
```
sudo docker-compose build
```

Levantar el proyecto
```
sudo docker-compose up -d
```

para bajar el proyecto
```
sudo docker-compose down
```