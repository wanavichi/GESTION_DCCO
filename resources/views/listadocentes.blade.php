<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LISTA DE DOCENTES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSm07SnpJef0486qhLnuZ2cdeRh002iuK6FUUVM"
          crossorigin="anonymous">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f4f8;
            padding: 40px;
        }

        .report-title {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 0;
        }

        .report-subtitle {
            text-align: center;
            color: #16a085;
            font-weight: 500;
            margin-bottom: 30px;
        }

        .report-date {
            text-align: right;
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        th {
            background-color: #1abc9c;
            color: white;
            font-weight: 600;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border: 1px solid #dcdde1;
        }

        tbody tr:nth-child(even) {
            background-color: #ecf9f6;
        }

        tbody tr:hover {
            background-color: #d1f2eb;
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
    <h2 class="report-subtitle">LISTA DE DOCENTES</h2>

    <p class="report-date">Fecha: {{ $date }}</p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($records as $record)
                <tr>
                    <td>{{ $record->nombre_doc }}</td>
                    <td>{{ $record->apellido_doc }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
