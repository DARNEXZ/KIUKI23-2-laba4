<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login = $_POST["login"];
    $password = $_POST["password"];

    $data = file("users.txt", FILE_IGNORE_NEW_LINES);

    list($correctLogin, $correctPassword) = explode(":", $data[0]);

    if ($login === $correctLogin && $password === $correctPassword) {
        echo "<center><h2>Ви увійшли</h2></center> ";
    } else {
        echo "<center><h2>Невірний логін або пароль</h2><center>";
    }

} else {
    echo "<center><h2>Дані не отримані. Поверніться на <a href='index.html'>Вхід</a>.</h2></center>";
}
?>
    