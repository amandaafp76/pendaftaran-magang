<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>
        <?= $title ?? 'Sistem Magang'; ?>
    </title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="flex">

        <?= $this->include('layouts/sidebar'); ?>

        <div id="content"
            class="flex-1 flex flex-col min-h-screen ml-64 transition-all duration-300">

            <?= $this->include('layouts/header'); ?>

            <main class="p-6 mt-20">
                <?= $this->renderSection('content'); ?>
            </main>

            <?= $this->include('layouts/footer'); ?>

        </div>

    </div>

</body>

</html>