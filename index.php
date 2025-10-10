<?php
require_once 'data.php';
?>

<!DOCTYPE html>
<html lang="pt_br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Wise</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-950 text-stone-200">
    <header class="bg-stone-900">
        <nav class="mx-auto max-w-screen-lg flex justify-between py-4">
            <div class="font-bold text-xl tracking-widest">Book Wise</div>
            <ul class="flex space-x-4 font-bold">
                <li>
                    <a href="/" class="text-lime-500">Explorar</a>
                </li>
                <li>
                    <a href="/my-books.php" class="hover:underline">Meus Livros</a>
                </li>
            </ul>
            <ul>
                <li>
                    <a href="/login.php" class="hover:underline">Fazer Login</a>
                </li>
            </ul>
        </nav>
    </header>

    <main class="mx-auto max-w-screen-lg space-y-6">
        <form class="flex w-full space-x-2 mt-6">
            <input
                type="text"
                class="border-stone-800 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1"
                placeholder="Pesquisar..."
                name="search" />
            <button type="submit">🔎</button>
        </form>

        <!-- Book List -->
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($books as $book): ?>
                <!-- Book Card -->
                <div class="p-2 border-stone-800 border-2 bg-stone-900 rounded">
                    <div class="flex">
                        <div class="w-1/3"><img src="<?= $book['image'] ?>" alt="<?= $book['title'] ?>" class="w-full h-auto rounded" /></div>
                        <div class="space-y-1">
                            <a href="/book.php?id=<?= $book['id'] ?>" class="font-semibold hover:underline"><?= $book['title'] ?></a>
                            <div class="text-xs italic"><?= $book['author'] ?></div>
                            <div class="text-xs italic">⭐⭐⭐⭐⭐(<?= $book['reviews'] ?> avaliações)</div>
                        </div>
                    </div>
                    <div class="text-sm mt-2"><?= $book['description'] ?></div>
                </div>
                <!-- Fim do Card do Livro -->
            <?php endforeach; ?>
        </section>
    </main>
</body>

</html>