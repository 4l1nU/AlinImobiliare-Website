<?php

require_once('./config/constants.php');
session_start();
session_destroy();

header("refresh:0; url=" . BASE_URL . '/');
