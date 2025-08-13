<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>NRC POR CARRERAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSm07SnpJef0486qhLnuZ2cdeRh002iuK6FUUVM"
          crossorigin="anonymous">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7fb;
            padding: 40px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .logo {
            max-height: 80px;
        }

        .title-container {
            text-align: center;
            flex-grow: 1;
        }

        .report-title {
            color: #2c3e50;
            margin-bottom: 0;
        }

        .report-subtitle {
            color: #2980b9;
            font-weight: 600;
            margin-top: 5px;
        }

        .report-date {
            text-align: right;
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        table {
            width: 85%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border: 1px solid #e0e0e0;
        }

        tbody tr:nth-child(even) {
            background-color: #ecf6fd;
        }

        tbody tr:hover {
            background-color: #d6eaf8;
        }

        .footer {
            margin-top: 60px;
            text-align: left;
            width: 85%;
            margin-left: auto;
            margin-right: auto;
        }

        .signature {
            margin-top: 50px;
            border-top: 1px solid #444;
            width: 250px;
            text-align: center;
            padding-top: 5px;
        }

        .print-button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        @media print {
            .print-button {
                display: none;
            }
            body {
                background-color: white;
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="https://via.placeholder.com/100x80.png?text=LOGO" alt="Logo" class="logo">
        <div class="title-container">
            <h1 class="report-title">REPORTE</h1>
            <h2 class="report-subtitle">NRC POR CARRERAS</h2>
        </div>
    </div>

    <p class="report-date">Fecha: {{ $date }}</p>

    <table>
        <thead>
            <tr>
                <th>Carrera</th>
                <th>NRC</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($records as $record)
            <tr>
                <td>{{ $record->carrera->nombre_car }}</td>
                <td>{{ $record->codigo_nrc }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Elaborado por:</strong></p>
        <div class="signature">
            Ing. Nombre Apellido<br>
            Coordinador Académico
        </div>
    </div>

    <button class="print-button" onclick="window.print()">Imprimir / Guardar PDF</button>

</body>
</html>
