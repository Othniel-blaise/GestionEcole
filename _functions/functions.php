<?php


function str_secur($string)
{
  return htmlspecialchars($string);
}


function debug($var)
{
  echo '<pre>';
  var_dump($var);
  echo '</pre>';
}


function redirect($location)
{
  return header("Location: $location");
}

function uploadFile($name, $code_association, $uploadDirectory)
{
  $uploadFile = $uploadDirectory . $_FILES[$name]['name']; {
    if ($_FILES[$name]['name'] != "") {
      if(move_uploaded_file($_FILES[$name]['tmp_name'], $uploadFile)){
              Document::AJOUT_DOCUMENT("1", $code_association, $uploadDirectory);
      }else{
        return false;
      }
    } else {
      Document::AJOUT_DOCUMENT("2", $code_association, "");
    }
  }
}
