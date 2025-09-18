<?php

session_name("cakestore_session");
session_start();
session_unset();
session_destroy();
header("Location: home.php");
exit();