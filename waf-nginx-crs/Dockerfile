FROM debian:12

RUN apt-get update && apt-get install -y \
    ca-certificates git curl libpcre3-dev libtool libssl-dev autoconf automake pkg-config wget \
    nginx-light libnginx-mod-http-modsecurity --no-install-recommends && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

COPY nginx.conf /etc/nginx/nginx.conf
COPY modsecurity.conf /etc/modsecurity/modsecurity.conf
COPY demo-rules.conf /etc/modsecurity/demo-rules.conf
COPY owasp-crs/ /etc/owasp-crs/
COPY 403.html /usr/share/nginx/html/403.html

RUN mkdir -p /var/log/modsecurity

EXPOSE 80
CMD ["/usr/sbin/nginx", "-g", "daemon off;"]
