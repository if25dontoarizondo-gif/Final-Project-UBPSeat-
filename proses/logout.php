<?php
require __DIR__ . '/../autoload.php';

Core\Session::logout();
redirect('../index.php');
