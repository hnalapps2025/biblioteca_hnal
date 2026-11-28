<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="format-detection" content="telephone=no" />
    <title>Verificación de Correo Electrónico | Hospital Nacional Arzobispo Loayza</title>
    <style type="text/css">
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
        body { margin: 0; padding: 0; width: 100% !important; min-width: 100%; }
        @media only screen and (max-width: 620px) {
            .email-container { width: 100% !important; margin: 0 !important; }
            .content-padding { padding: 24px 18px !important; }
            .header-padding { padding: 28px 18px 24px 18px !important; }
            .footer-padding { padding: 24px 18px !important; }
            .button-cell a { padding: 14px 24px !important; font-size: 14px !important; width: 85% !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased;">

    <!-- TABLA ENVOLVENTE GENERAL -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f1f5f9; padding: 25px 10px;">
        <tr>
            <td align="center">
                <!-- CONTENEDOR PRINCIPAL -->
                <table class="email-container" border="0" cellpadding="0" cellspacing="0" width="600" style="max-width: 600px; width: 100%; background-color: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);">
                    
                    <!-- ENCABEZADO INSTITUCIONAL -->
                    <tr>
                        <td class="header-padding" align="center" style="background-color: #0f172a; padding: 36px 32px 30px 32px; border-bottom: 3px solid #0066cc;">
                            <!-- LOGO INSTITUCIONAL -->
                            <table border="0" cellpadding="0" cellspacing="0" align="center" style="margin: 0 auto 16px auto;">
                                <tr>
                                    <td align="center" style="background-color: #ffffff; border-radius: 14px; padding: 6px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);">
                                        <img src="{{ asset('images/inicio_login.jpg') }}" alt="Hospital Nacional Arzobispo Loayza" width="60" height="60" style="display: block; border-radius: 10px; max-width: 60px; height: auto; border: 0;" />
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- DISTINTIVO INSTITUCIONAL -->
                            <table border="0" cellpadding="0" cellspacing="0" align="center" style="margin-bottom: 10px;">
                                <tr>
                                    <td style="background-color: rgba(14, 165, 233, 0.15); border: 1px solid rgba(56, 189, 248, 0.35); border-radius: 20px; padding: 4px 14px; text-align: center;">
                                        <span style="color: #38bdf8; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; display: inline-block;">
                                            Biblioteca Virtual & Repositorio
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <h1 style="color: #ffffff; font-size: 20px; font-weight: 800; margin: 0 0 6px 0; line-height: 1.3; letter-spacing: -0.3px;">
                                Hospital Nacional Arzobispo Loayza
                            </h1>
                            <p style="color: #94a3b8; font-size: 13px; margin: 0; line-height: 1.4;">
                                Plataforma Oficial de Publicaciones y Consulta Científica
                            </p>
                        </td>
                    </tr>

                    <!-- CUERPO PRINCIPAL DEL CORREO -->
                    <tr>
                        <td class="content-padding" style="padding: 36px 32px; background-color: #ffffff; color: #334155; line-height: 1.6; font-size: 15px;">
                            
                            <!-- SALUDO PERSONALIZADO -->
                            <h2 style="color: #0f172a; font-size: 19px; font-weight: 700; margin: 0 0 16px 0; letter-spacing: -0.3px;">
                                Estimado(a) {{ $nombreCompleto }},
                            </h2>

                            <!-- MENSAJE DE BIENVENIDA -->
                            <p style="margin: 0 0 16px 0; color: #334155; line-height: 1.6;">
                                Le damos una cordial bienvenida a la <strong>Biblioteca del Hospital Nacional Arzobispo Loayza</strong>. Su solicitud de registro para una cuenta de lector institucional ha sido recibida satisfactoriamente con la siguiente dirección de correo electrónico:
                            </p>

                            <!-- CAJA CON CORREO ELECTRÓNICO REGISTRADO -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 24px 0;">
                                <tr>
                                    <td style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 16px; text-align: center;">
                                        <span style="font-family: monospace, Courier, sans-serif; font-size: 14px; color: #0284c7; font-weight: 700;">
                                            {{ $email }}
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <!-- EXPLICACIÓN DE LA IMPORTANCIA DE LA VERIFICACIÓN -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f0f7ff; border-left: 4px solid #0066cc; border-radius: 8px; margin: 0 0 28px 0;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <p style="margin: 0 0 6px 0; font-size: 14px; font-weight: 700; color: #003d7a;">
                                            ¿Por qué es necesario verificar su correo?
                                        </p>
                                        <p style="margin: 0; font-size: 13px; color: #1e3a8a; line-height: 1.55;">
                                            Para garantizar la seguridad de su cuenta y salvaguardar los accesos al acervo bibliográfico institucional, es indispensable validar su identidad. Al confirmar su cuenta, podrá acceder de inmediato al catálogo completo de libros y guías clínicas, descarga de documentos oficiales y consultas en el módulo de investigación científica <strong>PubMed (NCBI)</strong>.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- BOTÓN DE ACCIÓN DESTACADO -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 28px 0 24px 0;">
                                <tr>
                                    <td align="center" class="button-cell">
                                        <table border="0" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td align="center" style="border-radius: 12px; background-color: #0066cc; box-shadow: 0 6px 14px rgba(0, 102, 204, 0.35);">
                                                    <a href="{{ $url }}" target="_blank" style="display: inline-block; padding: 16px 36px; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif; font-size: 15px; font-weight: 700; color: #ffffff; text-decoration: none; border-radius: 12px; letter-spacing: 0.3px; border: 1px solid #0052a3;">
                                                        Verificar Mi Correo Electrónico
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- AVISO DE TIEMPO DE EXPIRACIÓN -->
                            <p style="margin: 0 0 24px 0; font-size: 13px; color: #64748b; text-align: center; line-height: 1.5;">
                                Este enlace de activación es temporal y tiene una validez de <strong>60 minutos</strong> por motivos de seguridad informática.
                            </p>

                            <!-- MENSAJE DE SEGURIDAD / DESESTIMAR -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #fffbeb; border: 1px solid #fef3c7; border-radius: 10px; margin: 0 0 28px 0;">
                                <tr>
                                    <td style="padding: 14px 18px;">
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td valign="top" width="24" style="padding-right: 10px;">
                                                    <span style="font-size: 16px;">🛡️</span>
                                                </td>
                                                <td>
                                                    <p style="margin: 0; font-size: 13px; color: #92400e; line-height: 1.5;">
                                                        <strong>Aviso de Seguridad:</strong> Si usted no solicitó la creación de esta cuenta en la Biblioteca del Hospital Nacional Arzobispo Loayza, puede desestimar este mensaje con total tranquilidad. Su dirección de correo no será vinculada ni activada sin su consentimiento.
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- ENLACE DIRECTO DE CONTINGENCIA -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-top: 1px solid #e2e8f0; padding-top: 22px; margin-top: 10px;">
                                <tr>
                                    <td>
                                        <p style="margin: 0 0 8px 0; font-size: 12px; color: #64748b; line-height: 1.5;">
                                            Si presenta inconvenientes con el botón superior, copie y pegue la siguiente dirección URL directamente en la barra de su navegador web:
                                        </p>
                                        <p style="margin: 0; font-size: 12px; line-height: 1.5; word-break: break-all; background-color: #f8fafc; padding: 10px 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                            <a href="{{ $url }}" target="_blank" style="color: #0066cc; text-decoration: underline;">
                                                {{ $url }}
                                            </a>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <!-- PIE DE PÁGINA INSTITUCIONAL -->
                    <tr>
                        <td class="footer-padding" align="center" style="background-color: #0f172a; padding: 28px 32px; border-top: 1px solid #1e293b; text-align: center;">
                            <p style="margin: 0 0 6px 0; color: #ffffff; font-size: 13px; font-weight: 700; letter-spacing: -0.2px;">
                                Biblioteca - Hospital Nacional Arzobispo Loayza
                            </p>
                            <p style="margin: 0 0 10px 0; color: #94a3b8; font-size: 12px; line-height: 1.5;">
                                Sistema Oficial de Gestión, Consulta y Difusión Bibliográfica<br />
                                Av. Alfonso Ugarte 848, Lima - Perú &bull; Teléfono: (01) 614-4646
                            </p>
                            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 11px; line-height: 1.4;">
                                Este es un mensaje institucional generado automáticamente por el sistema de autenticación.<br />
                                Por favor, no responda a esta dirección de correo electrónico.
                            </p>
                            <p style="margin: 0; color: #475569; font-size: 11px;">
                                &copy; {{ date('Y') }} Hospital Nacional Arzobispo Loayza. Todos los derechos reservados.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>