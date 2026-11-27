<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuración NCBI Entrez E-utilities (PubMed)
    |--------------------------------------------------------------------------
    |
    | Endpoints y credenciales oficiales para la integración con los servicios
    | de la Biblioteca Nacional de Medicina (NLM / NCBI).
    |
    */
    'base_url' => env('NCBI_BASE_URL', 'https://eutils.ncbi.nlm.nih.gov/entrez/eutils/'),

    // API Key oficial de NCBI (opcional: eleva el límite de 3 a 10 req/s)
    'api_key' => env('NCBI_API_KEY', null),

    // Correo institucional y nombre de herramienta requeridos por las políticas de NCBI
    'email' => env('NCBI_EMAIL', 'biblioteca@hospital.gob.pe'),
    'tool' => env('NCBI_TOOL', 'hospital_biblioteca_virtual'),

    // Tiempo de espera (segundos) y reintentos para solicitudes HTTP
    'timeout' => (int) env('NCBI_TIMEOUT', 15),
    'retry_attempts' => 2,
    'retry_delay_ms' => 250,

    // Verificación SSL (útil en entornos hospitalarios con proxies de inspección)
    'verify_ssl' => env('NCBI_VERIFY_SSL', false),

    // Tiempo de vida de caché (en segundos) para búsquedas y artículos
    'cache_ttl' => (int) env('NCBI_CACHE_TTL', 3600),

    // Límite de solicitudes por segundo (3 sin API key, 10 con API key)
    'rate_limit_per_second' => env('NCBI_API_KEY') ? 10 : 3,

    /*
    |--------------------------------------------------------------------------
    | Especialidades Médicas Sugeridas para Entorno Hospitalario
    |--------------------------------------------------------------------------
    */
    'specialties' => [
        'medicina_interna' => [
            'nombre' => 'Medicina Interna',
            'mesh' => '("Internal Medicine"[MeSH Terms] OR "internal medicine"[Title/Abstract])',
            'icono' => 'stethoscope',
        ],
        'cardiologia' => [
            'nombre' => 'Cardiología',
            'mesh' => '("Cardiology"[MeSH Terms] OR "Cardiovascular Diseases"[MeSH Terms] OR "cardiology"[Title/Abstract] OR "cardiovascular"[Title/Abstract])',
            'icono' => 'heart',
        ],
        'neurologia' => [
            'nombre' => 'Neurología',
            'mesh' => '("Neurology"[MeSH Terms] OR "Nervous System Diseases"[MeSH Terms] OR "neurology"[Title/Abstract] OR "neurological"[Title/Abstract])',
            'icono' => 'brain',
        ],
        'pediatria' => [
            'nombre' => 'Pediatría',
            'mesh' => '("Pediatrics"[MeSH Terms] OR "pediatrics"[Title/Abstract] OR "pediatric"[Title/Abstract] OR "children"[Title/Abstract])',
            'icono' => 'child',
        ],
        'ginecologia_obstetricia' => [
            'nombre' => 'Ginecología y Obstetricia',
            'mesh' => '("Obstetrics and Gynecology Department, Hospital"[MeSH Terms] OR "Gynecology"[MeSH Terms] OR "Obstetrics"[MeSH Terms] OR "gynecology"[Title/Abstract] OR "obstetrics"[Title/Abstract])',
            'icono' => 'female',
        ],
        'oncologia' => [
            'nombre' => 'Oncología',
            'mesh' => '("Medical Oncology"[MeSH Terms] OR "Neoplasms"[MeSH Terms] OR "oncology"[Title/Abstract] OR "cancer"[Title/Abstract])',
            'icono' => 'ribbon',
        ],
        'cirugia' => [
            'nombre' => 'Cirugía',
            'mesh' => '("General Surgery"[MeSH Terms] OR "Surgical Procedures, Operative"[MeSH Terms] OR "surgery"[Title/Abstract] OR "surgical"[Title/Abstract])',
            'icono' => 'scalpel',
        ],
        'enfermeria' => [
            'nombre' => 'Enfermería',
            'mesh' => '("Nursing"[MeSH Terms] OR "nursing"[Title/Abstract] OR "nurse"[Title/Abstract])',
            'icono' => 'user-nurse',
        ],
        'medicina_intensiva' => [
            'nombre' => 'Medicina Intensiva (UCI)',
            'mesh' => '("Critical Care"[MeSH Terms] OR "Intensive Care Units"[MeSH Terms] OR "critical care"[Title/Abstract] OR "intensive care"[Title/Abstract] OR "ICU"[Title/Abstract])',
            'icono' => 'procedures',
        ],
        'infectologia' => [
            'nombre' => 'Infectología',
            'mesh' => '("Infectious Disease Medicine"[MeSH Terms] OR "Communicable Diseases"[MeSH Terms] OR "infectious diseases"[Title/Abstract] OR "infection"[Title/Abstract])',
            'icono' => 'virus',
        ],
        'salud_publica' => [
            'nombre' => 'Salud Pública',
            'mesh' => '("Public Health"[MeSH Terms] OR "public health"[Title/Abstract] OR "epidemiology"[Title/Abstract])',
            'icono' => 'globe-americas',
        ],
        'emergencias' => [
            'nombre' => 'Emergencias y Desastres',
            'mesh' => '("Emergency Medicine"[MeSH Terms] OR "Emergencies"[MeSH Terms] OR "emergency"[Title/Abstract] OR "critical medicine"[Title/Abstract])',
            'icono' => 'ambulance',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tipos de Publicación Científica Médica
    |--------------------------------------------------------------------------
    */
    'publication_types' => [
        'clinical_trial' => [
            'nombre' => 'Ensayo Clínico',
            'filter' => '"clinical trial"[Publication Type]',
        ],
        'rct' => [
            'nombre' => 'Ensayo Controlado Aleatorizado (RCT)',
            'filter' => '"randomized controlled trial"[Publication Type]',
        ],
        'review' => [
            'nombre' => 'Revisión (Review)',
            'filter' => '"review"[Publication Type]',
        ],
        'systematic_review' => [
            'nombre' => 'Revisión Sistemática',
            'filter' => '"systematic review"[Publication Type]',
        ],
        'meta_analysis' => [
            'nombre' => 'Metaanálisis',
            'filter' => '"meta analysis"[Publication Type]',
        ],
        'case_report' => [
            'nombre' => 'Reporte de Caso',
            'filter' => '"case reports"[Publication Type]',
        ],
        'guideline' => [
            'nombre' => 'Guía de Práctica Clínica',
            'filter' => '"practice guideline"[Publication Type]',
        ],
        'journal_article' => [
            'nombre' => 'Artículo de Revista Médica',
            'filter' => '"journal article"[Publication Type]',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Opciones de Ordenamiento
    |--------------------------------------------------------------------------
    */
    'sort_options' => [
        'relevance' => 'Relevancia',
        'pub_date' => 'Más Recientes (Fecha de Publicación)',
    ],
];
