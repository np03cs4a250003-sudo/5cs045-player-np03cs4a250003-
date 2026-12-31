<?php
require __DIR__. "/connect.php";
if($_SERVER['REQUEST_METHOD']==="POST"){
	$player_name = $_POST['player_name'];
	$age = $_POST['age'];
	$city_id = $_POST['city_id'];
	$sql="insert into exam_players(player_name,age,city_id) 
							values(?,?,?)";
	$stmt=$pdo->prepare($sql);
	$stmt->execute([$player_name,$age,$city_id]);
	header("Location: index.php");
	exit();
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" href="style.css">

</head>
<body>
<h1> PLAYERS </h1>
	<!-- form -->
	<form action="" method="post">
	player_name: <input type="text" name="player_name"><br>
	age: <input type="number" name="age"><br>
	city_id: <input type="number" name="city_id"><br>
	<input type="submit">
	</form>
<br>
<br>

<!-- HTML TAble -->
<table>
  <tr>
    <th>player_name</th>
    <th>age</th>
    <th>city_name</th>
  </tr>
  	<?php 
  		$sql = "select player_name,age,city_name 
  				from exam_cities
  				join exam_players
  				on exam_cities.city_id=exam_players.city_id";
  		$stmt=$pdo->prepare($sql);
  		$stmt->execute();
  		$result = $stmt->FETCHALL(PDO::FETCH_ASSOC);
  	?>
  	<?php foreach($result as $row){ ?>
  	<tr>

    	<td><?= htmlspecialchars($row['player_name'])?></td>
    	<td><?= htmlspecialchars($row['age'])?></td>
    	<td><?= htmlspecialchars($row['city_name'])?></td>
      </tr>

   <?php } ?>
</table>
</body>
</html>