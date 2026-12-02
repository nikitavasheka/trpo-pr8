<p><a href="/catalog">← Назад в каталог</a></p>
<article class="card"><h1><?= e($product->name) ?></h1><p>Артикул: <?= $product->id ?></p><p>Категория: <?= e($categories[$product->categoryId]->name ?? 'Без категории') ?></p><h2><?= e($product->formattedPrice()) ?> ₽</h2><p><?= $product->stock ? 'В наличии: ' . $product->stock : 'Нет в наличии' ?></p></article>
