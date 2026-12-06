#!/usr/bin/env bash
# Check the code the user typed. recipient must be the same number the code was sent to.
# Usage: BSI_API_KEY=... ./otp-verify.sh 9647701234567 <id from otp-send> <code>
set -euo pipefail
PHONE="${1:?phone}"; ID="${2:?id from otp/send}"; CODE="${3:?code the user typed}"
curl -sS -X POST "${BSI_BASE_URL:-https://gateway.standingtech.com/api/v5}/otp/verify" \
  -H "Authorization: Bearer ${BSI_API_KEY:?set BSI_API_KEY}" \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d "{\"recipient\":\"$PHONE\",\"id\":\"$ID\",\"code\":\"$CODE\"}"
echo
# {"status":"success"} = correct. 1512 = wrong code. 1507 = expired or locked (5 wrong attempts).
