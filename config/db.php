<?php
$pdo = new PDO(
 "mysql:host=localhost;dbname=np03cs4a240142;charset=utf8",
 "np03cs4a240142",
 "VGIsiDOknV",
 [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
 ]
);
