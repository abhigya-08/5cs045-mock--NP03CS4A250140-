<?php
require 'connect.php';

$error = '';
$title = '';
$pages = '';
if([$_GET['REQUEST METHOD']==="POST"){
	$title = $_GET['title'];
	$pages = $_GET['pages'];
	if($title == ''){
		$error = 'Title required!!';
	}
	elseif($pages == ''){
		$error = 'Pages required!!';
	}

	if(!error){|
		try{
			$stmt = $pdo -> prepare(
				'Insert INTO exam_books'
			)
		}
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<h1>ADD BOOKS</h1>
	<? php if(!error):?>
	<form method="post">
		<label for="title">Title</label>
		<input type="text" name="Title" id ="Title">
		<br><br>
		<label for="pages">Pages</label>
		<input type="number" name="pages" id="pages">
		<br><br>
		<button>Submit</button>
	</form>
	<?end phpif;?>
</body>
</html>