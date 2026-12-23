<?php
require 'connect.php';

$books = [];

$stmt = $pdo -> prepare(
	'SELECT * from exam_books'
);

$books = $stmt -> execute();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>
		EXAM BOOKS
	</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1>EXAM BOOKS</h1>
	<div class="books">
		<?php foreach($books as $book):?>
			<div class="book">
				<b><?=htmlspecialchars($book['title']);?></b>
				<br>
				<b><?=htmlspecialchars($book['pages']);?></b>
			</div>
		<?php endforeach;?>
	</div>
</body>
</html>