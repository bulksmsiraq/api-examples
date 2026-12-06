#!/usr/bin/env bash
# Send an approved WhatsApp template (utility or marketing). Templates are approved by Meta and added to your
# account by our team first. Format: "(template_name)(param1)(param2)..."
# Usage: BSI_API_KEY=... BSI_SENDER_ID=YourBrand ./whatsapp-template.sh 9647701234567 "(order_shipped)(Ahmed)(578687237)" [en|ar]
set -euo pipefail
PHONE="${1:?phone}"; MSG="${2:?(template)(param1)...}"; LANG_CODE="${3:-en}"
BODY=$(python3 -c 'import json,sys;print(json.dumps({"recipient":sys.argv[1],"sender_id":sys.argv[2],"message":sys.argv[3],"lang":sys.argv[4]}))' "$PHONE" "${BSI_SENDER_ID:?set BSI_SENDER_ID}" "$MSG" "$LANG_CODE")
curl -sS -X POST "${BSI_BASE_URL:-https://gateway.standingtech.com/api/v5}/whatsapp/send" \
  -H "Authorization: Bearer ${BSI_API_KEY:?set BSI_API_KEY}" \
  -H "Content-Type: application/json" -H "Accept: application/json" -d "$BODY"
echo
# 1215 = unknown template for this sender, 1200 = missing parameter, 1219 = wrong format.
