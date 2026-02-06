<?php

// dirname(__DIR__) sẽ lấy đường dẫn thư mục cha (toithichphim)
require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/db.php'; 

$clientID = '1021190295168-vsv0rk0pmnq169f4ru3msve4v8oi1js2.apps.googleusercontent.com';
$clientSecret = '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';
$redirectUri = 'http://localhost/doan2/toithichphim/login_google/callback.php';

$client = new Google_Client();
$client->setClientId($clientID);
$client->setClientSecret($clientSecret);
$client->setRedirectUri($redirectUri);
$client->addScope("email");
$client->addScope("profile");