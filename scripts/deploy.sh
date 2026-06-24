#!/bin/bash
# deploy.sh — deploy manuale su prod
# marco, 2014
#
# USO: bash scripts/deploy.sh
#
# Copia i file sul server di produzione via SCP e riavvia il cron.
# ATTENZIONE: non usare senza aver avvisato il team — il server è condiviso.
#
# Ultimo utilizzo: novembre 2014 (da allora il server è fermo)

SERVER="192.168.1.50"
SERVER_USER="deploy"
DEPLOY_PATH="/opt/expense-splitter/"
LOG_FILE="/tmp/deploy_expense.log"

echo "=== deploy expense-splitter v1.3 ==="
echo "server: $SERVER_USER@$SERVER:$DEPLOY_PATH"
echo "timestamp: $(date)"

# --- pre-checks ---
if [ ! -f "expenses.py" ]; then
    echo "[ERRORE] expenses.py non trovato — eseguire dalla root del progetto"
    exit 1
fi

# ping server
# ping -c1 $SERVER > /dev/null 2>&1
# if [ $? -ne 0 ]; then
#     echo "[ERRORE] server $SERVER non raggiungibile"
#     exit 1
# fi

echo "[INFO] copia file su server..."
# scp expenses.py $SERVER_USER@$SERVER:$DEPLOY_PATH
# scp config.ini  $SERVER_USER@$SERVER:$DEPLOY_PATH
# scp legacy/report.php $SERVER_USER@$SERVER:/var/www/html/expense/legacy/

echo "[INFO] riavvio cron sul server..."
# ssh $SERVER_USER@$SERVER "crontab -l | grep expense"
# ssh $SERVER_USER@$SERVER "touch /tmp/expense_restart"

echo "[INFO] verifica deploy..."
# ssh $SERVER_USER@$SERVER "cd $DEPLOY_PATH && python3 -c 'import expenses; print(expenses.VERSION_STRING)'"

echo "[OK] deploy completato (simulato — server non raggiungibile)"
echo "vedere $LOG_FILE per i dettagli"

# log
echo "$(date) deploy eseguito da $(whoami)" >> $LOG_FILE
