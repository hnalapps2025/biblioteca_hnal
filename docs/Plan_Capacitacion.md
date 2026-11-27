# PLAN DE CAPACITACIÓN INSTITUCIONAL
## ADMINISTRACIÓN OPERATIVA DE LA BIBLIOTECA DIGITAL

---

## 1. INFORMACIÓN GENERAL DEL PROGRAMA

- **Denominación:** Taller Práctico de Operación y Administración de la Biblioteca Digital Institucional.
- **Público Objetivo:** Personal de la Unidad de Biblioteca, Archivo Central, Comunicaciones y Tecnologías de la Información.
- **Modalidad:** Presencial o Videoconferencia Interactiva (demostración en vivo).
- **Duración Total:** 90 minutos (1 hora y media).
- **Prerrequisitos:** Manejo básico de navegador web y gestión de archivos PDF e imágenes. No se requieren conocimientos de programación.

---

## 2. OBJETIVOS DE LA CAPACITACIÓN

1. Capacitar al personal administrativo en el uso eficiente del Tablero de Control de la Biblioteca Digital.
2. Estandarizar el proceso de catalogación, carga de portadas y documentos PDF garantizando la calidad de la información.
3. Adiestrar en el control de acceso, supervisión de lectores registrados y resolución de bloqueos de seguridad.
4. Fortalecer el conocimiento sobre las políticas de seguridad institucional, trazabilidad mediante auditoría y gestión de descargas.

---

## 3. TEMARIO Y DISTRIBUCIÓN DEL TIEMPO (90 MINUTOS)

| Bloque | Módulo Temático | Actividad | Duración |
| :---: | :--- | :--- | :---: |
| **I** | **Introducción y Filosofía del Sistema** | Bienvenida, objetivos y presentación del entorno web institucional. | 10 min |
| **II** | **El Tablero de Control (Dashboard)** | Recorrido por indicadores: publicaciones, categorías, lectores activos y métricas de lectura. | 10 min |
| **III** | **Catalogación y Gestión de Contenidos** | Procedimiento paso a paso para dar de alta un libro, asociar autores, categorías, portadas y PDF. | 25 min |
| **IV** | **Gestión Editorial y Clasificación** | Creación de categorías, administración de autores, editoriales e idiomas. | 10 min |
| **V** | **Banners y Guías Institucionales** | Configuración de directivas, manuales institucionales y avisos en portada. | 10 min |
| **VI** | **Supervisión de Lectores y Auditoría** | Padrón de usuarios, verificación de correos, bitácora de seguridad y trazabilidad de descargas. | 10 min |
| **VII** | **Práctica Guiada y Preguntas Frecuentes** | Ejercicio en tiempo real por los participantes y resolución de dudas. | 15 min |

---

## 4. DESARROLLO DETALLADO DE ACTIVIDADES

### Bloque I: Introducción (Minutos 0 - 10)
- Presentación de la arquitectura institucional del aplicativo.
- Explicación de los dos perfiles principales: **Lector** (acceso a catálogo, visor y descarga) y **Administrador** (gestión total).
- Demostración de inicio de sesión con cuenta administrativa.

### Bloque II: Exploración del Dashboard (Minutos 10 - 20)
- Interpretación de tarjetas de estadísticas en tiempo real (datos extraídos directamente desde Microsoft SQL Server).
- Consulta de los libros con mayor demanda y lectores de mayor actividad.

### Bloque III: Taller de Catalogación de Publicaciones (Minutos 20 - 45)
- **Demostración en vivo:** El instructor registra un libro titulado *"Guía Práctica de Cardiología Institucional 2024"*.
- Carga de portada y archivo PDF en el repositorio privado de Laravel.
- Asignación de categorías múltiples, autores y palabras clave.
- Uso del estado **BORRADOR** vs. **ACTIVO**.
- Explicación del procedimiento de **RETIRO** y **REACTIVACIÓN** sin eliminación destructiva de archivos.

### Bloque IV: Categorías, Autores y Sellos Editoriales (Minutos 45 - 55)
- Registro y ordenamiento de categorías con pesos de presentación.
- Vinculación de un autor a múltiples libros.
- Registro de casas editoriales institucionales.

### Bloque V: Banners y Guías Institucionales (Minutos 55 - 65)
- Publicación de un banner con fecha de vigencia y botón de llamado a la acción.
- Registro de una Guía Institucional en PDF para consulta rápida del personal.

### Bloque VI: Seguridad, Usuarios y Auditoría (Minutos 65 - 75)
- Supervisión del listado de lectores registrados.
- Desbloqueo de cuentas en caso de suspensiones o intentos fallidos.
- Consulta de la bitácora de auditoría para verificar descargas y modificaciones en el catálogo.

### Bloque VII: Ejercicio Práctico y Dudas (Minutos 75 - 90)
- **Ejercicio del Participante:** Cada asistente ingresará a su panel de pruebas y registrará una publicación asignándole su respectiva categoría y autor.
- Ronda de preguntas frecuentes y entrega de material digital de referencia.

---

## 5. PREGUNTAS FRECUENTES (FAQ) DE LOS OPERADORES

**P1: ¿Qué sucede si el archivo PDF que voy a subir supera los 50 Megabytes?**
> *R:* El sistema cuenta con una validación de seguridad configurada en `.env` (`MAX_DOCUMENT_SIZE_MB`). Si el documento excede el límite permitido, se mostrará un mensaje de alerta impidiendo la subida. Se recomienda comprimir el PDF utilizando herramientas de optimización estándar antes de publicarlo.

**P2: ¿Por qué un lector recién registrado no puede ver los libros ni descargarlos?**
> *R:* Porque por norma de seguridad institucional, todo lector debe verificar su correo electrónico haciendo clic en el enlace enviado a su bandeja de entrada. En el módulo administrativo de "Lectores" el administrador puede comprobar si el usuario tiene la marca de correo confirmado.

**P3: Si retiro un libro, ¿se borra el archivo PDF del servidor?**
> *R:* No. El libro cambia a estado **RETIRADO**, desaparece del catálogo público, pero el archivo PDF se conserva íntegro y protegido en el almacenamiento privado. De esta manera, si la institución decide reanudar su difusión, basta con presionar **"Reactivar"**.

**P4: ¿Los lectores pueden descargar los libros desde su celular o su casa?**
> *R:* Sí. El sistema permite la descarga a todos los usuarios autenticados desde cualquier dispositivo y ubicación sin restricciones de red ni geográficas.

---

## 6. LISTA DE COMPROBACIÓN PARA EVALUACIÓN DEL APRENDIZAJE

Al concluir el taller, el facilitador evaluará que cada operador domine los siguientes puntos prácticos:

- [ ] Inicia sesión correctamente con sus credenciales y navega hacia el panel de administración.
- [ ] Registra un libro nuevo completando campos obligatorios, portada y PDF sin errores.
- [ ] Asocia correctamente autores y categorías a una publicación existente.
- [ ] Cambia el estado de un libro de Borrador a Activo y de Activo a Retirado.
- [ ] Crea una categoría nueva y define su orden de visualización en el menú.
- [ ] Publica un banner institucional con fechas de vigencia configuradas.
- [ ] Localiza a un lector en el padrón y verifica su estado de activación.
- [ ] Consulta la bitácora de auditoría y filtra los registros por fecha y usuario.
- [ ] Cierra su sesión administrativa al concluir la actividad.
