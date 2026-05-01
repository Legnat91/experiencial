<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "reserva_experiencial";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("error de conexion" . $conn->connect_error);
}

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$date=$_POST['date'];
$counter=$_POST['counter'];
$shift=$_POST['shift'];
$area=$_POST['area'];
$type=$_POST['type'];
$special=$_POST['special'];
$coment=$_POST['coment'];

if(empty($name)||empty($email)||empty($phone)||empty($date)||empty($counter)||empty($shift)||empty($area)||empty($type)||empty($special)){
    echo "<div class='errorMensaje'> Todos los campos son obligatorios.</div>";
    exit;
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo "<div class='errorMensaje'>Por favor ingrese un email valido </div>";
    exit;
}

if($date<date("Y-m-d")){
    echo("Error fecha");
}

$stmt=$conn->prepare("INSERT INTO reserva (name,email,phone,date,counter,shift, area,type,special,coment) VALUES (?,?,?,?,?,?,?,?,?,?)");
if($stmt===false){
    die("Error en la preparacion de la consulat: ". $conn->error);
}
$stmt->bind_param("ssssisssss",$name,$email,$phone,$date,$counter,$shift,$area,$type,$special,$coment);

if($stmt->execute()){
    echo "<div>Nuevo registro creado</div>";
}else{
    echo "<div>Error".$stmt->error . "</div>";
}

$stmt->close();
$conn->close();