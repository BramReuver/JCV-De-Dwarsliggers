#!/usr/bin/env bash
# Maakt jcv-dwarsliggers-thema.zip van de map thema/ (zonder git- en systeembestanden).
set -e
cd "$(dirname "$0")"
rm -rf .zipbouw jcv-dwarsliggers-thema.zip
mkdir .zipbouw
cp -R thema .zipbouw/jcv-dwarsliggers-2027
cd .zipbouw
zip -rq ../jcv-dwarsliggers-thema.zip jcv-dwarsliggers-2027 -x "*.DS_Store" -x "*/.git*"
cd ..
rm -rf .zipbouw
versie=$(grep -m1 '^Version:' thema/style.css | awk '{print $2}')
echo "Klaar: jcv-dwarsliggers-thema.zip (versie $versie)"
