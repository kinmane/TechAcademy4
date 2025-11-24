<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/helpers.php';

Auth::logout();
setSuccess('Logout realizado com sucesso!');
redirect(url('public/index.php'));
