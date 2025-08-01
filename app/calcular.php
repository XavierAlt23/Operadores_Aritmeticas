<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RESULTADO DE OPERACIONES ARITMETICAS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #232526 0%, #414345 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-custom {
            background: rgba(34, 40, 49, 0.97);
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            padding: 2.5rem 2rem;
            max-width: 800px;
            margin: auto;
            animation: fadeIn 1s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .result-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .alert {
            border-radius: 1rem;
            text-align: center;
            transition: transform 0.2s;
            min-height: 160px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            position: relative;
            user-select: none;
        }

        .alert .result-value {
            display: none;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .alert.show-result .result-value {
            display: block;
            opacity: 1;
            animation: fadeInResult 0.3s;
        }

        .alert .result-label {
            margin-bottom: 0;
        }

        @keyframes fadeInResult {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .btn-danger {
            font-size: 1.2rem;
            padding: 0.7rem 2rem;
            border-radius: 2rem;
            transition: background 0.2s, transform 0.2s;
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.15);
        }

        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px) scale(1.03);
        }

        .main-title {
            letter-spacing: 2px;
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 1.2rem;
        }

        .subtitle {
            font-size: 1.1rem;
            color: #adb5bd;
        }
    </style>
</head>

<body>
    <div class="card-custom">
        <h1 class="text-center main-title mb-2 text-white">
            <i class="fa-solid fa-calculator"></i> RESULTADO DE OPERACIONES BÁSICAS
        </h1>
        <p class="text-center subtitle mb-4">Tus resultados se muestran a continuación</p>
        <hr class="mb-4">

        <!-- capturar valores del formulario -->
        <?php
        $numero_uno = $_GET['txt_numero_uno'];
        $numero_dos = $_GET['txt_numero_dos'];

        // realizar operaciones aritmeticas
        $suma = $numero_uno + $numero_dos;
        $resta = $numero_uno - $numero_dos;
        $multiplicacion = $numero_uno * $numero_dos;
        $division = $numero_dos != 0 ? $numero_uno / $numero_dos : 0;
        $division_formateada = $numero_dos != 0 ? number_format($division, 4) : '0';
        ?>

        <div class="row mb-4">
            <div class="col-6 text-end">
                <h4 class="text-info">Número uno:</h4>
            </div>
            <div class="col-6 text-start">
                <h4 class="text-light"><?php echo $numero_uno; ?></h4>
            </div>
            <div class="col-6 text-end">
                <h4 class="text-info">Número dos:</h4>
            </div>
            <div class="col-6 text-start">
                <h4 class="text-light"><?php echo $numero_dos; ?></h4>
            </div>
        </div>
        <hr class="mb-4">

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="alert alert-primary shadow-sm" onclick="toggleResult(this)">
                    <div class="result-icon text-primary"><i class="fa-solid fa-plus"></i></div>
                    <strong class="result-label">La suma</strong>
                    <h4 class="mt-2 result-value"><?php echo $suma; ?></h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="alert alert-secondary shadow-sm" onclick="toggleResult(this)">
                    <div class="result-icon text-secondary"><i class="fa-solid fa-minus"></i></div>
                    <strong class="result-label">La resta</strong>
                    <h4 class="mt-2 result-value"><?php echo $resta; ?></h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="alert alert-success shadow-sm" onclick="toggleResult(this)">
                    <div class="result-icon text-success"><i class="fa-solid fa-xmark"></i></div>
                    <strong class="result-label">La multiplicación</strong>
                    <h4 class="mt-2 result-value"><?php echo $multiplicacion; ?></h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="alert alert-warning shadow-sm" onclick="toggleResult(this)">
                    <div class="result-icon text-warning"><i class="fa-solid fa-divide"></i></div>
                    <strong class="result-label">La división</strong>
                    <h4 class="mt-2 result-value"><?php echo $division_formateada; ?></h4>
                </div>
            </div>
        </div>
        <div class="d-grid gap-2">
            <a href="/PRY_OperadoresArtimeticos/index.html" class="btn btn-danger">
                <i class="fa-solid fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
    <script>
        function toggleResult(element) {
            element.classList.toggle('show-result');
        }
    </script>
</body>

</html>