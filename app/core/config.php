<?php

if ($_SERVER['SERVER_NAME'] == "localhost") {
    define('ROOT', 'https://localhost/phpblog/public');
} else {
    define('ROOT', 'http://retro.mypressonline.com/public');
}

define('APP_NAME', "Retro Blog");
define('USER_IMGS','assets/images/users/');
define('POST_IMGS','assets/images/posts/');
