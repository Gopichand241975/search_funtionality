<?php
$h='localhost';
$u='root';
$p='';
$d='blog_app';
try{
  $x=new PDO("mysql:host=$h;dbname=$d;charset=utf8mb4",$u,$p);
  $x->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}catch(Exception $e){
  exit('DB_FAIL');
}
