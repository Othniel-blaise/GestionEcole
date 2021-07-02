<?php


function str_secur($string)
{
  return htmlspecialchars($string);
}


function debug($var)
{
 echo '<pre>';
 var_dump($var);
 echo'</pre>';
}


function redirect($location)
{
  return header("Location: $location");
}

