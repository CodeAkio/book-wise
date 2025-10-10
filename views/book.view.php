<?= $book["title"] ?>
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