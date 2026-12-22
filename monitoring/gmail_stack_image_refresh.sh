#!/bin/sh
# gmail_stack_image_refresh.sh
#
# Napi újra-build a sima "debian:bookworm-slim" alapú image-eknek
# (dovecot, mbsync-sync) - ezek Dockerfile-ja `apt-get upgrade`-del fut,
# DE ez csak AZNAP, buildkor éri el a frissítéseket. Újra-build nélkül a
# csomagok a legutóbbi build napján befagynak, és sosem kapnak biztonsági
# frissítést (ez volt az eredeti "elavult mbsync image" hiba, 2026-12-23
# javítva a Dockerfile-ban is - l. mbsync/Dockerfile). A napi 10:00-as
# ütemezés a már bevált check_python_updates.sh mintáját követi (l. pl.
# Split/smsAppWebServer crontab-ja) - azok pip-csomagokat ellenőriznek,
# ez a Debian apt-csomagokra való megfelelője.
#
# `--pull` friss `debian:bookworm-slim` base image-et is húz, nem csak a
# cache-elt réteget használja újra.
#
# Deploy: /root/gmail_stack_image_refresh.sh   (chmod +x)
# Cron:   0 10 * * * /root/gmail_stack_image_refresh.sh >/dev/null 2>&1

set -u

STACK_DIR=/opt/stacks/gmail_stack
LOG_DIR="/var/log/gmail_stack"
LOG="$LOG_DIR/image_refresh.log"
MAX_LOG_LINES=1000

mkdir -p "$LOG_DIR"

ts() { date '+%Y-%m-%d %H:%M:%S'; }
log() { printf '%s %s\n' "$(ts)" "$1" >> "$LOG"; }

trim_log() {
  [ -f "$LOG" ] || return 0
  lines=$(wc -l < "$LOG")
  if [ "$lines" -gt "$MAX_LOG_LINES" ]; then
    tail -n "$MAX_LOG_LINES" "$LOG" > "$LOG.tmp" && mv "$LOG.tmp" "$LOG"
  fi
}

log "=== image refresh start ==="
cd "$STACK_DIR" || { log "FATAL: cannot cd to $STACK_DIR"; trim_log; exit 1; }

OUT=$(docker compose build --pull --no-cache dovecot mbsync-sync 2>&1)
RC=$?
log "build exit=$RC"
if [ "$RC" -ne 0 ]; then
  log "build output: $OUT"
  trim_log
  exit 1
fi

OUT2=$(docker compose up -d dovecot mbsync-sync 2>&1)
RC2=$?
log "up exit=$RC2"
if [ "$RC2" -ne 0 ]; then
  log "up output: $OUT2"
fi

log "=== image refresh end: ok=$([ "$RC2" -eq 0 ] && echo 1 || echo 0) ==="
trim_log

[ "$RC2" -eq 0 ] && exit 0
exit 1
