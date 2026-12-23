FROM roundcube/roundcubemail:latest

# 2026-12-23, user igeny: a Roundcube webmail eddig csak jelszoval volt
# vedve (nincs MFA) - sajat TOTP (Google Authenticator-kompatibilis) 2FA
# plugin hozzaadva. A verzio egy KONKRET commit SHA-ra van rogzitve
# (nincs stabil Packagist/semver release ehhez a csomaghoz, csak
# dev-master) - igy egy jovobeli image-rebuild nem huz be eszrevetlenul
# egy at nem tekintett, uj commitot (supply-chain kockazat), ugyanaz az
# elv, mint a requirements.txt-k pinnelt verzioinal.
#
# FONTOS: NEM /var/www/html-ben (a WORKDIR-ban) kell telepiteni! A
# hivatalos kepkezelo docker-entrypoint.sh-ja a VALODI, "sajat" Roundcube
# forrast /usr/src/roundcubemail-ban tartja, es MINDEN konteiner-inditaskor
# onnan masolja at (tar-ral) /var/www/html-be, ha az nincs perzisztens
# kotetre mentve (nalunk nincs) - tehat barmi, amit build-kor /var/www/html-be
# telepitunk, az ELSO konteiner-inditaskor csendben FELULiRODIK/eltunik. Elo
# teszttel derult ki (a plugin "ERROR: Failed to load plugin file" hibat
# adott inditaskor, mert csak a lent kulon COPY-zott config.inc.php maradt
# meg, a composer-telepitett plugin-kod nem).
# "cd &&", NEM "WORKDIR" - a WORKDIR megvaltoztatna a konteiner VEGLEGES
# munkakonyvtarat is, ami elso korben eppen ezt tortte el (Apache
# DocumentRoot/entrypoint utvonalak /var/www/html-hez kepest szamitodnak).
RUN cd /usr/src/roundcubemail && composer require --no-interaction \
    alexandregz/twofactor_gauthenticator:dev-master#b6afa8f44b1fb005a5a5e3e49e468070899b206a

# A plugin SAJAT config fajlja (plugins/<name>/config.inc.php) - ez NEM a
# /var/roundcube/config/*.php automatikus include-olasi pontja (az csak a
# fo Roundcube configot bovíti), ezert kulon kell bemasolni.
COPY twofactor_gauthenticator.config.inc.php /usr/src/roundcubemail/plugins/twofactor_gauthenticator/config.inc.php
