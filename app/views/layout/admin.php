<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - FurniStore</title>
    <link href="/assets/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/admin">Admin Panel</a>
            <div>
                <a class="btn btn-sm btn-outline-secondary" href="/admin/logout">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container-fluid mt-4">
        <?= $content ?>
    </main>
</body>
</html>
