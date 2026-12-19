<?php

declare(strict_types=1);

namespace App\Models\Noticias;

final class NoticiasModel
{
    public function kicker(): string
    {
        return 'ÚLTIMAS';
    }

    public function title(): string
    {
        return 'Noticias Instituto Superarse';
    }

    /**
     * @return array<int, array{titulo: string, fecha: string, resumen: string, enlace: string, imagen?: string, imagenes?: array<int, string>}>
     */
    public function noticias(): array
    {
        return [
              [
                'titulo' => 'Aniversario Instituto Superarse',
                'fecha' => '2026-12-19',
                'resumen' => 'El Instituto Superarse celebra cada 19 de diciembre su aniversario, conmemorando años de excelencia académica y compromiso con la educación. Este día es una oportunidad para reflexionar sobre nuestros logros, fortalecer nuestra comunidad educativa y renovar nuestro compromiso con la formación integral de nuestros estudiantes.',
                'imagenes' => [
                    asset('assets/img/content/noticias/Aniversario.jpg'),
                ],
                'enlace' => asset('assets/img/content/noticias/Aniversario.jpg'),
            ],
              [
                'titulo' => 'Reunión de la RIESTT',
                'fecha' => '2026-12-19',
                'resumen' => 'El Instituto Superarse fue sede de la reunión de la Red Institutcional de Educación Superior Técnica y Tecnológica (RIESTT), un espacio de colaboración y fortalecimiento académico. Durante este encuentro, se abordaron temas clave para el desarrollo de la educación superior en el país, promoviendo la innovación y la excelencia educativa.',
                'imagenes' => [
                    asset('assets/img/content/noticias/Riest-Evento-1.jpg'),
                ],
                'enlace' => asset('assets/img/content/noticias/Riest-Evento-1.jpg'),
            ],
             [
                'titulo' => 'Novenas comunidad Superarse',
                'fecha' => '2026-12-18',
                'resumen' => '¡Celebremos juntos la alegría de la Navidad! Invitamos a toda nuestra comunidad Superarse a participar en nuestras novenas navideñas, un espacio lleno de tradición, unión y espíritu festivo.',
                'imagenes' => [
                    asset('assets/img/content/noticias/Plantilla-Novena-1.png'),
                    asset('assets/img/content/noticias/Plantilla-Novena-2.png'),
                    asset('assets/img/content/noticias/Plantilla-Novena-3.png'),
                    asset('assets/img/content/noticias/Plantilla-Novena-4.png'),
                    asset('assets/img/content/noticias/Plantilla-Novena-5.png'),
                ],
                'enlace' => asset('assets/img/content/noticias/Plantilla-Novena-1.png'),
            ],
            
            [
                'titulo' => 'Súmate a ayudar en Esmeraldas y Manabí',
                'fecha' => '2026-12-11',
                'resumen' => 'Únete a nuestra campaña de ayuda para las mascotas afectadas en Esmeraldas y Manabí. Estamos recolectando alimento, platos, toallas, insumos de higiene y materiales de resguardo. Tu donación es fundamental para proteger y brindar bienestar a los animalitos que más lo necesitan.',
                'imagen' => asset('assets/img/content/noticias/Ayuda-Esmeraldas-Manabi.jpeg'),
                'enlace' => asset('assets/img/content/noticias/Ayuda-Esmeraldas-Manabi.jpeg'),
            ], 
           
            [
                'titulo' => '1ER SEMINARIO DE SEGURIDAD SALUD Y PREVENCIÓN DE RIESGOS',
                'fecha' => '2026-09-02',
                'resumen' => 'Nos complace invitarles al 1er Seminario de Seguridad, Salud y Prevención de Riesgos, un espacio clave diseñado para promover la cultura del autocuidado y actualizar los conocimientos en bienestar laboral. A través de este encuentro, buscamos fortalecer las competencias técnicas y preventivas de nuestro equipo, garantizando entornos de trabajo mucho más seguros, saludables y eficientes para todos.',
                'imagen' => asset('assets/img/content/noticias/Seminario_noticia.jpg'),
                'enlace' => asset('assets/img/content/noticias/Seminario_noticia.jpg'),
            ],
            [
                'titulo' => 'Cronograma del Proceso de Evaluación Integral Docente',
                'fecha' => '2026-09-01',
                'resumen' => 'Estimados docentes: En esta sección encontrarán las fechas límite y etapas clave del proceso de evaluación. Les invitamos a revisar detenidamente cada fase y a preparar sus requisitos con anticipación. Su participación oportuna es fundamental para el éxito de su trayectoria profesional.',
                'imagen' => asset('assets/img/content/noticias/AutoEvalucion.jpg'),
                'enlace' => asset('assets/img/content/noticias/AutoEvalucion.jpg'),
            ],
            [
                'titulo' => 'Alertas de Fishing',
                'fecha' => '2026-06-25',
                'resumen' => 'El phishing es una de las formas más comunes de fraude digital. Los ciberdelincuentes envían correos electrónicos, mensajes o enlaces falsos haciéndose pasar por empresas o instituciones confiables para obtener contraseñas, datos bancarios e información personal. Se recomienda verificar siempre el remitente, evitar abrir enlaces sospechosos y no compartir información confidencial por medios no seguros.',
                'imagen' => asset('assets/img/content/noticias/ALERTA_SEGURIDAD_INFORMÁTICA_02.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Digital Future',
                'fecha' => '2026-06-23',
                'resumen' => 'Congreso Internacional de impacto 23 y 24 de julio no te lo pierdas.',
                'imagen' => asset('assets/img/content/noticias/Digital_Future_Noticia.jpg'),
                'enlace' => 'https://congresodigitalfuture.superarse.ec/',
            ],
            [
                'titulo' => 'Matriculas Especiales',
                'fecha' => '2026-06-12',
                'resumen' => 'Recuerda que nuestras matriculas especiales son desde el 22 hasta el 28 de junio.',
                'imagen' => asset('assets/img/content/noticias/Matriculas_Especiales.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Matriculas extraordinarias',
                'fecha' => '2026-06-12',
                'resumen' => 'Recuerda que nuestras matriculas extraordinarias son desde el 18 de mayo al 21 de junio.',
                'imagen' => asset('assets/img/content/noticias/PROCESO_EXTRAORDINARIAS_POST.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Convocatoria para la presentación de Proyectos de Vinculación con la sociedad',
                'fecha' => '2026-06-04',
                'resumen' => 'Aplica tus conocimientos en las prácticas Pre-profesionales.',
                'imagen' => asset('assets/img/content/noticias/Vinculacion.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Convocatoria abierta Prácticas-Preprofesionales',
                'fecha' => '2026-06-04',
                'resumen' => 'Aplica tus conocimientos en las prácticas Pre-Profesionales.',
                'imagen' => asset('assets/img/content/noticias/Convocatoria_practicas2026.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Convocatoria Instituto Superarse IDi',
                'fecha' => '2026-06-09',
                'resumen' => 'Convocatoria para la postulación a proyectos de Investigacion, Desarrollo e Innovacion.',
                'imagen' => asset('assets/img/content/noticias/practicasIDI.png'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Plazas disponibles Instituto Geográfico Militar',
                'fecha' => '2026-06-04',
                'resumen' => 'Aplica tus conocimientos en las prácticas Pre-Profesionales.',
                'imagen' => asset('assets/img/content/noticias/Instituto_Militar.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Plazas disponibles Centro de educación los helechos',
                'fecha' => '2026-06-04',
                'resumen' => 'Aplica tus conocimientos en las prácticas Pre-Profesionales.',
                'imagen' => asset('assets/img/content/noticias/Centro_helechos.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Plazas disponibles Hospital Ceravec Sas',
                'fecha' => '2026-06-04',
                'resumen' => 'Aplica tus conocimientos en las prácticas Pre-Profesionales.',
                'imagen' => asset('assets/img/content/noticias/Hospital_Ceravec.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Plazas disponibles Enami',
                'fecha' => '2026-06-04',
                'resumen' => 'Aplica tus conocimientos en las prácticas Pre-Profesionales.',
                'imagen' => asset('assets/img/content/noticias/Enami.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Plazas disponibles Inavet',
                'fecha' => '2026-06-04',
                'resumen' => 'Aplica tus conocimientos en las prácticas Pre-Profesionales.',
                'imagen' => asset('assets/img/content/noticias/Inavet.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Plazas disponibles Nexo Digital Mark',
                'fecha' => '2026-06-04',
                'resumen' => 'Aplica tus conocimientos en las prácticas Pre-Profesionales.',
                'imagen' => asset('assets/img/content/noticias/nexo_digital_mark.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Plazas disponibles Tu Huella Vet',
                'fecha' => '2026-06-04',
                'resumen' => 'Aplica tus conocimientos en las prácticas Pre-Profesionales.',
                'imagen' => asset('assets/img/content/noticias/Tu_huella_vet.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Ceremonia de Graduación 2026',
                'fecha' => '2026-03-07',
                'resumen' => 'Estudiantes celebraron su ceremonia de graduación con familiares y docentes.',
                'imagen' => asset('assets/img/content/noticias/ceremoniaGraduacion2.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Ceremonia de Graduación 2026',
                'fecha' => '2026-03-07',
                'resumen' => 'Estudiantes celebraron su ceremonia de graduación con familiares y docentes.',
                'imagen' => asset('assets/img/content/noticias/ceremoniaGraduacion1.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Congreso AgroVet 2026',
                'fecha' => '2026-02-20',
                'resumen' => 'Se desarrolló el congreso AgroVet con participación de expertos del sector.',
                'imagen' => asset('assets/img/content/noticias/congresoAgroVet.jpg'),
                'enlace' => 'https://agrovet.superarse.ec/',
            ],
            [
                'titulo' => 'Proceso de Acreditación Institucional',
                'fecha' => '2026-03-01',
                'resumen' => 'El instituto continúa su proceso de acreditación para mejorar la calidad académica.',
                'imagen' => asset('assets/img/content/noticias/NOTICIA_ACREDITACIÓN.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Evaluación de Docentes 2026',
                'fecha' => '2026-02-20',
                'resumen' => 'Tu opinión contribuye a mejorar la calidad académica.',
                'imagen' => asset('assets/img/content/noticias/evaluacionDocente.jpg'),
                'enlace' => 'https://site2.q10.com/login?ReturnUrl=%2F&aplentId=610f5afd-3e65-4c60-9932-bff02c235882',
            ],
            [
                'titulo' => 'Evaluación de Docentes AutoEvaluacion 2026',
                'fecha' => '2026-02-21',
                'resumen' => 'Tu opinión contribuye a mejorar la calidad académica.',
                'imagen' => asset('assets/img/content/noticias/evaluacionDocenteAutoevaluacion.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Evaluación de Docentes Heteroevaluación 2026',
                'fecha' => '2026-02-21',
                'resumen' => 'Tu opinión contribuye a mejorar la calidad académica.',
                'imagen' => asset('assets/img/content/noticias/evaluacionDocenteHeteroevaluacion.jpg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Equipo Superarse Conectados',
                'fecha' => '2026-02-01',
                'resumen' => 'Accede y maneja toda tu informacion Académica.',
                'imagen' => asset('assets/img/content/noticias/Arte_Conectados.jpg'),
                'enlace' => 'https://superarse.ec/',
            ],
            [
                'titulo' => 'Encuesta de satisfacción de Becas',
                'fecha' => '2026-03-30',
                'resumen' => '¡Comunidad de estudiantes becarios! ¡Ponte pilas y llena la encuesta de satisfacción de becas! Disponible hasta el 26 de abril, ¡no te quedes fuera!',
                'imagen' => asset('assets/img/content/noticias/becas02.jpg'),
                'enlace' => 'https://forms.office.com/r/8zrn7LxSmk',
            ],
            [
                'titulo' => 'Aprender, Innovar y Emprender',
                'fecha' => '2026-04-17',
                'resumen' => 'El motor de la innovación se enciende en Superarse Tecnológico, donde el aprendizaje deja de ser teoría para convertirse en soluciones tangibles. A través de proyectos basados en retos, nuestros estudiantes transforman su conocimiento en herramientas capaces de impactar positivamente en el mundo real.',
                'imagen' => asset('assets/img/content/noticias/Aprender.jpeg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Reglamento de Políticas de Acción Afirmativa',
                'fecha' => '2026-04-08',
                'resumen' => 'El Jueves 2 de abril nuestra comunidad estudiantil conoció, a través de una socialización de parte de la Coordinación de Bienestar Institucional, el Reglamento de Políticas de Acción Afirmativa y una introducción de la misma con el acceso a becas y ayudas económicas. El aprendizaje de esta normativa nos conduce a ser una comunidad educativa que se fortalece a través de sus principios de igualdad, equidad e inclusión.',
                'imagen' => asset('assets/img/content/noticias/BecasBienestar.jpeg'),
                'enlace' => '#',
            ],
            [
                'titulo' => 'Matriculas Ordinarias',
                'fecha' => '2026-04-19',
                'resumen' => 'Proceso de matrículas ordinarias.',
                'imagen' => asset('assets/img/content/noticias/Mesa de trabajo 3 copia 2MATRÍCULAS ORDINARIAS.jpg'),
                'enlace' => '#',
            ],
        ];
    }
}