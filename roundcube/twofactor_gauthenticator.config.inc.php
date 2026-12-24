<?php
// twofactor_gauthenticator plugin sajat config fajlja - l. Dockerfile
// (COPY-val kerul a plugins/twofactor_gauthenticator/config.inc.php
// helyere, mert ez NEM a Roundcube fo configjanak resze).
//
// force_enrollment_users=true: MINDENKINEK kotelezo a 2FA beallitasa
// legkozelebbi bejelentkezeskor, nem csak opcionalis - a user kifejezett
// kerese ("sajat totp"), nem egy opt-in kiegeszito.
$rcmail_config['force_enrollment_users'] = true;
$rcmail_config['force_enrollment_users_list'] = array();

// Nincs IP-alapu kivetel (sem LAN-nak) - a webmail ugyis LAN+VPN-re van
// szukitve haloazt/Apache szinten (l. gmail_stack docker-compose.yml +
// ikermail.ddns.net.conf), a 2FA ETTOL FUGGETLEN, masodik vedelmi reteg
// (pl. ha egy LAN-os eszkoz vagy a VPN-hitelesito adat kompromittalodik).
$rcmail_config['whitelist'] = array();

// Minden userre vonatkozik, ezert a users_allowed_2FA SZANDEKOSAN nincs
// beallitva: az ures tomb itt azt jelenti, hogy SENKI (nem azt, hogy
// mindenki), es akkor a kikenyszeritett beallitooldal 524-es hibat ad.

// "emlekezz erre az eszkozre 30 napig" - kenyelmi kompromisszum, nem
// minden bejelentkezesnel kell ujra TOTP-kodot beirni ugyanarrol a
// bongeszorol/eszkozrol.
$rcmail_config['allow_save_device_30days'] = true;

// Sikertelen 2FA-probalkozasok naplozasa - ugyanaz a celja, mint a
// meglevo config/10-fail2ban.php log_logins-janak (brute-force
// eszlelheto legyen), bar a tenyleges fail2ban filter/jail ehhez meg
// NEM keszult el kulon (l. CLAUDE.md jegyzet).
$rcmail_config['enable_fail_logs'] = true;

// Lockout: 5 egymas utani rossz TOTP-kod utan novekvo varakozas, majd
// 15 perces zar - a plugin sajat, beepitett brute-force vedelme.
$rcmail_config['twofactor_lockout_delays'] = array(1, 2, 5, 20, 60, 300, 600);
$rcmail_config['twofactor_lockout'] = 900;

$rcmail_config['twofactor_trusted_proxies'] = array();
$rcmail_config['twofactor_formfield_as_password'] = false;
$rcmail_config['twofactor_pref_encrypt'] = false;
