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



<h2>Pflfybt 4</h2>
<?php
// Массив товаров швейной фурнитуры
$products = [
    [
        'name' => 'Пуговицы перламутровые 15 мм',
        'category' => 'Пуговицы',
        'price' => 120,
        'image' => 'https://example.com'
    ],
    [
        'name' => 'Молния потайная 20 см (черная)',
        'category' => 'Молнии',
        'price' => 45,
        'image' => 'https://example.com'
    ],
    [
        'name' => 'Нитки армированные 45ЛЛ (белые)',
        'category' => 'Нитки',
        'price' => 65,
        'image' => 'https://example.com'
    ],
    [
        'name' => 'Пуговицы джинсовые металлические',
        'category' => 'Пуговицы',
        'price' => 180,
        'image' => 'https://example.com'
    ],
    [
        'name' => 'Нитки мулине (набор 12 цветов)',
        'category' => 'Нитки',
        'price' => 240,
        'image' => 'https://example.com'
    ],
];

// Список всех существующих категорий (включая пустую категорию для проверки)
$allCategories = ['Пуговицы', 'Молнии', 'Нитки', 'Ленты и кружево'];

// Получаем категорию из формы (GET или POST)
$selectedCategory = trim($_GET['category'] ?? '');
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр категории — Швейная фурнитура</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .product { border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; max-width: 350px; }
        .product img { max-width: 100px; display: block; margin-bottom: 8px; }
    </style>
</head>
<body>

<h2>Поиск товаров по категории</h2>

<!-- Форма выбора/ввода категории -->
<form method="GET" action="">
    <label for="category">Введите категорию:</label>
    <input type="text" id="category" name="category" list="categories-list" 
           value="<?= htmlspecialchars($selectedCategory) ?>" placeholder="Например: Пуговицы">
    <datalist id="categories-list">
        <?php foreach ($allCategories as $cat): ?>
            <option value="<?= htmlspecialchars($cat) ?>">
        <?php endforeach; ?>
    </datalist>
    <button type="submit">Показать</button>
</form>

<hr>

<?php
if ($selectedCategory !== '') {
    // 1. Проверяем, существует ли такая категория (без учета регистра)
    $categoryExists = false;
    foreach ($allCategories as $cat) {
        if (mb_strtolower($cat) === mb_strtolower($selectedCategory)) {
            $categoryExists = true;
            break;
        }
    }

    if (!$categoryExists) {
        echo '<p><strong>Ничего не найдено</strong></p>';
    } else {
        // 2. Фильтруем товары выбранной категории
        $filteredProducts = array_filter($products, function ($item) use ($selectedCategory) {
            return mb_strtolower($item['category']) === mb_strtolower($selectedCategory);
        });

        // 3. Выводим результат
        if (empty($filteredProducts)) {
            echo '<p><strong>В категории пока нет товаров</strong></p>';
        } else {
            foreach ($filteredProducts as $product) {
                echo '<div class="product">';
                echo '<img src="' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '">';
                echo '<strong>' . htmlspecialchars($product['name']) . '</strong><br>';
                echo 'Категория: ' . htmlspecialchars($product['category']) . '<br>';
                echo 'Цена: ' . $product['price'] . ' руб.';
                echo '</div>';
            }
        }
    }
}
?>

</body>
</html>



