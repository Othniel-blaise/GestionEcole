<?php

require_once '_classes/DB.php';

$db = new DB(DATABASE_HOST,DATABASE_NAME,DATABASE_USER, DATABASE_PASSWORD);

$db->setFetchMode(PDO::FETCH_ASSOC);
