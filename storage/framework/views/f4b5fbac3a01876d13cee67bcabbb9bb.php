<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>KMI rezultatas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-white border-bottom mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">KMI skaičiuoklė</a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    Jūsų rezultatas
                </div>

                <div class="card-body text-center">
                    <p>Svoris: <strong><?php echo e($svoris); ?> kg</strong></p>
                    <p>Ūgis: <strong><?php echo e($ugisCm); ?> cm</strong></p>

                    <h2 class="text-success">
                        KMI: <?php echo e($kmi); ?>

                    </h2>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">
                    KMI normų lentelė
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-dark">
                        <tr>
                            <th>KMI</th>
                            <th>Reikšmė</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>Mažiau nei 18.5</td>
                            <td>Per mažas svoris</td>
                        </tr>
                        <tr>
                            <td>18.5 - 24.9</td>
                            <td>Normalus svoris</td>
                        </tr>
                        <tr>
                            <td>25 - 29.9</td>
                            <td>Antsvoris</td>
                        </tr>
                        <tr>
                            <td>30 ir daugiau</td>
                            <td>Nutukimas</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <a href="/" class="btn btn-secondary mt-4">
                Grįžti į formą
            </a>

        </div>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\kmi-skaiciuokle\resources\views/rezultatas.blade.php ENDPATH**/ ?>