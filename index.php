<?php
/**
 * webroot folder
 */
define("WEBROOT", dirname(__FILE__));

/**
 * root folder
 */
define("ROOT", dirname(WEBROOT));


include_once '_config/config.php';
include_once '_functions/functions.php';
include_once '_classes/Autoloader.php';
Autoloader::register();
include_once '_config/db.php';
include_once './TCPDF/tcpdf.php';


if(isset($_GET['page']) AND !empty($_GET['page'])) {

    $pages  = trim(strtolower($_GET['page']));

} else {
    $pages = 'login';
}

$allPages = scandir('controllers/');


if (in_array($pages.'_controller.php', $allPages)) {

    include_once 'controllers/'.$pages.'_controller.php';
    include_once 'views/'.$pages.'_view.php';

} else {
    redirect('404');
}