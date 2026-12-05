<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мини-магазин - Практика</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; }
        .block { border: 1px solid #333; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        h2 { color: #2c3e50; margin-top: 0; }
    </style>
</head>
<body>

    <!-- 1. Блок -->
    <div class="block">
        <h2>«О разработчике»</h2>
        <?php
        $studentName = "Березкина Софья";
        $group = "ИС-2к-25";           
        $course = 2;                   
        $city = "Чебоксары";             

        echo "<ul>";
        echo "<li>Студент: " . $studentName . "</li>";
        echo "<li>Группа: " . $group . "</li>";
        echo "<li>Курс: " . $course . "</li>";
        echo "<li>Город: " . $city . "</li>";
        echo "</ul>";
        ?>
    </div>

    <!-- 2. Блок -->
    <div class="block">
        <h2>«Карточка товара»</h2>
        <?php
        // Товар 1
        $productName1 = "Смартфон Xiaomi";
        $price1 = 30000;
        $quantity1 = 2;
        $discountPercent1 = 10;

        // Товар 2
        $productName2 = "Наушники Sony";
        $price2 = 15000;
        $quantity2 = 1;
        $discountPercent2 = 5;

        // Товар 3
        $productName3 = "Клавиатура Logitech";
        $price3 = 5000;
        $quantity3 = 3;
        $discountPercent3 = 15;

        // --- Расчет и вывод ---
        $total1 = $price1 * $quantity1;
        $discountSum1 = ($total1 * $discountPercent1) / 100;
        $final1 = $total1 - $discountSum1;

        echo "<h3>Товар 1</h3>";
        echo "<p>Название: " . $productName1 . "
";
        echo "Цена за 1 шт: " . $price1 . " руб.
";
        echo "Количество: " . $quantity1 . " шт.
";
        echo "Общая стоимость без скидки: " . $total1 . " руб.
";
        echo "Размер скидки в рублях: " . $discountSum1 . " руб.
";
        echo "Итоговая стоимость со скидкой: " . $final1 . " руб.</p>";

        // --- Расчет и вывод  ---
        $total2 = $price2 * $quantity2;
        $discountSum2 = ($total2 * $discountPercent2) / 100;
        $final2 = $total2 - $discountSum2;

        echo "<h3>Товар 2</h3>";
        echo "<p>Название: " . $productName2 . "
";
        echo "Цена за 1 шт: " . $price2 . " руб.
";
        echo "Количество: " . $quantity2 . " шт.
";
        echo "Общая стоимость без скидки: " . $total2 . " руб.
";
        echo "Размер скидки в рублях: " . $discountSum2 . " руб.
";
        echo "Итоговая стоимость со скидкой: " . $final2 . " руб.</p>";

        // --- Расчет и вывод  ---
        $total3 = $price3 * $quantity3;
        $discountSum3 = ($total3 * $discountPercent3) / 100;
        $final3 = $total3 - $discountSum3;

        echo "<h3>Товар 3</h3>";
        echo "<p>Название: " . $productName3 . "
";
        echo "Цена за 1 шт: " . $price3 . " руб.
";
        echo "Количество: " . $quantity3 . " шт.
";
        echo "Общая стоимость без скидки: " . $total3 . " руб.
";
        echo "Размер скидки в рублях: " . $discountSum3 . " руб.
";
        echo "Итоговая стоимость со скидкой: " . $final3 . " руб.</p>";
        ?>
    </div>

    <!-- 3. Блок  -->
    <div class="block">
        <h2>Блок «Типы данных»</h2>
        <?php
        echo "<p>Тип переменной \$productName1: ";
        var_dump($productName1);
        echo "
Тип переменной \$price1: ";
        var_dump($price1);
        echo "
Тип переменной \$quantity1: ";
        var_dump($quantity1);
        echo "
Тип переменной \$discountPercent1: ";
        var_dump($discountPercent1);
        echo "</p>";

        $inStock = true;
        $rating = 4.7;

        echo "<p>Дополнительные переменные:";
        echo "
Значение \$inStock: ";
        var_dump($inStock);
        echo "
Значение \$rating: ";
        var_dump($rating);
        echo "</p>";
        ?>
    </div>

</body>
</html>