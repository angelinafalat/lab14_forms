<?php
require __DIR__ . '/../vendor/autoload.php';


use Respect\Validation\Validator as valid;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $errors = [];

    if (!valid::stringType()->notEmpty()->validate($name)) {
        $errors[] = "Поле 'Ім'я' не може бути порожнім.";
    }

    if (!valid::email()->validate($email)) {
        $errors[] = "Введіть коректний Email.";
    }

    echo '<link rel="stylesheet" href="../public/style.css">';
    echo '<div style="max-width: 300px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px;">';

    if ($errors) {
        echo "<h3 class='error'>Виникли помилки:</h3><ul>";
        foreach ($errors as $err) {
            echo "<li style='color: red;'>" . htmlspecialchars($err) . "</li>";
        }
        echo "</ul>";
        echo "<a href='../public/form.html' style='display:block; text-align:center; margin-top:10px;'>Назад до форми</a>";
    } else {
        echo "<h3 style='color: green;'>Успіх!</h3>";
        echo "<p>Дякуємо, <b>" . htmlspecialchars($name) . "</b>!</p>";
        echo "<p>Ми зв'яжемося з вами на: <b>" . htmlspecialchars($email) . "</b></p>";
    }
    echo '</div>';

} else {
    echo "Будь ласка, відкрийте <a href='../public/form.html'>форму</a>.";
}
?>