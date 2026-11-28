# Reverse Proxy Configuration

Pathary works behind reverse proxies like Nginx, Traefik, Caddy, or HAProxy. This document covers the required configuration.

## Quick Setup

1. Set `APPLICATION_URL` to your public URL (e.g., `https://<your_domain>`)
2. Configure your reverse proxy to forward required headers
3. Set `TRUSTED_PROXIES` to the address of the proxy (production image)
3. Ensure WebSocket/long-polling is not blocked (if using real-time features)

## Environment Variables

| Variable | Required | Description |
|----------|----------|-------------|
| `APPLICATION_URL` | Yes | Your public-facing URL (e.g., `https://<your_domain>`). Must match the URL users access in their browser. |
| `ENABLE_HSTS` | No | `1` lets Pathary send `Strict-Transport-Security` itself. Default `0`; see [HSTS](#hsts). |
| `TRUSTED_PROXIES` | Behind a proxy | IPs/CIDRs of the reverse proxy, comma or space separated (e.g. `192.168.1.10` or `172.18.0.0/16`). Unset: `X-Forwarded-For`/`-Proto` are ignored. |

`TRUSTED_PROXIES` lists the addresses (IPs or CIDRs, comma or space separated) of the reverse proxy in front of the production image, e.g. the IP of Nginx Proxy Manager. Only for requests arriving from one of these addresses does Apache take the client IP from `X-Forwarded-For` (REMOTE_ADDR, used by rate limiting and the security log) and set `HTTPS=on` when `X-Forwarded-Proto` is `https` (secure cookies, generated URLs). If it is unset, both headers are ignored: a client could otherwise spoof its IP or the scheme. Set it to the narrowest address possible; a proxy on the same Docker network has a fixed IP only if you assign one.

## Nginx Configuration

```nginx
server {
    listen 443 ssl http2;
    server_name <your_domain>;

    # SSL configuration
    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/key.pem;

    location / {
        proxy_pass http://pathary-app:80;

        # Required headers
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_set_header X-Forwarded-Host $host;

        # WebSocket support (if needed)
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";

        # Timeouts
        proxy_connect_timeout 60s;
        proxy_send_timeout 60s;
        proxy_read_timeout 60s;
    }
}
```

## Traefik Configuration

```yaml
# docker-compose.yml with Traefik labels
services:
  pathary:
    labels:
      - "traefik.enable=true"
      - "traefik.http.routers.pathary.rule=Host(`<your_domain>`)"
      - "traefik.http.routers.pathary.entrypoints=websecure"
      - "traefik.http.routers.pathary.tls=true"
      - "traefik.http.services.pathary.loadbalancer.server.port=80"
```

## Caddy Configuration

```
<your_domain> {
    reverse_proxy pathary-app:80
}
```

Caddy automatically handles forwarded headers and SSL.

## Required Proxy Headers

These headers should be forwarded by your reverse proxy:

| Header | Purpose |
|--------|---------|
| `Host` | Original host header |
| `X-Real-IP` | Client's real IP address |
| `X-Forwarded-For` | Chain of proxy IPs |
| `X-Forwarded-Proto` | Original protocol (http/https) |
| `X-Forwarded-Host` | Original host requested by client |

## X-Movary-Client Header

The `X-Movary-Client` header is used internally for API authentication to identify the client type. **You do not need to configure this in your proxy** - the web UI sends it automatically via JavaScript.

If you see "Missing request header X-Movary-Client" errors:
1. This is handled automatically by the web interface
2. The application normalizes header casing to work with proxies that alter header case
3. No proxy configuration is needed for this header

## Cookie Settings

When running behind HTTPS, cookies are automatically set with:
- `Secure` flag (for HTTPS)
- `SameSite=Lax` (CSRF protection)

Ensure your proxy correctly forwards the `X-Forwarded-Proto: https` header so the application knows it's behind SSL.

## HSTS

Pathary does not send `Strict-Transport-Security` by default. The reverse proxy terminates TLS and should set HSTS for the host (Nginx Proxy Manager: "HSTS Enabled" in the SSL tab); a second header from the application would duplicate it, possibly with different values.

Set `ENABLE_HSTS=1` only if no proxy sets the header, e.g. when TLS terminates in front of Pathary without HSTS support. Pathary then sends `Strict-Transport-Security: max-age=31536000` on https requests (`HTTPS=on` from a trusted proxy, or an `APPLICATION_URL` starting with `https://`). It never sends the header over plain http. Accepted values for enabling: `1`, `true`, `on`, `yes`; anything else keeps it off.

## Troubleshooting

### Login fails with "Missing request header X-Movary-Client"

This error should not occur with recent versions. The application normalizes HTTP header casing to handle proxies that alter header case (e.g., converting `X-Movary-Client` to `x-movary-client`).

If you still see this error:
1. Check browser developer tools → Network tab → look at the login request
2. Verify the `X-Movary-Client` header is present in the request
3. Check if your proxy is stripping custom headers (some WAFs do this)

### Redirect loops or wrong URLs

1. Verify `APPLICATION_URL` matches your public URL exactly
2. Include the protocol: `https://<your_domain>` not just `<your_domain>`
3. Do not include a trailing slash

### Mixed content warnings

Ensure `X-Forwarded-Proto: https` is being forwarded so the app generates HTTPS URLs.

## Docker Compose Example with Nginx Proxy

```yaml
version: '3.8'

services:
  pathary:
    image: ghcr.io/leepeuker/pathary:latest
    environment:
      - APPLICATION_URL=https://<your_domain>
      - DATABASE_MODE=mysql
      - DATABASE_MYSQL_HOST=mysql
      - DATABASE_MYSQL_NAME=<database_name>
      - DATABASE_MYSQL_USER=<database_user>
      - DATABASE_MYSQL_PASSWORD=<database_password>
    networks:
      - proxy
      - internal

  mysql:
    image: mysql:8.4
    environment:
      - MYSQL_DATABASE=<database_name>
      - MYSQL_USER=<database_user>
      - MYSQL_PASSWORD=<database_password>
      - MYSQL_ROOT_PASSWORD=<mysql_root_password>
    volumes:
      - mysql_data:/var/lib/mysql
    networks:
      - internal

networks:
  proxy:
    external: true
  internal:

volumes:
  mysql_data:
```
