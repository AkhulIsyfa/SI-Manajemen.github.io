<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title><?= isset($title) ? $title : 'Presensi' ?></title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
        rel="stylesheet" />
</head>

<body>
    <div class="container"><?= $this->renderSection('content') ?></div>
</body>

</html>