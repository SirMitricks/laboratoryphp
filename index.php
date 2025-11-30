<?php
if(isset($_POST['logout'])) {
    setcookie('auth_key', '', time()-3600, '/');
    header('Location: '.$_SERVER['PHP_SELF']);
    exit;
}
if(isset($_POST['login']) && isset($_POST['password']) && isset($_POST['email'])) {
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);
    $email = trim($_POST['email']);
    if(!empty($login) && !empty($password) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setcookie('auth_key', md5($login.$email.time()), time()+3600);
        header('Location: '.$_SERVER['PHP_SELF']);
        exit;
    }
}
$isLoggedIn = isset($_COOKIE['auth_key']);
if(isset($_POST['clear'])) {
    if(file_exists('today.txt')) unlink('today.txt');
    if(file_exists('week.txt')) unlink('week.txt');
    header('Location: '.$_SERVER['PHP_SELF']);
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Labs.php</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jura:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./style.css">
</head>
<body>
<main class="cosmic-main">
    <h1 class="cosmic-title">🌌 Лабораторные работы по PHP</h1>

    <!-- Lab1 -->
    <details id="Lab1">
        <summary class="mainSummary">🚀 Lab1 - Основы программирования на PHP</summary>
        <div>
            <div class="nebula-panel">
                <h3>📚 О Lab1</h3>
                <p>В этой лабораторной работе изучаются основы PHP: линейные алгоритмы, условные операторы и циклы.</p>
                <ul>
                    <li><strong>1.2</strong> - Линейные алгоритмы (расчет силы тока)</li>
                    <li><strong>2.2</strong> - Условные операторы (нахождение максимального потенциала)</li>
                    <li><strong>3.2</strong> - Операторы цикла (поиск чисел в интервале)</li>
                </ul>
            </div>

            <details id="Lab1_1">
                <summary>1.2. Программирование линейных алгоритмов | Вариант 6 | Высокий уровень</summary>
                <div>
                    <?php
                    if(isset($_POST['L'])) {
                        $L = $_POST['L'];
                    } else {
                        $L = 0.04;
                    }
                    if(isset($_POST['U'])) {
                        $U = $_POST['U'];
                    } else {
                        $U = 100;
                    }
                    $C = 0.000001;
                    $I = $U * sqrt($C / $L);
                    ?>

                    <div class="nebula-panel">
                        <h4>📖 Теория: Линейные алгоритмы</h4>
                        <p>Линейный алгоритм - последовательность действий, выполняемых строго по порядку без ветвлений.</p>
                        <p><strong>Формула:</strong> I = U × √(C/L)</p>
                        <p>Где: I - амплитуда силы тока, U - амплитуда напряжения, C - емкость, L - индуктивность</p>
                    </div>

                    <form method="post" class="galaxy-container">
                        <div class="input-group">
                            <label>Индуктивность L (Гн):</label>
                            <input type="number" step="0.01" name="L" value="<?= $L ?>" class="cosmic-input" required>
                        </div>

                        <div class="input-group">
                            <label>Амплитуда напряжения U (В):</label>
                            <input type="number" step="1" name="U" value="<?= $U ?>" class="cosmic-input" required>
                        </div>

                        <button type="submit" class="quantum-button">🧮 Рассчитать силу тока</button>
                    </form>

                    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['L'])): ?>
                        <div class="result-box">
                            <h4>📊 Результаты расчета:</h4>
                            <div class="calculation-steps">
                                <p>L = <?= $L ?> Гн (индуктивность)</p>
                                <p>U = <?= $U ?> В (напряжение)</p>
                                <p>C = <?= $C ?> Ф (емкость, константа)</p>
                                <p class="result-highlight">Амплитуда силы тока: <?= number_format($I, 4) ?> А</p>
                            </div>
                            <div class="code-explanation">
                                <h5>💻 Код расчета:</h5>
                                <pre><code>$I = $U * sqrt($C / $L);</code></pre>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </details>

            <details id="Lab1_2">
                <summary>2.2. Условные операторы | Вариант 24 | Высокий уровень</summary>
                <div>
                    <?php
                    if(isset($_POST['r1'])) {
                        $r1 = $_POST['r1'];
                    } else {
                        $r1 = 0.01;
                    }
                    if(isset($_POST['r2'])) {
                        $r2 = $_POST['r2'];
                    } else {
                        $r2 = 0.02;
                    }
                    if(isset($_POST['r3'])) {
                        $r3 = $_POST['r3'];
                    } else {
                        $r3 = 0.03;
                    }
                    if(isset($_POST['E'])) {
                        $E = $_POST['E'];
                    } else {
                        $E = 3.0;
                    }
                    $phi1 = $E * $r1;
                    $phi2 = $E * $r2;
                    $phi3 = $E * $r3;
                    $phi_max = max($phi1, $phi2, $phi3);
                    ?>

                    <div class="nebula-panel">
                        <h4>📖 Теория: Условные операторы и функция max()</h4>
                        <p>Используется функция max() для нахождения максимального значения из трех потенциалов.</p>
                        <p><strong>Формулы:</strong> φ₁ = E × r₁, φ₂ = E × r₂, φ₃ = E × r₃</p>
                    </div>

                    <form method="post" class="galaxy-container">
                        <div class="input-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="input-group">
                                <label>Сопротивление r1:</label>
                                <input type="number" step="0.01" name="r1" value="<?= $r1 ?>" class="cosmic-input">
                            </div>
                            <div class="input-group">
                                <label>Сопротивление r2:</label>
                                <input type="number" step="0.01" name="r2" value="<?= $r2 ?>" class="cosmic-input">
                            </div>
                            <div class="input-group">
                                <label>Сопротивление r3:</label>
                                <input type="number" step="0.01" name="r3" value="<?= $r3 ?>" class="cosmic-input">
                            </div>
                            <div class="input-group">
                                <label>Напряжение E:</label>
                                <input type="number" step="0.1" name="E" value="<?= $E ?>" class="cosmic-input">
                            </div>
                        </div>
                        <button type="submit" class="quantum-button">🔍 Найти максимальный потенциал</button>
                    </form>

                    <?php if (isset($_POST['r1'])): ?>
                        <div class="result-box">
                            <h4>📊 Результаты расчета потенциалов:</h4>
                            <div class="potentials-list">
                                <p>φ₁ = E × r₁ = <?= $E ?> × <?= $r1 ?> = <?= number_format($phi1, 3) ?> МВ</p>
                                <p>φ₂ = E × r₂ = <?= $E ?> × <?= $r2 ?> = <?= number_format($phi2, 3) ?> МВ</p>
                                <p>φ₃ = E × r₃ = <?= $E ?> × <?= $r3 ?> = <?= number_format($phi3, 3) ?> МВ</p>
                                <p class="result-highlight">Максимальный потенциал: <?= number_format($phi_max, 3) ?> МВ</p>
                            </div>
                            <div class="code-explanation">
                                <h5>💻 Код поиска максимума:</h5>
                                <pre><code>$phi_max = max($phi1, $phi2, $phi3);</code></pre>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </details>

            <details id="Lab1_3">
                <summary>3.2. Операторы цикла | Вариант 12 | Высокий уровень</summary>
                <div>
                    <?php
                    $numbers = [];
                    $found = [];
                    if (isset($_POST['numbers'])) {
                        $numbers_str = $_POST['numbers'];
                        $numbers = explode(',', $numbers_str);
                        foreach ($numbers as $num_str) {
                            $num = floatval(trim($num_str));
                            if ($num >= -5 && $num <= 5) {
                                $found[] = $num;
                            }
                        }
                    }
                    ?>

                    <div class="nebula-panel">
                        <h4>📖 Теория: Операторы цикла foreach</h4>
                        <p>Цикл foreach используется для перебора всех элементов массива.</p>
                        <p>В этом задании мы ищем числа в интервале [-5, 5] с помощью условия в цикле.</p>
                    </div>

                    <form method="post" class="galaxy-container">
                        <div class="input-group">
                            <label>Введите числа через запятую:</label>
                            <input type="text" name="numbers" value="<?= isset($_POST['numbers']) ? htmlspecialchars($_POST['numbers']) : '' ?>"
                                   placeholder="1, -3, 4.5, 7, -2" class="cosmic-input" size="30">
                            <small>Пример: 1, -3.5, 4, 7.2, -2</small>
                        </div>
                        <button type="submit" class="quantum-button">🔎 Найти числа в интервале [-5, 5]</button>
                    </form>

                    <?php if (isset($_POST['numbers'])): ?>
                        <div class="result-box">
                            <h4>📊 Результаты поиска:</h4>
                            <p>Введенные числа: <?= htmlspecialchars($_POST['numbers']) ?></p>

                            <?php if (!empty($found)): ?>
                                <div class="success-box">
                                    <p>✅ Найдены числа в интервале [-5, 5]:</p>
                                    <div class="found-numbers">
                                        <?php foreach ($found as $num): ?>
                                            <span class="number-badge"><?= $num ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="warning-box">
                                    <p>⚠️ В интервале [-5, 5] чисел не найдено</p>
                                </div>
                            <?php endif; ?>

                            <div class="code-explanation">
                                <h5>💻 Логика цикла:</h5>
                                <pre><code>foreach ($numbers as $num_str) {
    $num = floatval(trim($num_str));
    if ($num >= -5 && $num <= 5) {
        $found[] = $num;
    }
}</code></pre>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </details>
        </div>
    </details>

    <!-- Lab2 -->
    <details id="Lab2">
        <summary class="mainSummary">🔢 Lab2 - Работа с массивами</summary>
        <div>
            <div class="nebula-panel">
                <h3>📚 О Lab2</h3>
                <p>Изучение работы с массивами в PHP: одномерные и двумерные массивы, обработка данных.</p>
                <ul>
                    <li><strong>4.1</strong> - Одномерные массивы (преобразование чисел)</li>
                    <li><strong>4.2</strong> - Двумерные массивы (геометрические расчеты)</li>
                </ul>
            </div>

            <details id="Lab2_1">
                <summary>4.1. Одномерные массивы | Вариант 1 | Высокий уровень</summary>
                <div>
                    <div class="nebula-panel">
                        <h4>📖 Теория: Преобразование систем счисления</h4>
                        <p>Используется функция base_convert() для преобразования чисел между системами счисления.</p>
                        <p>Из двоичной (2) в десятичную (10) систему.</p>
                    </div>

                    <form method="post" class="galaxy-container">
                        <div class="input-group">
                            <label>Введите двоичное число:</label>
                            <input type="text" name="binary" class="cosmic-input" required
                                   placeholder="101010">
                            <small>Только символы 0 и 1</small>
                        </div>
                        <button type="submit" class="quantum-button">🔄 Перевести в десятичную систему</button>
                    </form>

                    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['binary'])): ?>
                        <?php
                        $binary = $_POST['binary'];
                        if (preg_match('/^[01]+$/', $binary)) {
                            $decimal = base_convert($binary, 2, 10);
                            ?>
                            <div class="result-box">
                                <h4>🔢 Результат преобразования:</h4>
                                <div class="conversion-steps">
                                    <p>Двоичное число: <strong><?= $binary ?>₂</strong></p>
                                    <p>Десятичное число: <strong><?= $decimal ?>₁₀</strong></p>
                                </div>
                                <div class="code-explanation">
                                    <h5>💻 Код преобразования:</h5>
                                    <pre><code>$decimal = base_convert($binary, 2, 10);</code></pre>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="error-box">
                                <h4>❌ Ошибка ввода</h4>
                                <p>В двоичном числе допускаются только символы 0 и 1</p>
                                <p>Вы ввели: "<?= htmlspecialchars($binary) ?>"</p>
                            </div>
                        <?php } ?>
                    <?php endif; ?>
                </div>
            </details>

            <details id="Lab2_2">
                <summary>4.2. Двумерные массивы | Вариант 1 | Высокий уровень</summary>
                <div>
                    <div class="nebula-panel">
                        <h4>📖 Теория: Геометрические расчеты с координатами</h4>
                        <p>Работа с координатами точек, вычисление центра и радиуса окружности.</p>
                        <p><strong>Формулы:</strong></p>
                        <ul>
                            <li>Центр: ((x₁+x₂)/2, (y₁+y₂)/2)</li>
                            <li>Радиус: √((x₂-x₁)² + (y₂-y₁)²) / 2</li>
                        </ul>
                    </div>

                    <form method="post" class="galaxy-container">
                        <div class="input-group">
                            <label>Точки в формате x1,y1;x2,y2:</label>
                            <input type="text" name="points" value="1,2;3,4;5,6"
                                   placeholder="1,2;3,4;5,6" class="cosmic-input">
                            <small>Минимум 2 точки. Разделитель координат - запятая, точек - точка с запятой</small>
                        </div>
                        <button type="submit" class="quantum-button">📐 Найти центр и радиус</button>
                    </form>

                    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['points'])): ?>
                        <?php
                        $points = $_POST['points'];
                        $points_arr = explode(';', $points);
                        $coords = [];
                        foreach ($points_arr as $point) {
                            $xy = explode(',', $point);
                            if (count($xy) == 2) {
                                $coords[] = [floatval($xy[0]), floatval($xy[1])];
                            }
                        }
                        if (count($coords) >= 2) {
                            $x1 = $coords[0][0]; $y1 = $coords[0][1];
                            $x2 = $coords[1][0]; $y2 = $coords[1][1];
                            $center_x = ($x1 + $x2) / 2;
                            $center_y = ($y1 + $y2) / 2;
                            $radius = sqrt(pow($x2 - $x1, 2) + pow($y2 - $y1, 2)) / 2;
                            ?>
                            <div class="result-box">
                                <h4>📊 Результаты расчета:</h4>
                                <div class="coordinates-info">
                                    <p>Точка 1: (<?= $x1 ?>, <?= $y1 ?>)</p>
                                    <p>Точка 2: (<?= $x2 ?>, <?= $y2 ?>)</p>
                                    <p class="result-highlight">Центр окружности: (<?= number_format($center_x, 2) ?>, <?= number_format($center_y, 2) ?>)</p>
                                    <p class="result-highlight">Радиус окружности: <?= number_format($radius, 2) ?></p>
                                </div>
                                <div class="code-explanation">
                                    <h5>💻 Формулы расчета:</h5>
                                    <pre><code>$center_x = ($x1 + $x2) / 2;
$center_y = ($y1 + $y2) / 2;
$radius = sqrt(pow($x2 - $x1, 2) + pow($y2 - $y1, 2)) / 2;</code></pre>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="error-box">
                                <h4>❌ Ошибка</h4>
                                <p>Нужно минимум 2 точки в формате x,y</p>
                                <p>Вы ввели: "<?= htmlspecialchars($points) ?>"</p>
                            </div>
                        <?php } ?>
                    <?php endif; ?>
                </div>
            </details>
        </div>
    </details>

    <!-- Lab3 -->
    <details id="Lab3">
        <summary class="mainSummary">⚙️ Lab3 - Функции и библиотеки</summary>
        <div>
            <div class="nebula-panel">
                <h3>📚 О Lab3</h3>
                <p>Изучение создания и использования функций, подключение внешних библиотек.</p>
                <ul>
                    <li><strong>5.1</strong> - Пользовательские функции (факториалы)</li>
                    <li><strong>5.2</strong> - Подключение библиотек (работа с матрицами)</li>
                </ul>
            </div>

            <details id="Lab3_1">
                <summary>5.1. Функции | Вариант 1 | Высокий уровень</summary>
                <div>
                    <?php
                    function Fact($N) {
                        if ($N <= 1) return 1;
                        return $N * Fact($N - 1);
                    }
                    function Fact2($N) {
                        if ($N <= 1) return 1;
                        return $N * Fact2($N - 2);
                    }
                    $numbers = [];
                    if (isset($_POST['numbers_input'])) {
                        $numbers_str = $_POST['numbers_input'];
                        $numbers = explode(',', $numbers_str);
                        $numbers = array_map('intval', $numbers);
                    }
                    ?>

                    <div class="nebula-panel">
                        <h4>📖 Теория: Рекурсивные функции</h4>
                        <p><strong>Факториал (N!):</strong> произведение всех чисел от 1 до N</p>
                        <p><strong>Двойной факториал (N!!):</strong> произведение чисел с шагом 2</p>
                        <p>Пример: 5! = 5×4×3×2×1 = 120, 5!! = 5×3×1 = 15</p>
                    </div>

                    <form method="post" class="galaxy-container">
                        <div class="input-group">
                            <label>Введите 5 целых чисел через запятую (N > 0):</label>
                            <input type="text" name="numbers_input"
                                   value="<?= isset($_POST['numbers_input']) ? htmlspecialchars($_POST['numbers_input']) : '5,6,7,8,9' ?>"
                                   class="cosmic-input" size="30" required>
                            <small>Пример: 5,6,7,8,9</small>
                        </div>
                        <button type="submit" class="quantum-button">🧮 Вычислить факториалы</button>
                    </form>

                    <?php if (!empty($numbers)): ?>
                        <div class="result-box">
                            <h4>📊 Результаты вычислений:</h4>
                            <table>
                                <tr>
                                    <th>Число (N)</th>
                                    <th>Факториал (N!)</th>
                                    <th>Двойной факториал (N!!)</th>
                                </tr>
                                <?php foreach ($numbers as $num): ?>
                                    <?php if ($num > 0): ?>
                                        <tr>
                                            <td><strong><?= $num ?></strong></td>
                                            <td><?= number_format(Fact($num), 0, '.', ' ') ?></td>
                                            <td><?= number_format(Fact2($num), 0, '.', ' ') ?></td>
                                        </tr>
                                    <?php else: ?>
                                        <tr class="error-row">
                                            <td><?= $num ?></td>
                                            <td colspan="2">❌ Ошибка: N должно быть > 0</td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </table>

                            <div class="code-explanation">
                                <h5>💻 Рекурсивные функции:</h5>
                                <pre><code>function Fact($N) {
    if ($N <= 1) return 1;
    return $N * Fact($N - 1);
}

function Fact2($N) {
    if ($N <= 1) return 1;
    return $N * Fact2($N - 2);
}</code></pre>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </details>

            <details id="Lab3_2">
                <summary>5.2. Библиотеки | Вариант 1 | Высокий уровень</summary>
                <div>
                    <?php
                    include 'matrix_library.php';
                    $matrix = [];
                    $result = null;
                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        if (isset($_POST['generate'])) {
                            for ($i = 0; $i < 7; $i++) {
                                for ($j = 0; $j < 4; $j++) {
                                    $matrix[$i][$j] = rand(1, 100);
                                }
                            }
                        } elseif (isset($_POST['calculate'])) {
                            $input = $_POST['matrix_input'];
                            $rows = explode(';', $input);
                            foreach ($rows as $row) {
                                $cells = explode(',', $row);
                                $row_array = [];
                                foreach ($cells as $cell) {
                                    $row_array[] = intval($cell);
                                }
                                $matrix[] = $row_array;
                            }
                        }
                        if (!empty($matrix)) {
                            $result = sumOfMaxElementIndices($matrix);
                        }
                    }
                    ?>

                    <div class="nebula-panel">
                        <h4>📖 Теория: Работа с матрицами</h4>
                        <p>Подключение внешней библиотеки matrix_library.php для работы с матрицами.</p>
                        <p>Функция <code>sumOfMaxElementIndices()</code> находит сумму индексов максимального элемента.</p>
                    </div>

                    <form method="post" class="galaxy-container">
                        <h4>Матрица 7×4 (целые числа):</h4>
                        <div class="input-group">
                            <textarea name="matrix_input" rows="7" cols="40" class="stellar-textarea"
                                      placeholder="1,2,3,4&#10;5,6,7,8&#10;9,10,11,12&#10;13,14,15,16&#10;17,18,19,20&#10;21,22,23,24&#10;25,26,27,28"><?= isset($_POST['matrix_input']) ? htmlspecialchars($_POST['matrix_input']) : '' ?></textarea>
                            <small>Формат: строки через точку с запятой, элементы через запятую</small>
                        </div>
                        <div class="button-group">
                            <button type="submit" name="calculate" class="quantum-button">🧮 Вычислить</button>
                            <button type="submit" name="generate" class="neon-button-secondary">🎲 Случайная матрица</button>
                        </div>
                    </form>

                    <?php if (!empty($matrix)): ?>
                        <div class="result-box">
                            <h4>📊 Результаты работы с матрицей:</h4>
                            <div class="matrix-container">
                                <h5>Матрица:</h5>
                                <table class="matrix-table">
                                    <?php foreach ($matrix as $i => $row): ?>
                                        <tr>
                                            <?php foreach ($row as $j => $cell): ?>
                                                <td><?= $cell ?></td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                            <div class="calculation-result">
                                <p class="result-highlight">Сумма индексов максимального элемента: <?= $result ?></p>
                                <p><small>Индексы: строка + столбец (нумерация с 0)</small></p>
                            </div>
                            <div class="code-explanation">
                                <h5>💻 Использование библиотеки:</h5>
                                <pre><code>include 'matrix_library.php';
$result = sumOfMaxElementIndices($matrix);</code></pre>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </details>
        </div>
    </details>

    <!-- Lab4 -->
    <details id="Lab4">
        <summary class="mainSummary">🌐 Lab4 - Строки, формы и файлы</summary>
        <div>
            <div class="nebula-panel">
                <h3>📚 О Lab4</h3>
                <p>Работа со строками, обработка форм, авторизация и работа с файловой системой.</p>
                <ul>
                    <li><strong>4.1</strong> - Обработка строк (удаление комментариев)</li>
                    <li><strong>4.2</strong> - Форма авторизации (куки, валидация)</li>
                    <li><strong>4.3</strong> - Счетчик посещений (работа с файлами)</li>
                </ul>
            </div>

            <details id="Lab4_1">
                <summary>1. Обработка строк | Вариант 6</summary>
                <div>
                    <?php
                    $original = '';
                    $result = '';
                    if (isset($_POST['input_string'])) {
                        $original = $_POST['input_string'];
                        $result = $original;
                        while (strpos($result, '/*') !== false) {
                            $start = strpos($result, '/*');
                            $end = strpos($result, '*/', $start);
                            if ($end !== false) {
                                $result = substr($result, 0, $start) . substr($result, $end + 2);
                            } else {
                                break;
                            }
                        }
                    }
                    ?>

                    <div class="nebula-panel">
                        <h4>📖 Теория: Обработка строк в PHP</h4>
                        <p>Удаление комментариев вида /* комментарий */ из текста.</p>
                        <p>Используются функции: <code>strpos()</code>, <code>substr()</code></p>
                    </div>

                    <form method="post" class="galaxy-container">
                        <div class="input-group">
                            <label>Введите текст с комментариями:</label>
                            <textarea name="input_string" rows="5" class="stellar-textarea"
                                      placeholder="Текст /* комментарий */ продолжение текста"><?= htmlspecialchars($original) ?></textarea>
                            <small>Комментарии должны быть в формате /* комментарий */</small>
                        </div>
                        <button type="submit" class="quantum-button">🔧 Удалить комментарии</button>
                    </form>

                    <?php if (isset($result) && $_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                        <div class="result-box">
                            <h4>📊 Результат обработки:</h4>
                            <div class="comparison">
                                <div class="original">
                                    <h5>Исходный текст:</h5>
                                    <div class="text-block"><?= nl2br(htmlspecialchars($original)) ?></div>
                                </div>
                                <div class="processed">
                                    <h5>Текст без комментариев:</h5>
                                    <div class="text-block result-highlight"><?= nl2br(htmlspecialchars($result)) ?></div>
                                </div>
                            </div>
                            <div class="code-explanation">
                                <h5>💻 Алгоритм удаления комментариев:</h5>
                                <pre><code>while (strpos($result, '/*') !== false) {
    $start = strpos($result, '/*');
    $end = strpos($result, '*/', $start);
    if ($end !== false) {
        $result = substr($result, 0, $start) .
                 substr($result, $end + 2);
    }
}</code></pre>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </details>

            <details id="Lab4_2">
                <summary>2. Форма авторизации</summary>
                <div>
                    <div class="nebula-panel">
                        <h4>📖 Теория: Авторизация с помощью cookies</h4>
                        <p>Использование cookies для хранения состояния авторизации пользователя.</p>
                        <p>Функции: <code>setcookie()</code>, <code>$_COOKIE</code>, <code>filter_var()</code></p>
                    </div>

                    <?php if($isLoggedIn): ?>
                        <div class="result-box">
                            <h2>🎉 Добро пожаловать!</h2>
                            <p>Вы успешно авторизованы в системе.</p>
                            <form method="post">
                                <button type="submit" name="logout" class="neon-button-secondary">🚪 Выход</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="galaxy-container">
                            <h2>🔐 Авторизация</h2>
                            <form method="post">
                                <div class="input-group">
                                    <input type="text" name="login" placeholder="Логин" class="cosmic-input" required>
                                </div>
                                <div class="input-group">
                                    <input type="password" name="password" placeholder="Пароль" class="cosmic-input" required>
                                </div>
                                <div class="input-group">
                                    <input type="email" name="email" placeholder="Email" class="cosmic-input" required>
                                </div>
                                <button type="submit" class="quantum-button">🔑 Войти</button>
                            </form>
                            <div class="auth-info">
                                <p><small>После авторизации создается cookie с ключом на 1 час</small></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </details>

            <details id="Lab4_3">
                <summary>3. Счетчик посещений</summary>
                <div>
                    <?php
                    $ip = $_SERVER['REMOTE_ADDR'];
                    $today = date('Y-m-d');
                    $today_file = 'today.txt';
                    $today_ips = [];
                    if (file_exists($today_file)) {
                        $content = file_get_contents($today_file);
                        if (!empty($content)) {
                            $today_ips = explode(',', $content);
                        }
                    }
                    if (!in_array($ip, $today_ips)) {
                        $today_ips[] = $ip;
                        file_put_contents($today_file, implode(',', $today_ips));
                    }
                    $week_file = 'week.txt';
                    $week_data = [];
                    if (file_exists($week_file)) {
                        $content = file_get_contents($week_file);
                        if (!empty($content)) {
                            $week_data = json_decode($content, true);
                        }
                    }
                    if (!is_array($week_data)) {
                        $week_data = [];
                    }
                    if (!isset($week_data[$today])) {
                        $week_data[$today] = [];
                    }
                    if (!in_array($ip, $week_data[$today])) {
                        $week_data[$today][] = $ip;
                        file_put_contents($week_file, json_encode($week_data));
                    }
                    $today_count = count($today_ips);
                    $week_count = 0;
                    foreach ($week_data as $day_ips) {
                        if (is_array($day_ips)) {
                            $week_count += count($day_ips);
                        }
                    }
                    ?>

                    <div class="nebula-panel">
                        <h4>📖 Теория: Работа с файлами и статистикой</h4>
                        <p>Сбор статистики посещений с использованием файлов для хранения данных.</p>
                        <p>Функции: <code>file_exists()</code>, <code>file_get_contents()</code>, <code>file_put_contents()</code>, <code>json_encode()</code></p>
                    </div>

                    <div class="stats-box">
                        <h3>📈 Статистика посещений</h3>
                        <div class="stat-item">
                            <span class="stat-label">Ваш IP:</span>
                            <span class="stat-value"><?= $ip ?></span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Уникальных посещений сегодня:</span>
                            <span class="stat-value"><?= $today_count ?></span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Всего посещений за неделю:</span>
                            <span class="stat-value"><?= $week_count ?></span>
                        </div>
                    </div>

                    <form method="post" class="galaxy-container">
                        <p>Очистить статистику посещений:</p>
                        <button type="submit" name="clear" class="neon-button-secondary">🗑️ Очистить статистику</button>
                        <small>Удаляет файлы today.txt и week.txt</small>
                    </form>

                    <div class="code-explanation">
                        <h5>💻 Логика сбора статистики:</h5>
                        <pre><code>// Сегодняшние посещения
$today_ips = file_exists($today_file) ?
    explode(',', file_get_contents($today_file)) : [];

// Недельная статистика
$week_data = file_exists($week_file) ?
    json_decode(file_get_contents($week_file), true) : [];</code></pre>
                    </div>
                </div>
            </details>
        </div>
    </details>

    <!-- Lab5 -->
    <details id="Lab5">
        <summary class="mainSummary">🎯 Lab5 - Объектно-ориентированное программирование</summary>
        <div>
            <div class="nebula-panel">
                <h3>📚 О Lab5</h3>
                <p>Изучение основ ООП в PHP: классы, наследование, полиморфизм.</p>
                <ul>
                    <li><strong>11.3</strong> - Полиморфизм методов класса (наследование и переопределение)</li>
                </ul>
            </div>

            <details id="Lab5_1">
                <summary>11.3. Полиморфизм методов класса | Вариант 2 | Базовый уровень</summary>
                <div>
                    <?php
                    class Computer {
                        protected $processorName;
                        protected $processorFrequency;
                        protected $ramSize;

                        public function __construct($name, $frequency, $ram) {
                            $this->processorName = $name;
                            $this->processorFrequency = $frequency;
                            $this->ramSize = $ram;
                        }

                        public function calculateQuality() {
                            return (0.1 * $this->processorFrequency) + $this->ramSize;
                        }

                        public function displayInfo() {
                            echo "<div class='computer-card'>";
                            echo "<h4>💻 Компьютер</h4>";
                            echo "<p><strong>Процессор:</strong> {$this->processorName}</p>";
                            echo "<p><strong>Тактовая частота:</strong> {$this->processorFrequency} МГц</p>";
                            echo "<p><strong>Оперативная память:</strong> {$this->ramSize} Мб</p>";
                            echo "<p class='quality-result'><strong>Качество:</strong> " . number_format($this->calculateQuality(), 2) . "</p>";
                            echo "</div>";
                        }
                    }

                    class ComputerWithHDD extends Computer {
                        private $hddSize;

                        public function __construct($name, $frequency, $ram, $hdd) {
                            parent::__construct($name, $frequency, $ram);
                            $this->hddSize = $hdd;
                        }

                        public function calculateQuality() {
                            return parent::calculateQuality() + (0.5 * $this->hddSize);
                        }

                        public function displayInfo() {
                            echo "<div class='computer-card'>";
                            echo "<h4>💾 Компьютер с винчестером</h4>";
                            echo "<p><strong>Процессор:</strong> {$this->processorName}</p>";
                            echo "<p><strong>Тактовая частота:</strong> {$this->processorFrequency} МГц</p>";
                            echo "<p><strong>Оперативная память:</strong> {$this->ramSize} Мб</p>";
                            echo "<p><strong>Винчестер:</strong> {$this->hddSize} Гб</p>";
                            echo "<p class='quality-result'><strong>Качество:</strong> " . number_format($this->calculateQuality(), 2) . "</p>";
                            echo "</div>";
                        }
                    }

                    $computer1 = null;
                    $computer2 = null;

                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        if (isset($_POST['processor_name1']) && isset($_POST['processor_name2'])) {
                            $name1 = $_POST['processor_name1'];
                            $freq1 = floatval($_POST['processor_freq1']);
                            $ram1 = intval($_POST['ram_size1']);

                            $name2 = $_POST['processor_name2'];
                            $freq2 = floatval($_POST['processor_freq2']);
                            $ram2 = intval($_POST['ram_size2']);
                            $hdd2 = intval($_POST['hdd_size2']);

                            $computer1 = new Computer($name1, $freq1, $ram1);
                            $computer2 = new ComputerWithHDD($name2, $freq2, $ram2, $hdd2);
                        }
                    }
                    ?>

                    <div class="nebula-panel">
                        <h4>📖 Теория: Полиморфизм в ООП</h4>
                        <p><strong>Полиморфизм</strong> - возможность объектов с одинаковой спецификацией иметь различную реализацию.</p>
                        <p>В этом примере:</p>
                        <ul>
                            <li>Оба класса имеют методы <code>calculateQuality()</code> и <code>displayInfo()</code></li>
                            <li>Производный класс переопределяет эти методы</li>
                            <li>При вызове одинаковых методов получаем разное поведение</li>
                        </ul>
                    </div>

                    <form method="post" class="galaxy-container">
                        <div class="form-section">
                            <h4>🔹 Базовый класс: Computer</h4>
                            <div class="input-group">
                                <label>Наименование процессора:</label>
                                <input type="text" name="processor_name1"
                                       value="<?= isset($_POST['processor_name1']) ? htmlspecialchars($_POST['processor_name1']) : 'Intel Core i5' ?>"
                                       class="cosmic-input" required>
                            </div>

                            <div class="input-group">
                                <label>Тактовая частота (МГц):</label>
                                <input type="number" name="processor_freq1"
                                       value="<?= isset($_POST['processor_freq1']) ? $_POST['processor_freq1'] : 3200 ?>"
                                       step="100" min="1000" max="5000" class="cosmic-input" required>
                            </div>

                            <div class="input-group">
                                <label>Объем оперативной памяти (Мб):</label>
                                <input type="number" name="ram_size1"
                                       value="<?= isset($_POST['ram_size1']) ? $_POST['ram_size1'] : 8192 ?>"
                                       step="1024" min="1024" max="65536" class="cosmic-input" required>
                            </div>
                        </div>

                        <div class="form-section">
                            <h4>🔹 Производный класс: ComputerWithHDD</h4>
                            <div class="input-group">
                                <label>Наименование процессора:</label>
                                <input type="text" name="processor_name2"
                                       value="<?= isset($_POST['processor_name2']) ? htmlspecialchars($_POST['processor_name2']) : 'Intel Core i7' ?>"
                                       class="cosmic-input" required>
                            </div>

                            <div class="input-group">
                                <label>Тактовая частота (МГц):</label>
                                <input type="number" name="processor_freq2"
                                       value="<?= isset($_POST['processor_freq2']) ? $_POST['processor_freq2'] : 3600 ?>"
                                       step="100" min="1000" max="5000" class="cosmic-input" required>
                            </div>

                            <div class="input-group">
                                <label>Объем оперативной памяти (Мб):</label>
                                <input type="number" name="ram_size2"
                                       value="<?= isset($_POST['ram_size2']) ? $_POST['ram_size2'] : 16384 ?>"
                                       step="1024" min="1024" max="65536" class="cosmic-input" required>
                            </div>

                            <div class="input-group">
                                <label>Объем винчестера (Гб):</label>
                                <input type="number" name="hdd_size2"
                                       value="<?= isset($_POST['hdd_size2']) ? $_POST['hdd_size2'] : 1000 ?>"
                                       step="100" min="100" max="5000" class="cosmic-input" required>
                            </div>
                        </div>

                        <div class="button-group group-center">
                            <button type="submit" class="quantum-button">
                                🚀 Создать объекты и показать полиморфизм
                            </button>
                        </div>
                    </form>

                    <?php if ($computer1 && $computer2): ?>
                        <div class="result-box">
                            <h3>🎯 Демонстрация полиморфизма:</h3>
                            <p class="info-text">Оба объекта имеют методы с одинаковыми именами, но разной реализацией</p>

                            <div class="computers-comparison">
                                <?php $computer1->displayInfo(); ?>
                                <?php $computer2->displayInfo(); ?>
                            </div>

                            <div class="polymorphism-explanation">
                                <h4>💡 Что демонстрирует полиморфизм:</h4>
                                <div class="explanation-grid">
                                    <div class="explanation-item">
                                        <h5>Базовый класс Computer</h5>
                                        <p><code>calculateQuality():</code><br>0.1 × частота + RAM</p>
                                    </div>
                                    <div class="explanation-item">
                                        <h5>Производный класс ComputerWithHDD</h5>
                                        <p><code>calculateQuality():</code><br>базовое_качество + 0.5 × HDD</p>
                                    </div>
                                </div>
                                <p>Оба класса имеют метод <code>displayInfo()</code> с разным форматированием вывода</p>
                            </div>
                        </div>
                    <?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                        <div class="error-box">
                            <h4>⚠️ Ошибка</h4>
                            <p>Не удалось создать объекты. Проверьте правильность введенных данных.</p>
                        </div>
                    <?php else: ?>
                        <div class="info-box">
                            <h4>ℹ️ Инструкция</h4>
                            <p>Заполните форму и нажмите "Создать объекты" для демонстрации полиморфизма.</p>
                            <p>Вы увидите как одинаковые методы работают по-разному в разных классах.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </details>
        </div>
    </details>

    <!-- Lab6 -->
    <details id="Lab6">
        <summary class="mainSummary">📁 Lab6 - Файловая система и деревья каталогов</summary>
        <div>
            <div class="nebula-panel">
                <h3>📚 О Lab6</h3>
                <p>Работа с файловой системой, рекурсивный обход каталогов и построение дерева.</p>
                <ul>
                    <li><strong>Дерево каталогов</strong> - рекурсивный вывод структуры папок и файлов</li>
                </ul>
            </div>

            <details id="Lab6_1">
                <summary>Дерево каталогов</summary>
                <div>
                    <?php
                    function getFileIcon($filename) {
                        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                        $icons = [
                                'doc' => '📄', 'docx' => '📄', 'pdf' => '📄',
                                'xls' => '📊', 'xlsx' => '📊', 'csv' => '📊',
                                'htm' => '🌐', 'html' => '🌐',
                                'txt' => '📝', 'md' => '📝',
                                'css' => '🎨', 'scss' => '🎨', 'sass' => '🎨',
                                'php' => '⚙️', 'js' => '📜', 'json' => '📜',
                                'jpg' => '🖼️', 'jpeg' => '🖼️', 'png' => '🖼️', 'gif' => '🖼️', 'svg' => '🖼️',
                                'zip' => '📦', 'rar' => '📦', '7z' => '📦'
                        ];
                        return $icons[$extension] ?? '📄';
                    }

                    function buildDirectoryTree($dir, $level = 0) {
                        $result = '';
                        $items = scandir($dir);
                        $items = array_filter($items, function($item) {
                            return !in_array($item, ['.', '..']);
                        });

                        if (empty($items)) {
                            return $result;
                        }

                        $folders = [];
                        $files = [];
                        foreach ($items as $item) {
                            $fullPath = $dir . '/' . $item;
                            if (is_dir($fullPath)) {
                                $folders[] = $item;
                            } else {
                                $files[] = $item;
                            }
                        }

                        sort($folders);
                        sort($files);
                        $sortedItems = array_merge($folders, $files);

                        $result .= '<ul class="tree-level-' . $level . '">';
                        foreach ($sortedItems as $item) {
                            $fullPath = $dir . '/' . $item;
                            if (is_dir($fullPath)) {
                                $hasChildren = count(scandir($fullPath)) > 2;
                                $result .= '<li class="folder-item">';
                                if ($hasChildren) {
                                    $result .= '<span class="folder-toggle" onclick="toggleFolder(this)">';
                                    $result .= '<span class="folder-icon">📂</span>';
                                    $result .= '<span class="folder-name">' . htmlspecialchars($item) . '</span>';
                                    $result .= '</span>';
                                    $result .= buildDirectoryTree($fullPath, $level + 1);
                                } else {
                                    $result .= '<span class="folder-empty">';
                                    $result .= '<span class="folder-icon">📁</span>';
                                    $result .= '<span class="folder-name">' . htmlspecialchars($item) . '</span>';
                                    $result .= '</span>';
                                }
                                $result .= '</li>';
                            } else {
                                $icon = getFileIcon($item);
                                $result .= '<li class="file-item">';
                                $result .= '<span class="file">';
                                $result .= '<span class="file-icon">' . $icon . '</span>';
                                $result .= '<span class="file-name">' . htmlspecialchars($item) . '</span>';
                                $result .= '</span>';
                                $result .= '</li>';
                            }
                        }
                        $result .= '</ul>';
                        return $result;
                    }

                    $rootDirectory = __DIR__;
                    $directoryTree = buildDirectoryTree($rootDirectory);
                    ?>

                    <div class="nebula-panel">
                        <h4>📖 Теория: Рекурсивный обход файловой системы</h4>
                        <p>Использование рекурсивной функции для построения дерева каталогов.</p>
                        <p>Функции: <code>scandir()</code>, <code>is_dir()</code>, <code>pathinfo()</code></p>
                    </div>

                    <div class="directory-tree">
                        <h3>🌳 Дерево каталогов: <?= htmlspecialchars(basename($rootDirectory)) ?></h3>
                        <div class="tree-controls">
                            <button onclick="expandAll()" class="quantum-button">📂 Развернуть все</button>
                            <button onclick="collapseAll()" class="neon-button-secondary">📁 Свернуть все</button>
                        </div>

                        <?php if (!empty($directoryTree)): ?>
                            <div class="tree-container">
                                <?= $directoryTree ?>
                            </div>
                        <?php else: ?>
                            <div class="info-box">
                                <p>📭 Каталог пуст</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="code-explanation">
                        <h5>💻 Рекурсивная функция построения дерева:</h5>
                        <pre><code>function buildDirectoryTree($dir, $level = 0) {
    $items = scandir($dir);
    $items = array_filter($items, function($item) {
        return !in_array($item, ['.', '..']);
    });

    // Разделение на папки и файлы
    $folders = []; $files = [];
    foreach ($items as $item) {
        $fullPath = $dir . '/' . $item;
        if (is_dir($fullPath)) {
            $folders[] = $item;
        } else {
            $files[] = $item;
        }
    }

    // Рекурсивный вызов для папок
    foreach ($folders as $folder) {
        buildDirectoryTree($dir . '/' . $folder, $level + 1);
    }
}</code></pre>
                    </div>
                </div>
            </details>
        </div>
    </details>
</main>
<script src="script.js"></script>
</body>
</html>