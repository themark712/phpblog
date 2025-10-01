<?php

if (!empty($_SESSION['user'])) {
    unset($_SESSION['user']);
    unset($_SESSION['username']);
    unset($_SESSION['role']);
}
redirect('home');