<?php
session_start();     // Saioa hasi (saioa existitzen dela ziurtatzeko)
session_destroy();   // Saioa ezabatu (logout)

header("Location: ../../login.html"); // Saioa amaitu ondoren, login orrira bueltatu
exit;
?>
