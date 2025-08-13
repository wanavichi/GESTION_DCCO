<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>DOCENTES ENCARGADOS DE ÁREA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSm07SnpJef0486qhLnuZ2cdeRh002iuK6FUUVM"
          crossorigin="anonymous">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f9f4;
            padding: 40px;
        }

        .report-title {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 0;
        }

        .report-subtitle {
            text-align: center;
            color: #27ae60;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .report-date {
            text-align: right;
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        th {
            background-color: #2ecc71;
            color: white;
            font-weight: bold;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border: 1px solid #e0e0e0;
        }

        tbody tr:nth-child(even) {
            background-color: #eafaf1;
        }

        tbody tr:hover {
            background-color: #d4f4dd;
        }

        @media print {
            body {
                background-color: white;
                padding: 0;
            }
            .report-date {
                text-align: left;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>

    <h1 class="report-title">REPORTE</h1>
    <h2 class="report-subtitle">COORDINADORES DE ÁREA</h2>

    <p class="report-date">Fecha: {{ $date }}</p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Área de Conocimiento</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($records as $record)
            <tr>
                <td>{{ $record->docente->nombre_doc }}</td>
                <td>{{ $record->docente->apellido_doc }}</td>
                <td>{{ $record->area_conocimiento->nombre_are }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
