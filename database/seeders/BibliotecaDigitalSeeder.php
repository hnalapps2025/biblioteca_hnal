<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Banner;
use App\Models\Book;
use App\Models\BookFile;
use App\Models\Category;
use App\Models\Guide;
use App\Models\Keyword;
use App\Models\Language;
use App\Models\Publisher;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BibliotecaDigitalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. ROLES
        Role::updateOrCreate(['slug' => 'administrador'], [
            'name' => 'Administrador',
            'description' => 'Acceso y control total del panel administrativo institucional.',
        ]);

        Role::updateOrCreate(['slug' => 'lector'], [
            'name' => 'Lector',
            'description' => 'Consulta, visualización y descarga de publicaciones autorizadas.',
        ]);

        // 2. IDIOMAS
        $idiomaEs = Language::firstOrCreate(['code' => 'es'], ['name' => 'Español', 'is_active' => true]);
        $idiomaEn = Language::firstOrCreate(['code' => 'en'], ['name' => 'Inglés', 'is_active' => true]);
        $idiomaQu = Language::firstOrCreate(['code' => 'qu'], ['name' => 'Quechua', 'is_active' => true]);

        // 3. EDITORIALES
        $edInstitucional = Publisher::firstOrCreate(['name' => 'Fondo Editorial Institucional'], [
            'description' => 'Editorial oficial de divulgación científica y asistencial.',
            'country' => 'Perú',
            'website' => 'https://editorial.institucion.gob.pe',
            'is_active' => true,
        ]);

        $edIns = Publisher::firstOrCreate(['name' => 'Instituto Nacional de Salud'], [
            'description' => 'Publicaciones de investigación epidemiológica y biomedicina.',
            'country' => 'Perú',
            'website' => 'https://web.ins.gob.pe',
            'is_active' => true,
        ]);

        $edOps = Publisher::firstOrCreate(['name' => 'Organización Panamericana de la Salud (OPS)'], [
            'description' => 'Normativas técnicas regionales y guías de salud pública.',
            'country' => 'Internacional',
            'website' => 'https://www.paho.org',
            'is_active' => true,
        ]);

        // 4. CATEGORÍAS
        $catClinica = Category::firstOrCreate(['slug' => 'medicina-clinica'], [
            'name' => 'Medicina Clínica',
            'description' => 'Tratados médicos, terapéutica y actualización en ciencias clínicas.',
            'icon' => 'heart',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $catSaludPublica = Category::firstOrCreate(['slug' => 'salud-publica-epidemiologia'], [
            'name' => 'Salud Pública y Epidemiología',
            'description' => 'Estudios poblacionales, prevención, vigilancia epidemiológica y políticas de salud.',
            'icon' => 'globe',
            'display_order' => 2,
            'is_active' => true,
        ]);

        $catCirugia = Category::firstOrCreate(['slug' => 'cirugia-especialidades'], [
            'name' => 'Cirugía y Especialidades',
            'description' => 'Técnicas quirúrgicas, anestesiología y procedimientos asistenciales.',
            'icon' => 'scissors',
            'display_order' => 3,
            'is_active' => true,
        ]);

        $catGuias = Category::firstOrCreate(['slug' => 'guias-manuales-tecnicos'], [
            'name' => 'Guías y Manuales Técnicos',
            'description' => 'Manuales de procedimientos, protocolos institucionales y guías de práctica clínica.',
            'icon' => 'book-open',
            'display_order' => 4,
            'is_active' => true,
        ]);

        $catInvestigacion = Category::firstOrCreate(['slug' => 'bioetica-investigacion'], [
            'name' => 'Bioética e Investigación',
            'description' => 'Metodología de la investigación científica, ensayos clínicos y comités de ética.',
            'icon' => 'academic-cap',
            'display_order' => 5,
            'is_active' => true,
        ]);

        // 5. AUTORES
        $autor1 = Author::firstOrCreate(['first_name' => 'Daniel Alcides', 'last_name' => 'Carrión'], [
            'biography' => 'Mártir de la medicina peruana, pionero de la investigación clínica en verruga peruana.',
            'nationality' => 'Peruana',
            'is_active' => true,
        ]);

        $autor2 = Author::firstOrCreate(['first_name' => 'Laura', 'last_name' => 'Rodríguez Dulanto'], [
            'biography' => 'Primera médica cirujana del Perú, pionera de la salud pública y la ginecología.',
            'nationality' => 'Peruana',
            'is_active' => true,
        ]);

        $autor3 = Author::firstOrCreate(['first_name' => 'Alberto', 'last_name' => 'Hurtado Abadía'], [
            'biography' => 'Investigador eminente en medicina de altura, fisiología respiratoria y salud laboral.',
            'nationality' => 'Peruana',
            'is_active' => true,
        ]);

        $autor4 = Author::firstOrCreate(['first_name' => 'Comité Institucional', 'last_name' => 'de Calidad'], [
            'biography' => 'Equipo multidisciplinario encargado de la estandarización y auditoría de la calidad asistencial.',
            'nationality' => 'Peruana',
            'is_active' => true,
        ]);

        // 6. USUARIOS INICIALES (ADMINISTRADOR Y LECTOR DEMOSTRACIÓN)
        $admin = User::firstOrCreate(['email' => 'admin@institucion.gob.pe'], [
            'name' => 'Administrador',
            'last_name' => 'General',
            'password' => Hash::make('Password123!'),
            'role' => 'ADMINISTRADOR',
            'is_active' => true,
            'email_verified_at' => now(),
            'terms_accepted_at' => now(),
        ]);

        $lector = User::firstOrCreate(['email' => 'lector@institucion.gob.pe'], [
            'name' => 'Carlos',
            'last_name' => 'Mendoza Silva',
            'password' => Hash::make('Password123!'),
            'role' => 'LECTOR',
            'is_active' => true,
            'email_verified_at' => now(),
            'terms_accepted_at' => now(),
        ]);

        // 7. GENERACIÓN DE ARCHIVOS PDF FÍSICOS PROTEGIDOS EN ALMACENAMIENTO PRIVADO
        if (!Storage::disk('private')->exists('books/documents')) {
            Storage::disk('private')->makeDirectory('books/documents');
        }
        if (!Storage::disk('private')->exists('guides/documents')) {
            Storage::disk('private')->makeDirectory('guides/documents');
        }

        // Definición de Libros de Muestra
        $librosSeed = [
            [
                'title' => 'Manual de Procedimientos en Medicina de Altura y Fisiología Respiratoria',
                'synopsis' => 'Compendio integral de protocolos para la evaluación y tratamiento de patologías asociadas a la hipoxia hipobárica, adaptación fisiológica y manejo de pacientes en zonas de altitud.',
                'publisher_id' => $edInstitucional->id,
                'language_id' => $idiomaEs->id,
                'publication_year' => 2024,
                'isbn' => '978-612-4589-11-2',
                'page_count' => 312,
                'document_type' => 'LIBRO',
                'is_featured' => true,
                'autores' => [$autor3->id],
                'categorias' => [$catClinica->id, $catInvestigacion->id],
                'keywords' => ['altura', 'fisiología', 'hipoxia', 'pulmón', 'medicina clínica'],
            ],
            [
                'title' => 'Tratado de Epidemiología Hospitalaria y Vigilancia de Infecciones Asociadas a la Salud',
                'synopsis' => 'Estrategias metodológicas para el control y prevención de infecciones intrahospitalarias, gestión de brotes y uso prudente de antimicrobianos en servicios de alta complejidad.',
                'publisher_id' => $edIns->id,
                'language_id' => $idiomaEs->id,
                'publication_year' => 2025,
                'isbn' => '978-612-4589-22-9',
                'page_count' => 420,
                'document_type' => 'LIBRO',
                'is_featured' => true,
                'autores' => [$autor2->id, $autor4->id],
                'categorias' => [$catSaludPublica->id, $catGuias->id],
                'keywords' => ['epidemiología', 'infecciones', 'hospital', 'prevención', 'salud pública'],
            ],
            [
                'title' => 'Guía de Práctica Clínica para el Manejo de Patologías Tropicales e Infecciosas',
                'synopsis' => 'Protocolos clínicos actualizados para el diagnóstico oportuno y tratamiento especializado de la bartonelosis, leishmaniasis, dengue y enfermedades febriles agudas.',
                'publisher_id' => $edOps->id,
                'language_id' => $idiomaEs->id,
                'publication_year' => 2023,
                'isbn' => '978-92-75-32550-1',
                'page_count' => 195,
                'document_type' => 'GUIA',
                'is_featured' => true,
                'autores' => [$autor1->id],
                'categorias' => [$catClinica->id, $catSaludPublica->id],
                'keywords' => ['tropicales', 'infecciosas', 'bartonelosis', 'diagnóstico', 'terapéutica'],
            ],
            [
                'title' => 'Protocolos de Seguridad Quirúrgica y Gestión del Riesgo en Quirófanos',
                'synopsis' => 'Implementación de listas de chequeo quirúrgico, prevención de eventos adversos, trazabilidad instrumental y seguridad del paciente en el periodo perioperatorio.',
                'publisher_id' => $edInstitucional->id,
                'language_id' => $idiomaEs->id,
                'publication_year' => 2024,
                'isbn' => '978-612-4589-33-6',
                'page_count' => 160,
                'document_type' => 'DOCUMENTO',
                'is_featured' => false,
                'autores' => [$autor4->id],
                'categorias' => [$catCirugia->id, $catGuias->id],
                'keywords' => ['cirugía', 'quirófano', 'seguridad del paciente', 'calidad asistencial'],
            ],
            [
                'title' => 'Fundamentos de Bioética y Buenas Prácticas en Investigación Clínica',
                'synopsis' => 'Normativa ética para la conducción de estudios biomédicos, consentimiento informado en poblaciones vulnerables y funcionamiento de comités institucionales de ética.',
                'publisher_id' => $edIns->id,
                'language_id' => $idiomaEs->id,
                'publication_year' => 2023,
                'isbn' => '978-612-4589-44-3',
                'page_count' => 240,
                'document_type' => 'INVESTIGACION',
                'is_featured' => false,
                'autores' => [$autor2->id, $autor3->id],
                'categorias' => [$catInvestigacion->id],
                'keywords' => ['bioética', 'investigación', 'consentimiento', 'ensayos clínicos'],
            ],
        ];

        foreach ($librosSeed as $b) {
            $slug = Str::slug($b['title']);
            $docFileName = "{$slug}.pdf";
            $docStoragePath = "books/documents/{$docFileName}";

            // Generar PDF físico real si no existe
            if (!Storage::disk('private')->exists($docStoragePath)) {
                $pdfBinary = $this->generarPdfReal($b['title'], 'Repositorio Institucional', $b['synopsis']);
                Storage::disk('private')->put($docStoragePath, $pdfBinary);
            }

            $fileSize = Storage::disk('private')->size($docStoragePath);

            $libro = Book::updateOrCreate(['slug' => $slug], [
                'title' => $b['title'],
                'slug' => $slug,
                'synopsis' => $b['synopsis'],
                'publisher_id' => $b['publisher_id'],
                'language_id' => $b['language_id'],
                'publication_year' => $b['publication_year'],
                'isbn' => $b['isbn'],
                'page_count' => $b['page_count'],
                'document_type' => $b['document_type'],
                'file_path' => $docStoragePath,
                'file_name' => "{$slug}.pdf",
                'file_size_bytes' => $fileSize,
                'mime_type' => 'application/pdf',
                'status' => 'ACTIVO',
                'is_featured' => $b['is_featured'],
                'views_count' => rand(25, 140),
                'downloads_count' => rand(10, 60),
                'published_at' => now()->subDays(rand(5, 60)),
            ]);

            $libro->authors()->sync($b['autores']);
            $libro->categories()->sync($b['categorias']);

            $keywordIds = [];
            foreach ($b['keywords'] as $kw) {
                $kModel = Keyword::firstOrCreate(['slug' => Str::slug($kw)], ['name' => $kw]);
                $keywordIds[] = $kModel->id;
            }
            $libro->keywords()->sync($keywordIds);

            BookFile::updateOrCreate(['book_id' => $libro->id, 'version' => 1], [
                'file_name' => "{$slug}.pdf",
                'original_name' => "{$slug}.pdf",
                'file_path' => $docStoragePath,
                'file_size_bytes' => $fileSize,
                'mime_type' => 'application/pdf',
                'version' => 1,
                'is_current' => true,
            ]);
        }

        // 8. BANNERS
        Banner::updateOrCreate(['title' => 'Catálogo General de Publicaciones 2026'], [
            'description' => 'Acceda libremente a la colección completa de tratados médicos, normativas técnicas y publicaciones científicas del fondo institucional.',
            'button_text' => 'Explorar Catálogo',
            'button_url' => '/catalogo',
            'image_path' => '',
            'display_order' => 1,
            'location' => 'HOME_PRINCIPAL',
            'is_active' => true,
        ]);

        Banner::updateOrCreate(['title' => 'Nuevas Guías Técnicas de Calidad Asistencial'], [
            'description' => 'Consulte los protocolos actualizados de seguridad y vigilancia epidemiológica implementados en los servicios institucionales.',
            'button_text' => 'Ver Novedades',
            'button_url' => '/catalogo?categoria=' . $catGuias->id,
            'image_path' => '',
            'display_order' => 2,
            'location' => 'HOME_PRINCIPAL',
            'is_active' => true,
        ]);

        // 9. GUÍAS INSTITUCIONALES
        $guiaPath = 'guides/documents/guia-usuario-biblioteca.pdf';
        if (!Storage::disk('private')->exists($guiaPath)) {
            $pdfGuia = $this->generarPdfReal(
                'Guía de Uso de la Biblioteca Digital Institucional',
                'Dirección de Tecnologías y Gestión de Información',
                'Este manual detalla los pasos para la búsqueda, visualización y descarga de publicaciones dentro del repositorio institucional.'
            );
            Storage::disk('private')->put($guiaPath, $pdfGuia);
        }

        Guide::updateOrCreate(['slug' => 'guia-usuario-biblioteca'], [
            'title' => 'Manual de Usuario - Plataforma Biblioteca Digital',
            'slug' => 'guia-usuario-biblioteca',
            'description' => 'Guía paso a paso para la consulta de publicaciones, uso del visor interactivo y descarga de documentos institucionales.',
            'category_id' => $catGuias->id,
            'file_path' => $guiaPath,
            'file_name' => 'manual_usuario_biblioteca.pdf',
            'file_size_bytes' => Storage::disk('private')->size($guiaPath),
            'mime_type' => 'application/pdf',
            'display_order' => 1,
            'status' => 'ACTIVO',
            'views_count' => 45,
            'downloads_count' => 18,
        ]);
    }

    /**
     * Genera un binario PDF-1.4 válido estándar sin librerías externas.
     */
    protected function generarPdfReal(string $titulo, string $autor, string $contenido): string
    {
        $tituloSafe = addcslashes(mb_substr($titulo, 0, 80), "()\n\r\\");
        $autorSafe = addcslashes(mb_substr($autor, 0, 80), "()\n\r\\");
        $contenidoSafe = addcslashes(mb_substr($contenido, 0, 200), "()\n\r\\");

        $contentStream = "BT /F1 16 Tf 50 750 Td ({$tituloSafe}) Tj ET\n"
                       . "BT /F1 11 Tf 50 720 Td (Autor / Institucion: {$autorSafe}) Tj ET\n"
                       . "BT /F1 10 Tf 50 670 Td ({$contenidoSafe}) Tj ET\n"
                       . "BT /F1 9 Tf 50 80 Td (Biblioteca Digital Institucional - Documento Oficial de Consulta) Tj ET";
        $streamLen = strlen($contentStream);

        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n",
            "4 0 obj\n<< /Length {$streamLen} >>\nstream\n{$contentStream}\nendstream\nendobj\n",
            "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $xref = [0];
        foreach ($objects as $obj) {
            $xref[] = strlen($pdf);
            $pdf .= $obj;
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 " . count($xref) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < count($xref); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $xref[$i]);
        }
        $pdf .= "trailer\n<< /Size " . count($xref) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }
}
