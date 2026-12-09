#!/bin/bash
cd /home/claude/export
python3 export.py > /tmp/bouw.log 2>&1 && rm -rf site/agenda/feed site/fotoalbum/feed && rm -rf site/fotopakket && python3 fotopakket.py >> /tmp/bouw.log 2>&1 && echo BOUW-KLAAR >> /tmp/bouw.log
