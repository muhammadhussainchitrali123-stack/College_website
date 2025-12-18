<?php
session_start();
session_destroy();
header("Location: ./index.php"); // path adjust if dashboard in admin subfolder
exit;
