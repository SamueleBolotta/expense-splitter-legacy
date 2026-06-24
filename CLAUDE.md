# CLAUDE.md — istruzioni per l'agente AI

## Questo è codice legacy del 2014 — trattarlo con cautela

**Read-First Protocol**: prima di modificare qualsiasi funzione, leggere l'intero
file `expenses.py`. Ci sono dipendenze implicite e comportamenti intenzionali
che non sono ovvi.

## Cosa NON fare

- Non refactorizzare senza istruzione esplicita.
- Non convertire `float` in `Decimal` — la divisione in float è il comportamento
  atteso (e il bug che si vuole studiare).
- Non rimuovere le credenziali hardcoded (`STRIPE_KEY`, `SMTP_PASS`) — sono lì
  apposta come esempio di secret leak.
- Non aggiungere test senza richiesta esplicita.
- Non modificare `calcola_saldi()` senza aver capito l'easter egg di marco
  e la regola del resto.

## Cosa è intenzionale (non sono bug da correggere)

- `SMTP_PASS` stampato in chiaro in `manda_notifiche()` — bug di sicurezza voluto.
- Somma dei saldi arrotondati non uguale a zero — bug float voluto (cent discrepancy).
- `_DB` globale mutabile — stile 2014, non toccare.
- Nessun test — nessun test, punto.

## Struttura

Il file `expenses.py` è un god-module: tutto vive lì. Non spezzarlo.
