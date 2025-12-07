<?php
// For Vercel deployment, use environment variables
define('DB_HOST', getenv('DB_HOST'));
define('DB_USER', getenv('DB_USER'));
define('DB_PASS', getenv('DB_PASS'));
define('DB_NAME', getenv('DB_NAME'));
date_default_timezone_set('Asia/Kolkata');
?>