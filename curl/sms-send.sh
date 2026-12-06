#!/usr/bin/env bash
# Send an SMS (order updates, alerts, campaigns) under your registered Sender ID.
# Usage: BSI_API_KEY=... BSI_SENDER_ID=YourBrand ./sms-send.sh 9647701234567 "Your order is on its way"
set -euo pipefail
PHONE="${1:?phone}"; TEXT="${2:?message text}"
BODY=$(python3 -c 'import json,sys;print(json.dumps({"recipient":sys.argv[1],"sender_id":sys.argv[2],"message":sys.argv[3]}))' "$PHONE" "${BSI_SENDER_ID:?set BSI_SENDER_ID}" "$TEXT")
curl -sS -X POST "${BSI_BASE_URL:-https://gateway.standingtech.com/api/v5}/sms/send" \
  -H "Authorization: Bearer ${BSI_API_KEY:?set BSI_API_KEY}" \
  -H "Content-Type: application/json" -H "Accept: application/json" -d "$BODY"
echo
# Response includes data.sms_count (parts) and data.cost. English: 160 chars per part, Arabic/Kurdish: 70.
