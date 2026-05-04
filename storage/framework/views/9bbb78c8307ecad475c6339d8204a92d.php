<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>KMI skaičiuoklė</title>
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
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Įveskite duomenis
                </div>

                <div class="card-body">
                    <form method="POST" action="/rezultatas">
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label class="form-label">Svoris (kg)</label>
                            <input type="number" step="0.1" name="svoris" class="form-control" placeholder="Pvz. 75" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ūgis (cm)</label>
                            <input type="number" step="0.1" name="ugis" class="form-control" placeholder="Pvz. 180" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Apskaičiuoti KMI
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\kmi-skaiciuokle\resources\views/forma.blade.php ENDPATH**/ ?>