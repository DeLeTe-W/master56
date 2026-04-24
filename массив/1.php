<!DOCTYPE html>
<html lang="ru">
<head>	
	<meta charset="UTF-8">
	<title>Программирование на языке PHP</title>
</head>
<body>
<?php
$prepod = [
    'fam' => 'Иванов',
    'name' => 'Иван',
    'otch' => 'Иванович',
    'datar' => '15.05.1985',
    'dolj' => 'Учитель математики',
    'kategoria' => 'Высшая',
    'obrazovanie' => 'Высшее(магистратура)',
    'zaved' => 'МГУ им. М.В.Ломоносова',
    'kvalif' => 'Математик, преподаватель',
    'CTTez' => 'Математика, Информатика',
    'Ctaj' => '5',
    'PolnStaj' => '12',
    'email' => 'ivanov_i@example.com',
];

$indexArray = array_values($prepod);
var_dump ($indexArray);
?>
</body>
</html>	