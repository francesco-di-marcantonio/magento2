#!/bin/bash

# Verifica se il processo cron .. in esecuzione
if pgrep -x "/usr/sbin/crond" > /dev/null 2>&1; then
    # Processo trovato, esito positivo
    exit 0
else
    # Processo non trovato, esito negativo
    exit 1
fi
 