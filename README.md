## INFO PARA INSTALACION

### Requisitos
XAMPP con PHP 8.0 o superior (Apache y MySQL). El mapa y los estilos necesitan internet.

### Pasos
1. Poner el proyecto en `C:\xampp\htdocs\donapetit2` (la carpeta tiene que llamarse así).
2. Iniciar Apache y MySQL desde el XAMPP Control Panel.
3. Crear la base: en phpMyAdmin, importar `donappetit.sql`.
   Si ya tenías la base anterior y querés conservar los datos, importar solo `actualizar_base.sql`.
4. Opcional, datos de ejemplo: `C:\xampp\php\php.exe datos_demo.php`
5. Abrir http://localhost/donapetit2/ (agregar el puerto si Apache no usa el 80).

### Cuentas de ejemplo (contraseña `Demo.1234`)
| Email | Rol |
|---|---|
| admin@demo.com | Administrador |
| super1@demo.com, super2@demo.com | Donante |
| comedor@demo.com | Receptor |

### Correos
No se envían: quedan como archivos de texto en `C:\xampp\mailoutput`
(confirmación de registro, código de recuperación y avisos de donaciones).
