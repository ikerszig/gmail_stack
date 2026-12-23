FROM roundcube/roundcubemail:latest

# 2026-12-23, user igeny: a Roundcube webmail eddig csak jelszoval volt
# vedve (nincs MFA) - sajat TOTP (Google Authenticator-kompatibilis) 2FA
# plugin hozzaadva. A verzio egy KONKRET commit SHA-ra van rogzitve
# (nincs stabil Packagist/semver release ehhez a csomaghoz, csak
# dev-master) - igy egy jovobeli image-rebuild nem huz be eszrevetlenul
# egy at nem tekintett, uj commitot (supply-chain kockazat), ugyanaz az
# elv, mint a requirements.txt-k pinnelt verzioinal.
RUN composer require --no-interaction \
    alexandregz/twofactor_gauthenticator:dev-master#b6afa8f44b1fb005a5a5e3e49e468070899b206a

# A plugin SAJAT config fajlja (plugins/<name>/config.inc.php) - ez NEM a
# /var/roundcube/config/*.php automatikus include-olasi pontja (az csak a
# fo Roundcube configot bovíti), ezert kulon kell bemasolni.
COPY twofactor_gauthenticator.config.inc.php /var/www/html/plugins/twofactor_gauthenticator/config.inc.php
