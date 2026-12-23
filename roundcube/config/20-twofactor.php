<?php
// Aktivalja a twofactor_gauthenticator plugint (l. ../Dockerfile a
// telepiteshez) - a plugin SAJAT config fajlja (force_enrollment_users
// stb.) nem ide, hanem a plugins/twofactor_gauthenticator/config.inc.php-ba
// kerul (l. ../twofactor_gauthenticator.config.inc.php, a Dockerfile
// masolja oda build-kor).
$config['plugins'][] = 'twofactor_gauthenticator';
