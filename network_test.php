<?php
$host = '134.90.167.42';
$ports = [10306, 10307, 3306];

echo "<h2>Проверка соединения с $host</h2>";

foreach ($ports as $port) {
    $connection = @fsockopen($host, $port, $errno, $errstr, 3);
    if ($connection) {
        echo "<p style='color:green'>✅ Порт $port открыт</p>";
        fclose($connection);
    } else {
        echo "<p style='color:red'>❌ Порт $port закрыт: $errstr</p>";
    }
}

// Проверка через ping (только если разрешён)
echo "<h3>Проверка через system ping:</h3>";
$result = @exec("ping -c 1 $host 2>&1");
echo "<pre>$result</pre>";
?>