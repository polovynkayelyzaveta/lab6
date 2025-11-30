<?php
// info.php

echo "<h1>Інформація про систему</h1>";

// 1. Інформація про серверну ОС та ПЗ
echo "<p><strong>Версія серверного ПЗ:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";

// 2. IP адреса клієнта
echo "<p><strong>Ваша IP адреса:</strong> " . $_SERVER['REMOTE_ADDR'] . "</p>";

// 3. Інформація про браузер
echo "<p><strong>Ваш браузер:</strong> " . $_SERVER['HTTP_USER_AGENT'] . "</p>";

echo "<hr>";

// 4. Повна інформація про PHP (тут можна буде перевірити, чи працює mysqli)
phpinfo();
?>