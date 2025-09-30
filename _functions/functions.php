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

function anneescolaire(){

	$date = date("m");
	if ($date>=7)
	{
	return date("Y")."-".(date("Y")+1);

	} else{

	return (date("Y")-1)."-".date("Y"); 
	}
}
	function dateDuJour(){

            setlocale(LC_TIME, 'fr', 'fr_FR', 'fr_FR.ISO8859-1');
             echo strftime("%A %d %B %Y.");
	}

	function dateEntree(){

		 return date("d-m-Y");
}

	function scolaire(){

		$date = date("m");
		if ($date >= 7)
		{
		echo	date("Y")." - ".(date("Y")+1);
	
		} else{
	
	echo	(date("Y")-1)." - ".date("Y"); 
		}
	}

	function info(){

		$mois = date("m");
		if ($mois == 7 )
		{
		echo	"Faites le bilan de l'année car nous passerons à l'année scolaire suivante en Août Merci";
	
		} 
	}

