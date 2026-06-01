<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Tasas de Cambio - BCV</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #f0f2f5;
        }
        .widget-card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .widget-card .card-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .widget-icon {
            font-size: 3rem;
            opacity: 0.5;
        }
        .rate-value {
            font-size: 2.5rem;
            font-weight: 700;
        }
        .rate-currency {
            font-size: 1.25rem;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <?php
    date_default_timezone_set('America/Caracas');
    require_once __DIR__ . '/config/database.php';

    // Get the latest rate for the widgets
    $stmt = $pdo->query("SELECT * FROM exchange_rates ORDER BY rate_date DESC LIMIT 1");
    $latest_rate = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fa-solid fa-chart-line"></i> Dashboard BCV</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#consultas">Consultas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#api-docs">Documentación</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <!-- Widgets Section -->
        <section id="widgets" class="mb-4">
            <div class="row">
                <!-- USD Widget -->
                <div class="col-md-6 mb-4">
                    <div class="card widget-card">
                        <div class="card-body">
                            <div>
                                <div class="rate-currency">Dólar (USD)</div>
                                <div class="rate-value text-success">
                                    <?php echo $latest_rate ? number_format($latest_rate['usd_rate'], 2, ',', '.') : 'N/A'; ?>
                                </div>
                                <div class="text-muted">
                                    Fecha: <?php echo $latest_rate ? date('d/m/Y', strtotime($latest_rate['rate_date'])) : 'N/A'; ?>
                                </div>
                            </div>
                            <i class="fa-solid fa-dollar-sign widget-icon text-success"></i>
                        </div>
                    </div>
                </div>

                <!-- EUR Widget -->
                <div class="col-md-6 mb-4">
                    <div class="card widget-card">
                        <div class="card-body">
                            <div>
                                <div class="rate-currency">Euro (EUR)</div>
                                <div class="rate-value text-primary">
                                    <?php echo $latest_rate ? number_format($latest_rate['eur_rate'], 2, ',', '.') : 'N/A'; ?>
                                </div>
                                <div class="text-muted">
                                    Fecha: <?php echo $latest_rate ? date('d/m/Y', strtotime($latest_rate['rate_date'])) : 'N/A'; ?>
                                </div>
                            </div>
                            <i class="fa-solid fa-euro-sign widget-icon text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Chart Section -->
        <section id="chart-section" class="mb-5">
            <div class="card widget-card">
                <div class="card-header bg-white">
                    <i class="fa-solid fa-chart-area me-2"></i> Variación de Tasas (Últimos 30 días)
                </div>
                <div class="card-body">
                    <canvas id="ratesChart"></canvas>
                </div>
            </div>
        </section>

        <!-- Consultas Section -->
        <section id="consultas" class="mb-5">
            <div class="card widget-card">
                <div class="card-header bg-white">
                    <i class="fa-solid fa-magnifying-glass-dollar"></i> Consultas Específicas
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="date-tab" data-bs-toggle="tab" data-bs-target="#date-tab-pane" type="button" role="tab" aria-controls="date-tab-pane" aria-selected="true">Por Fecha</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="range-tab" data-bs-toggle="tab" data-bs-target="#range-tab-pane" type="button" role="tab" aria-controls="range-tab-pane" aria-selected="false">Por Rango de Fechas</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active p-3" id="date-tab-pane" role="tabpanel" aria-labelledby="date-tab" tabindex="0">
                            <form id="search-date-form" class="row g-3 align-items-end">
                                <div class="col-md">
                                    <label for="search-date" class="form-label">Seleccione una fecha</label>
                                    <input type="date" class="form-control" id="search-date" required>
                                </div>
                                <div class="col-md-auto">
                                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Buscar</button>
                                </div>
                            </form>
                            <div id="date-result-container" class="mt-4"></div>
                        </div>
                        <div class="tab-pane fade p-3" id="range-tab-pane" role="tabpanel" aria-labelledby="range-tab" tabindex="0">
                            <form id="search-range-form" class="row g-3 align-items-end">
                                <div class="col-md">
                                    <label for="start-date" class="form-label">Fecha de Inicio</label>
                                    <input type="date" class="form-control" id="start-date" required>
                                </div>
                                <div class="col-md">
                                    <label for="end-date" class="form-label">Fecha de Fin</label>
                                    <input type="date" class="form-control" id="end-date" required>
                                </div>
                                <div class="col-md-auto">
                                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Buscar</button>
                                </div>
                            </form>
                            <div id="range-result-container" class="mt-4"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- API Docs Section -->
        <section id="api-docs" class="mb-5">
            <div class="accordion" id="apiDocsAccordion">
                <div class="accordion-item widget-card">
                    <h2 class="accordion-header" id="headingApiDocs">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseApiDocs" aria-expanded="false" aria-controls="collapseApiDocs">
                            <i class="fa-solid fa-book me-2"></i> Documentación de la API
                        </button>
                    </h2>
                    <div id="collapseApiDocs" class="accordion-collapse collapse" aria-labelledby="headingApiDocs" data-bs-parent="#apiDocsAccordion">
                        <div class="accordion-body">
                           <!-- ... Contenido de la documentación ... -->
                           <h2 class="h4"># BCV API</h2>
                            <p>Esta API proporciona las tasas de cambio del Banco Central de Venezuela (BCV).</p>

                            <h3 class="h5">## Endpoints</h3>

                            <h4 class="h6">### Obtener la última tasa de cambio</h4>
                            <p>Recupera la tasa de cambio más reciente.</p>
                            <ul>
                                <li><strong>URL</strong>: <code>/api/latest.php</code></li>
                                <li><strong>Método</strong>: <code>GET</code></li>
                                <li><strong>Respuesta de éxito</strong>:
                                    <pre><code>{ "rate_date": "YYYY-MM-DD", "usd_rate": "XX.XX", "eur_rate": "XX.XX" }</code></pre>
                                </li>
                            </ul>

                            <h4 class="h6">### Obtener la tasa de cambio por fecha</h4>
                            <p>Recupera la tasa de cambio para una fecha específica.</p>
                            <ul>
                                <li><strong>URL</strong>: <code>/api/date.php?date=YYYY-MM-DD</code></li>
                                <li><strong>Método</strong>: <code>GET</code></li>
                            </ul>

                            <h4 class="h6">### Obtener tasas de cambio por rango de fechas</h4>
                            <p>Recupera las tasas de cambio para un rango de fechas.</p>
                            <ul>
                                <li><strong>URL</strong>: <code>/api/range.php?start=YYYY-MM-DD&end=YYYY-MM-DD</code></li>
                                <li><strong>Método</strong>: <code>GET</code></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="py-3 my-4">
        <p class="text-center text-muted">Desarrollado con <i class="fa-solid fa-heart text-danger"></i></p>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Chart.js implementation
        const ctx = document.getElementById('ratesChart').getContext('2d');
        let ratesChart;

        const today = new Date();
        const endDate = today.toISOString().split('T')[0];
        today.setDate(today.getDate() - 30);
        const startDate = today.toISOString().split('T')[0];

        fetch(`api/range.php?from=${startDate}&to=${endDate}`)
            .then(response => response.json())
            .then(data => {
                if (data.error || data.length === 0) {
                    console.error('Could not fetch chart data.');
                    return;
                }

                const labels = data.map(item => new Date(item.rate_date).toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit' }));
                const usdData = data.map(item => parseFloat(item.usd_rate));
                const eurData = data.map(item => parseFloat(item.eur_rate));

                ratesChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'USD',
                            data: usdData,
                            borderColor: 'rgba(25, 135, 84, 1)',
                            backgroundColor: 'rgba(25, 135, 84, 0.1)',
                            fill: true,
                            tension: 0.3
                        }, {
                            label: 'EUR',
                            data: eurData,
                            borderColor: 'rgba(13, 110, 253, 1)',
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            fill: true,
                            tension: 0.3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: false
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching chart data:', error));

        // Form submissions (date and range)
        document.getElementById('search-date-form').addEventListener('submit', function(event) {
            event.preventDefault();
            const date = document.getElementById('search-date').value;
            const resultContainer = document.getElementById('date-result-container');
            resultContainer.innerHTML = `<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div>`;

            fetch(`api/date.php?date=${date}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        resultContainer.innerHTML = `<div class="alert alert-danger mt-3">${data.error}</div>`;
                        return;
                    }
                    const table = `<table class="table table-sm table-bordered mt-3"><thead><tr><th>Moneda</th><th>Valor</th></tr></thead><tbody>
                        <tr><td>USD</td><td>${parseFloat(data.usd_rate).toLocaleString('es-ES', { style: 'currency', currency: 'VES' })}</td></tr>
                        <tr><td>EUR</td><td>${parseFloat(data.eur_rate).toLocaleString('es-ES', { style: 'currency', currency: 'VES' })}</td></tr>
                    </tbody></table>`;
                    resultContainer.innerHTML = table;
                })
                .catch(error => {
                    resultContainer.innerHTML = `<div class="alert alert-danger mt-3">Ocurrió un error.</div>`;
                    console.error('Error:', error);
                });
        });

        document.getElementById('search-range-form').addEventListener('submit', function(event) {
            event.preventDefault();
            const startDate = document.getElementById('start-date').value;
            const endDate = document.getElementById('end-date').value;
            const resultContainer = document.getElementById('range-result-container');
            resultContainer.innerHTML = `<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div>`;

            fetch(`api/range.php?from=${startDate}&to=${endDate}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error || data.length === 0) {
                        resultContainer.innerHTML = `<div class="alert alert-warning mt-3">No se encontraron datos para ese rango.</div>`;
                        return;
                    }
                    let table = '<table class="table table-sm table-bordered table-striped mt-3"><thead><tr><th>Fecha</th><th>USD</th><th>EUR</th></tr></thead><tbody>';
                    data.forEach(item => {
                        table += `<tr>
                            <td>${new Date(item.rate_date).toLocaleDateString('es-ES', { timeZone: 'UTC' })}</td>
                            <td>${parseFloat(item.usd_rate).toLocaleString('es-ES', { minimumFractionDigits: 2 })}</td>
                            <td>${parseFloat(item.eur_rate).toLocaleString('es-ES', { minimumFractionDigits: 2 })}</td>
                        </tr>`;
                    });
                    table += '</tbody></table>';
                    resultContainer.innerHTML = table;
                })
                .catch(error => {
                    resultContainer.innerHTML = `<div class="alert alert-danger mt-3">Ocurrió un error.</div>`;
                    console.error('Error:', error);
                });
        });
    });
    </script>
</body>
</html>

