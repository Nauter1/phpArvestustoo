<?php
$servernimi = "localhost";
$kasutajanimi ='opilaneKaur';
$parool = '12345';
$andmebaasinimi = 'Konsultatsioon';
$yhendus=new mysqli($servernimi,$kasutajanimi,$parool,$andmebaasinimi);
$yhendus->set_charset("utf8");
/*
$servernimi = "d141156.mysql.zonevs.eu";
$kasutajanimi ='d141156_kaurtest';
$parool = 'ExtremityTrinity101';
$andmebaasinimi = 'd141156_phpbaas';
$yhendus=new mysqli($servernimi,$kasutajanimi,$parool,$andmebaasinimi);
$yhendus->set_charset("utf8");

*/