### Instrucciones para correr en el back el servidor

## 1. PREPARAR LA BASE DE DATOS
1. Abre MySQL (puede ser MySQL Workbench o consola).
2. Ejecuta el siguiente Script en MySQL:

```sql
CREATE DATABASE universidades;

USE universidades;

CREATE TABLE usuarios (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50),
password_hash VARCHAR(255)
);

CREATE TABLE descargas_pdf (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
pais VARCHAR(100),
ruta_archivo VARCHAR(255),
fecha DATETIME,
FOREIGN KEY (user_id) REFERENCES usuarios(id)

);
```

## 2. CONFIGURACION DEL PROYECTO
1. Copiar carpeta **universidades_back** dentro de: **C:\xampp\htdocs**
2. Copiar carpeta **universidades_front** dentro de: **C:\xampp\htdocs**
3. Iniciar servicios en XAMPP:
- Apache
- MySQL

## 3. PROBAR PROYECTO
- Para empezar a probar el proyecto ingresa a la url: **http://localhost/universidades_front/html/login.html**
