#!/usr/bin/env bash
# Send a verification code: WhatsApp first, SMS if WhatsApp can't deliver.
# Usage: BSI_API_KEY=... BSI_SENDER_ID=YourApp ./otp-send.sh 9647701234567 [en|ar|ku|fa]
set -euo pipefail
PHONE="${1:?phone number, e.g. 9647701234567}"; LANG_CODE="${2:-en}"
curl -sS -X POST "${BSI_BASE_URL:-https://gateway.standingtech.com/api/v5}/otp/send" \
  -H "Authorization: Bearer ${BSI_API_KEY:?set BSI_API_KEY}" \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d "{\"recipient\":\"$PHONE\",\"sender_id\":\"${BSI_SENDER_ID:?set BSI_SENDER_ID}\",\"channel\":\"whatsapp\",\"fallback\":\"sms\",\"message\":\"auto\",\"lang\":\"$LANG_CODE\"}"
echo
# Success: {"status":"success","message":"Your message was accepted","id":"6745f1c2a9e3b"}  -> keep the id
