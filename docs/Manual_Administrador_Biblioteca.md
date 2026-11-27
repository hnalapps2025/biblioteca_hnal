# MANUAL DEL ADMINISTRADOR
## BIBLIOTECA DIGITAL INSTITUCIONAL

---

## 1. INTRODUCCIÓN Y OBJETIVO
El presente manual está dirigido al personal administrativo responsable de la gestión, catalogación, control de publicaciones y auditoría de la **Biblioteca Digital Institucional**. 

Este sistema no requiere conocimientos de programación para su operación diaria y cuenta con una interfaz web protegida, moderna y responsive optimizada para computadoras y dispositivos móviles.

---

## 2. REQUISITOS PREVIOS DE ACCESO
1. Contar con un navegador web moderno (Google Chrome, Mozilla Firefox, Microsoft Edge o Safari).
2. Tener asignadas las credenciales de rol **ADMINISTRADOR** por parte del área de Tecnologías de la Información.
3. Conexión a la red institucional o acceso autorizado mediante VPN/HTTPS.

---

## 3. PROCEDIMIENTOS OPERATIVOS PASO A PASO

### 3.1 Inicio de Sesión y Acceso al Panel de Administración
- **Objetivo:** Autenticarse de forma segura en el sistema y acceder al Tablero de Control Administrativo.
- **Requisitos previos:** Correo institucional y contraseña del administrador.
- **Pasos numerados:**
  1. Ingrese a la dirección web de la biblioteca: `https://[dominio-institucional]/login`.
  2. Ingrese su correo institucional (ejemplo: `admin@institucion.gob.pe`).
  3. Ingrese su contraseña institucional en el campo protegido.
  4. Presione el botón azul **"Iniciar Sesión"**.
  5. Una vez autenticado, haga clic en el botón superior **"Panel de Administración"** o diríjase a `/admin`.
- **Resultado esperado:** Se desplegará el Tablero de Control (Dashboard) con las tarjetas de estadísticas globales y gráficos de actividad.
- **Recomendaciones de seguridad:**
  - Si ingresa la contraseña incorrecta 5 veces de forma consecutiva, el sistema bloqueará temporalmente el acceso por 15 minutos para prevenir ataques de fuerza bruta.
  - Al terminar su jornada laboral, siempre cierre su sesión presionando el botón "Cerrar Sesión" en la barra superior.

---

### 3.2 Registro de una Nueva Publicación (Libro o Documento)
- **Objetivo:** Catalogar un nuevo libro, informe o guía técnica en la biblioteca digital.
- **Requisitos previos:** Archivo digital en formato PDF (máximo 50 MB) y archivo de imagen para la portada (formato JPG, PNG o WebP, máximo 5 MB).
- **Pasos numerados:**
  1. En el menú lateral izquierdo, seleccione **"Libros y Publicaciones"** y haga clic en **"Registrar Publicación"**.
  2. Complete la información bibliográfica general:
     - **Título:** Nombre oficial de la publicación.
     - **Sinopsis o Resumen:** Breve descripción del contenido para facilitar la comprensión de los lectores.
     - **ISBN / Código Oficial:** Número estándar internacional o código patrimonial institucional.
     - **Año de Publicación:** Año de edición (ejemplo: 2024).
     - **Número de Páginas:** Cantidad total de páginas del texto.
     - **Editorial:** Seleccione la editorial o imprenta institucional del menú desplegable.
     - **Idioma:** Seleccione el idioma principal (Español, Quechua, Inglés, etc.).
  3. Asignación de Clasificación:
     - **Categorías:** Marque una o varias categorías temáticas (ejemplo: *Medicina Clínica*, *Salud Pública*).
     - **Autores:** Seleccione uno o más autores institucionales asociados.
     - **Palabras Clave (Keywords):** Ingrese términos separados por comas (ejemplo: *fisiología, altura, cardiología*).
  4. Carga de Archivos:
     - **Imagen de Portada:** Seleccione el archivo gráfico desde su equipo.
     - **Documento PDF:** Seleccione el archivo PDF original.
  5. Configuración de Estado y Visibilidad:
     - **Estado:** Seleccione **ACTIVO** para publicación inmediata, o **BORRADOR** si aún está en revisión.
     - **Destacado:** Marque la casilla si desea que el libro aparezca en el carrusel de la página de inicio.
  6. Presione el botón **"Guardar Publicación"**.
- **Resultado esperado:** El sistema almacenará el documento en el repositorio privado cifrado, generará el slug amigable, registrará la acción en la auditoría y mostrará un mensaje verde de confirmación: *"Publicación registrada exitosamente"*.
- **Recomendaciones:** Asegúrese de que el PDF cuente con texto seleccionable o haya sido procesado con OCR para permitir una lectura óptima en el visor institucional.

---

### 3.3 Modificación y Actualización de Publicaciones
- **Objetivo:** Actualizar datos bibliográficos o reemplazar el archivo PDF o portada de un libro existente.
- **Requisitos previos:** El libro debe existir previamente en el catálogo.
- **Pasos numerados:**
  1. Diríjase a **"Libros y Publicaciones"** en el menú administrativo.
  2. Localice el libro mediante el buscador rápido por título o ISBN.
  3. En la columna de acciones, presione el botón **"Editar"** (icono de lápiz).
  4. Realice las modificaciones necesarias en los campos de texto, autores o categorías.
  5. *(Opcional)* Si desea actualizar el documento PDF o la portada, seleccione los nuevos archivos en los campos correspondientes. Si los deja vacíos, se conservarán los archivos actuales.
  6. Presione el botón **"Actualizar Publicación"**.
- **Resultado esperado:** Se guardan los cambios y se muestra el mensaje de confirmación.

---

### 3.4 Retiro y Reactivación de Publicaciones
- **Objetivo:** Ocultar un libro del catálogo público sin eliminar físicamente el archivo ni perder las estadísticas de lectura acumuladas.
- **Pasos numerados:**
  1. En el listado de publicaciones, localice el libro que requiere ser retirado.
  2. Presione el botón **"Retirar"** (icono de pausa o color naranja).
  3. Confirme la acción en el diálogo de seguridad.
  4. El libro pasará automáticamente al estado **RETIRADO** y dejará de estar visible para los lectores.
  5. Para volver a publicarlo, filtre por publicaciones retiradas y presione **"Reactivar"**.
- **Resultado esperado:** Los documentos no se eliminan físicamente del almacenamiento, garantizando la integridad referencial y auditoría histórica.

---

### 3.5 Gestión de Categorías Temáticas
- **Objetivo:** Administrar las áreas temáticas que estructuran el catálogo institucional.
- **Pasos numerados:**
  1. Ingrese a la sección **"Categorías"** en el menú lateral.
  2. Para crear una nueva categoría, complete el formulario superior:
     - **Nombre:** Denominación clara de la especialidad o tema.
     - **Descripción:** Breve resumen de los contenidos que abarca.
     - **Orden de Presentación:** Número entero para ordenar su aparición en el menú.
  3. Presione **"Guardar Categoría"**.
  4. Para editar o desactivar una categoría existente, use los controles de la tabla inferior.
- **Recomendaciones:** El sistema no permitirá eliminar una categoría si existen libros asociados activos; primero deberá reasignar dichos libros a otra categoría para proteger la integridad del catálogo.

---

### 3.6 Gestión de Autores y Editoriales
- **Objetivo:** Mantener el padrón oficial de autores investigadores y sellos editoriales.
- **Pasos numerados:**
  1. Seleccione **"Autores"** en el menú administrativo.
  2. Registre el nombre, apellidos, biografía resumida y fotografía del autor.
  3. En **"Editoriales"**, registre el nombre de la institución editora, país de procedencia y sitio web.
- **Resultado esperado:** Los autores y editoriales estarán disponibles inmediatamente para asociarlos a múltiples libros.

---

### 3.7 Configuración de Banners Institucionales
- **Objetivo:** Publicar avisos destacados, convocatorias académicas o campañas de lectura en la portada del catálogo.
- **Pasos numerados:**
  1. Ingrese a **"Banners"** en el menú administrativo.
  2. Presione **"Nuevo Banner"**.
  3. Configure los campos:
     - **Título:** Texto principal del banner.
     - **Descripción:** Mensaje complementario o eslogan.
     - **Enlace de Destino:** URL interna o externa hacia la cual dirigirá el banner (ejemplo: `/catalogo?categoria=1`).
     - **Texto del Botón:** Ejemplo: *"Explorar Publicación"* o *"Conocer Más"*.
     - **Imagen de Fondo:** Imagen horizontal en alta resolución (recomendado 1920x600 px).
     - **Fechas de Vigencia:** Fecha de inicio y fin de visualización.
  4. Active la casilla **"Activo"** y guarde los cambios.
- **Resultado esperado:** El catálogo mostrará únicamente los banners que se encuentren en estado activo y dentro de su rango de fechas vigentes.

---

### 3.8 Administración de Guías y Manuales Institucionales
- **Objetivo:** Administrar directivas, reglamentos, guías clínicas y manuales institucionales de libre consulta para el personal.
- **Pasos numerados:**
  1. Ingrese a **"Guías Institucionales"**.
  2. Registre el título, descripción de la directiva y cargue el archivo PDF correspondiente.
  3. Seleccione el estado (ACTIVO / INACTIVO) y el orden de visualización.
  4. Presione **"Guardar Guía"**.
- **Resultado esperado:** Los documentos se ponen a disposición inmediata en la sección correspondiente de la biblioteca.

---

### 3.9 Administración y Supervisión de Lectores
- **Objetivo:** Supervisar el padrón de usuarios registrados, consultar su estado de verificación de correo y gestionar bloqueos de seguridad.
- **Pasos numerados:**
  1. Seleccione **"Lectores"** en el menú administrativo.
  2. Utilice el buscador para localizar a un usuario por nombre, apellido o correo electrónico.
  3. En la ficha de detalle podrá verificar:
     - Fecha y hora de registro.
     - Estado de confirmación de correo electrónico.
     - Estado de la cuenta (ACTIVA / SUSPENDIDA).
     - Historial de descargas realizadas por el usuario.
  4. Si requiere suspender a un usuario por mal uso de los recursos institucionales, presione el botón **"Suspender Cuenta"**.
- **Recomendación de seguridad:** Los administradores **nunca** tienen acceso a visualizar las contraseñas de los usuarios, las cuales están protegidas mediante hashing criptográfico Bcrypt.

---

### 3.10 Consulta de Métricas y Estadísticas del Dashboard
- **Objetivo:** Evaluar el impacto, uso y demanda de la biblioteca digital.
- **Pasos numerados:**
  1. Ingrese a **"Tablero de Control"** (Dashboard).
  2. Consulte los indicadores en tiempo real:
     - Total de publicaciones activas y en borrador.
     - Total de lectores registrados y confirmados.
     - Libros con mayor número de descargas y visualizaciones.
     - Gráfica de lecturas por mes y categorías más consultadas.

---

### 3.11 Consulta y Auditoría de Seguridad
- **Objetivo:** Auditar todas las operaciones críticas ejecutadas en el sistema para fines de control interno y rendición de cuentas.
- **Pasos numerados:**
  1. Ingrese a la sección **"Auditoría"**.
  2. Visualice la bitácora con los siguientes datos:
     - Fecha y hora exacta (Zona horaria: `America/Lima`).
     - Usuario responsable y rol.
     - Módulo afectado (Libros, Categorías, Autores, Seguridad, Usuarios).
     - Acción ejecutada (CREACIÓN, MODIFICACIÓN, RETIRO, DESCARGA, LOGIN, INTENTO_FALLIDO).
     - Dirección IP y agente de usuario (navegador y sistema operativo).
     - Detalle de los cambios realizados.
  3. Aplique filtros por fecha, usuario o tipo de acción para auditorías específicas.
- **Resultado esperado:** Trazabilidad completa e inalterable de los eventos del sistema.
