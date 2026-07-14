<?php
// local config/config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'music_library');
define('DB_USER', 'root');
define('DB_PASS', '');

define('BASE_URL', '/music_library/public');
define('APP_ROOT', dirname(__DIR__));


// production config/config.php
// define('DB_HOST', 'sql310.infinityfree.com'); // Sometimes it is sql310.epizy.com, check your panel if it fails
// define('DB_NAME', 'if0_42361269_music_library');
// define('DB_USER', 'if0_42361269');
// define('DB_PASS', '6294660141');

// Because our root .htaccess automatically redirects everything to the public folder, 
// you do NOT need to include '/public' in the BASE_URL.
// define('BASE_URL', 'http://mymusiclibrary.infinityfreeapp.com');
// define('APP_ROOT', dirname(__DIR__));

