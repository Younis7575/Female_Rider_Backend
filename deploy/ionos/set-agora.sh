#!/usr/bin/env bash
# Turns on in-app calls. Usage: set-agora.sh   (asks for the Agora App ID and Primary Certificate)
# The App Certificate is read at a hidden prompt and written to .env only (never echoed or logged).
set -euo pipefail
APP_DIR="${APP_DIR:-$HOME/femalerider-api}"
PHP_BIN="${PHP_BIN:-/usr/bin/php8.4-cli}"
APP_ID="${1:-}"
if [ -z "$APP_ID" ]; then read -rp "Paste the Agora App ID, then Enter: " APP_ID; fi
read -rsp "Paste the Agora Primary Certificate (hidden), then Enter: " CERT; echo
CERT="$CERT" APP_ID="$APP_ID" APP_DIR="$APP_DIR" "$PHP_BIN" -r '
  $f = getenv("APP_DIR")."/.env";
  $s = file_get_contents($f);
  $set = function ($k, $v) use (&$s) {
    $line = $k."=".$v;
    $s = preg_match("/^".$k."=.*$/m", $s) ? preg_replace_callback("/^".$k."=.*$/m", fn () => $line, $s) : rtrim($s)."\n".$line."\n";
  };
  $id = preg_replace("/[^a-fA-F0-9]/", "", getenv("APP_ID"));
  $cert = preg_replace("/[^a-fA-F0-9]/", "", getenv("CERT"));
  if (strlen($id) !== 32 || strlen($cert) !== 32) { fwrite(STDERR, "ERROR: App ID and certificate must both be 32 hex characters.\n"); exit(1); }
  $set("AGORA_APP_ID", $id);
  $set("AGORA_APP_CERTIFICATE", $cert);
  file_put_contents($f, $s); chmod($f, 0600);'
unset CERT
"$PHP_BIN" "$APP_DIR/artisan" config:cache >/dev/null
"$PHP_BIN" "$APP_DIR/artisan" tinker --execute='echo app(App\Services\Calls\TripCallService::class)->enabled() ? "OK: in-app calls are ON. You can close this tab.\n" : "ERROR: calls still off\n";'
