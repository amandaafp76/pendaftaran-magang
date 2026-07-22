<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $title ?? 'Sistem Magang'; ?>
    </title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <?= $this->include('layouts/sidebar'); ?>

    <div id="overlay"
        class="fixed inset-0 bg-black/50 hidden z-40 md:hidden"></div>

    <div
        id="wrapper"
        class="flex-1 min-h-screen transition-all duration-300 md:ml-64">

        <?= $this->include('layouts/header'); ?>

        <main class="p-4 md:p-6">
            <?= $this->renderSection('content'); ?>
        </main>

        <?= $this->include('layouts/footer'); ?>

    </div>

</body>

</html>