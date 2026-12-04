<?php
 require_once __DIR__ .'/../src/index.php';
 if(addition(3,5)===8){
    echo "teste addition reussi";
 }else{
    echo "teste de adition pas reussi";
    exit(1);
 }
  if(multiplication(3,5)===15){
    echo "teste multiplication reussi";
 }else{
    echo "teste de multiplication pas reussi";
    exit(1);
 }
 ?>