SISTEMA DE MATRÍCULAS - IESTP CHINCHA (VERSIÓN FINAL)

REQUISITOS
- XAMPP con Apache y MySQL/MariaDB
- PHP 8.1 o superior
- Navegador moderno

INSTALACIÓN LIMPIA
1. Haz una copia de seguridad de tu proyecto y base actual.
2. Copia la carpeta sistema_matricula_iestp_chincha_final dentro de:
   C:\xampp\htdocs\
3. Abre phpMyAdmin.
4. Importa el archivo:
   sistema_matricula_iestp_chincha_final.sql
   El script elimina y vuelve a crear únicamente la base:
   sistema_matricula_iestp_chincha
5. Abre:
   http://localhost/sistema_matricula_iestp_chincha_final/

ACCESO DE PRUEBA
Usuario: admin
Contraseña: admin123

MEJORAS INCLUIDAS
- Diseño institucional, responsive y más compacto.
- Login institucional.
- Dashboard con datos y matrículas de demostración.
- Buscador dinámico de estudiantes por DNI, código, nombres o apellidos.
- Registro de estudiantes con conservación de datos y errores por campo.
- Validación de fecha de nacimiento:
  * No acepta fechas futuras.
  * No acepta menores de 10 años.
  * De 10 a 14 años requiere autorización excepcional y motivo.
- Código del estudiante igual al documento.
- 8 programas de estudio.
- 8 planes vigentes.
- 247 unidades didácticas y mallas de seis ciclos para pruebas.
- 9 estudiantes de prueba.
- 8 matrículas completas de prueba.
- Restricciones, índices, claves foráneas y validaciones en la base.
- Módulos de programas, planes, malla, unidades, estudiantes, matrículas y reportes.

IMPORTANTE
- Los datos académicos de APS-TI toman como referencia el material trabajado.
- Las mallas de los demás programas son DATOS DE DEMOSTRACIÓN para probar el sistema.
  Deben sustituirse por documentos oficiales vigentes antes de un uso institucional real.
- El script SQL es para instalación limpia y elimina la base anterior con el mismo nombre.
