#!/usr/bin/env bash
# Send an approved WhatsApp template (utility or marketing). Templates are approved by Meta and added to your
# account by our team first. Your template names and how many values each needs: portal > Templates > My templates.
# Usage: BSI_API_KEY=... BSI_SENDER_ID=YourBrand ./whatsapp-template.sh 9647701234567 order_shipped [en|ar] Ahmed 578687237
#   -> sends "template": "order_shipped", "param1": "Ahmed", "param2": "578687237"
# (The older "message": "(order_shipped)(Ahmed)(578687237)" format still works.)
set -euo pipefail
PHONE="${1:?phone}"; TEMPLATE="${2:?template name}"; LANG_CODE="${3:-en}"; shift 3 || shift $#
BODY=$(python3 -c '
import json, sys
phone, sender, template, lang, *params = sys.argv[1:]
body = {"recipient": phone, "sender_id": sender, "template": template, "lang": lang}
body.update({f"param{i}": p for i, p in enumerate(params, start=1)})
print(json.dumps(body))' "$PHONE" "${BSI_SENDER_ID:?set BSI_SENDER_ID}" "$TEMPLATE" "$LANG_CODE" "$@")
curl -sS -X POST "${BSI_BASE_URL:-https://api.bulksmsiraq.com/api/v5}/whatsapp/send" \
  -H "Authorization: Bearer ${BSI_API_KEY:?set BSI_API_KEY}" \
  -H "Content-Type: application/json" -H "Accept: application/json" -d "$BODY"
echo
# 1215 = template not set up for your Sender ID, 1200 = a value is missing, 1219 = neither template nor message sent.
