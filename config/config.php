<?php
if (!defined('APP_NAME')) define('APP_NAME', 'VoxReport');
if (!defined('APP_VERSION')) define('APP_VERSION', '1.0.0');
if (!defined('BASE_URL')) define('BASE_URL', 'http://localhost/voxreport/public');
if (!defined('ROOT_PATH')) define('ROOT_PATH', dirname(__DIR__));
if (!defined('UPLOAD_PATH')) define('UPLOAD_PATH', ROOT_PATH . '/public/uploads');
if (!defined('LOG_PATH')) define('LOG_PATH', ROOT_PATH . '/logs');

if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'voxreport');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

if (!defined('SESSION_LIFETIME')) define('SESSION_LIFETIME', 3600);

if (!defined('LANGUES')) define('LANGUES', [
    'fr-FR' => 'Français',
    'en-US' => 'English',
    'ar-SA' => 'العربية',
    'es-ES' => 'Español',
]);

if (!defined('STATUTS')) define('STATUTS', [
    'nouveau'  => ['label' => 'Nouveau',  'color' => 'primary'],
    'en_cours' => ['label' => 'En cours', 'color' => 'warning'],
    'traite'   => ['label' => 'Traité',   'color' => 'success'],
    'rejete'   => ['label' => 'Rejeté',   'color' => 'danger'],
]);

date_default_timezone_set('Europe/Paris');