

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Constancia de estudios</title>

    <style>
        @page {
            margin: 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #243746;
            line-height: 1.5;
        }

        .encabezado {
            text-align: center;
            border-bottom: 3px solid #123b50;
            padding-bottom: 12px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #123b50;
        }

        .institucion {
            font-size: 18px;
            font-weight: bold;
            color: #123b50;
        }

        .departamento {
            font-size: 11px;
            color: #64748b;
        }

        .fecha {
         text-align: right;
         margin-top: 15px;
        }

        h1 {
            font-size: 21px;
            color: #123b50;
            text-align: center;
            margin: 20px 0;
        }

        .contenido {
            text-align: justify;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 10px;
            text-align: left;
        }

        th {
            width: 35%;
            background-color: #f1f5f9;
            color: #123b50;
        }

        .firma {
             text-align: center;
            margin-top: 35px;
            page-break-inside: avoid;
        }

        .linea-firma {
            width: 65%;
            margin: 0 auto;
            border-top: 1px solid #243746;
            padding-top: 10px;
        }

        .pie {
            margin-top: 25px;
            border-top: 1px solid #cbd5e1;
            padding-top: 10px;
            text-align: center;
            font-size: 9px;
            color: #64748b;
        }
    </style>
</head>

<body>

    <div class="encabezado">
        <div class="logo">SA</div>

        <div class="institucion">
            Servicio Académico
        </div>

        <div class="departamento">
            Departamento de Control Escolar
        </div>
    </div>

    <div class="fecha">
        Fecha de expedición: {{ $fecha }}
    </div>

    <h1>CONSTANCIA DE ESTUDIOS</h1>

    <div class="contenido">

        <p><strong>A QUIEN CORRESPONDA:</strong></p>

        <p>
            Por medio de la presente se hace constar que
            <strong>{{ $nombreCompleto }}</strong>,
            con matrícula
            <strong>{{ $alumno->matricula }}</strong>,
            cuenta con una inscripción activa en el ciclo
            escolar vigente, conforme a los registros
            del sistema académico.
        </p>

        <table>
            <tbody>

                <tr>
                    <th>Nombre del alumno</th>
                    <td>{{ $nombreCompleto }}</td>
                </tr>

                <tr>
                    <th>Matrícula</th>
                    <td>{{ $alumno->matricula }}</td>
                </tr>

                <tr>
                    <th>Grado y grupo</th>
                    <td>
                        {{ $grupo->grado }}°
                        {{ $grupo->nombre_grupo }}
                    </td>
                </tr>

                <tr>
                    <th>Ciclo escolar</th>
                    <td>{{ $ciclo->nombre }}</td>
                </tr>

                <tr>
                    <th>Estado de inscripción</th>
                    <td>{{ $inscripcion->estatus }}</td>
                </tr>

            </tbody>
        </table>

        <p>
            Se extiende la presente constancia para los
            fines que al interesado convengan.
        </p>

    </div>

    <div class="firma">

        <strong>ATENTAMENTE</strong>

        <div style="height:30px;"></div>

        <div class="linea-firma">
            Autoridad de Control Escolar
            <br>
            Firma y sello
        </div>

    </div>

    <div class="pie">
        Documento generado mediante el Sistema Académico.
        <br>
        Referencia de inscripción: {{ $inscripcion->id }}
        <br>
        Documento de demostración sujeto a validación institucional.
    </div>

</body>

</html>
