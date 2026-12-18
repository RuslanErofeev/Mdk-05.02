<?php
// ЗАДАНИЕ 1: Массив товаров (10 товаров в 4 категориях с готовыми фото)
$categories = ['Нитки', 'Пуговицы', 'Молнии', 'Кнопки и люверсы'];

$products = [
    [
        'name' => 'Нитки армированные 45ЛЛ (белые)',
        'category' => 'Нитки',
        'price' => 45,
        'brand' => 'Гамма',
        'imageUrl' => '',
        'stock' => true,
        'offer' => 'Скидка 10%'
    ],
    [
        'name' => 'Нитки мулине хлопковые (набор)',
        'category' => 'Нитки',
        'price' => 180,
        'brand' => 'DMC',
        'imageUrl' => '',
        'stock' => true,
        'offer' => ''
    ],
    [
        'name' => 'Нитки джинсовые особо прочные',
        'category' => 'Нитки',
        'price' => 95,
        'brand' => 'Gutermann',
        'imageUrl' => '',
        'stock' => false,
        'offer' => ''
    ],
    [
        'name' => 'Пуговицы рубашечные перламутр (10 шт)',
        'category' => 'Пуговицы',
        'price' => 120,
        'brand' => 'Prym',
        'imageUrl' => '',
        'stock' => true,
        'offer' => 'Хит продаж'
    ],
    [
        'name' => 'Пуговицы пальтовые деревянные (4 шт)',
        'category' => 'Пуговицы',
        'price' => 210,
        'brand' => 'Hemline',
        'imageUrl' => '',
        'stock' => true,
        'offer' => 'Скидка 15%'
    ],
    [
        'name' => 'Пуговицы джинсовые металлические',
        'category' => 'Пуговицы',
        'price' => 150,
        'brand' => 'Гамма',
        'imageUrl' => '',
        'stock' => false,
        'offer' => ''
    ],
    [
        'name' => 'Пуговицы детские «Мишки»',
        'category' => 'Пуговицы',
        'price' => 85,
        'brand' => 'Астра',
        'imageUrl' => '',
        'stock' => true,
        'offer' => ''
    ],
    [
        'name' => 'Молния потайная 20 см (черная)',
        'category' => 'Молнии',
        'price' => 40,
        'brand' => 'YKK',
        'imageUrl' => '',
        'stock' => true,
        'offer' => ''
    ],
    [
        'name' => 'Молния тракторная разъемная 60 см',
        'category' => 'Молнии',
        'price' => 260,
        'brand' => 'YKK',
        'imageUrl' => '',
        'stock' => true,
        'offer' => 'Скидка 20%'
    ],
    [
        'name' => 'Молния металлическая обувная 18 см',
        'category' => 'Молнии',
        'price' => 140,
        'brand' => 'SBS',
        'imageUrl' => '',
        'stock' => false,
        'offer' => ''
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Интернет-магазин швейной фурнитуры</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.5; margin: 20px; }
        h2 { border-bottom: 2px solid #333; padding-bottom: 5px; margin-top: 30px; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; vertical-align: middle; }
        th { background-color: #f2f2f2; }
        .thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; display: block; }
        .card { border: 1px solid #ccc; padding: 15px; max-width: 300px; margin-top: 10px; border-radius: 6px; }
        .card img { max-width: 100px; max-height: 100px; display: block; margin: 10px 0; border-radius: 4px; }
        .offer { color: green; font-weight: bold; }
        .out-of-stock { color: red; font-weight: bold; }
    </style>
</head>
<body>

<!-- ЗАДАНИЕ 2 -->
<h2>Задание 2. Список всех товаров</h2>
<?php foreach ($products as $item): ?>
    <p><?= "{$item['name']} - {$item['category']} - {$item['brand']} {$item['price']}р" ?></p>
<?php endforeach; ?>


<!-- ЗАДАНИЕ 3 -->
<h2>Задание 3. Таблица товаров</h2>
<table>
    <thead>
        <tr>
            <th>Фото</th>
            <th>Наименование</th>
            <th>Категория</th>
            <th>Бренд</th>
            <th>Цена</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $item): ?>
            <tr>
                <td><img class="thumb" src="<?= $item['imageUrl'] ?>" alt="<?= $item['name'] ?>"></td>
                <td><?= $item['name'] ?></td>
                <td><?= $item['category'] ?></td>
                <td><?= $item['brand'] ?></td>
                <td><?= $item['price'] ?> р.</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>




</body>
</html>
