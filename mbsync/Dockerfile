FROM debian:bookworm-slim

# apt-get upgrade (2026-12-23 pótolva) - ugyanaz a minta, mint a
# dovecot/Dockerfile-ban: enélkül a base image csomagjai a bookworm-slim
# tag ÉPÍTÉSKORI állapotában fagynak be, és soha nem kapnak biztonsági
# frissítést újra-build nélkül (ez volt az eredeti "elavult image" hiba).
RUN apt-get update && \
    apt-get upgrade -y && \
    apt-get install -y --no-install-recommends isync ca-certificates && \
    rm -rf /var/lib/apt/lists/*

COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]
