# expense-splitter-legacy

Sistema di gestione spese condivise, versione 2014.

## Contesto

Scritto da marco nel 2013-2014 per gestire le spese del team durante le trasferte.
Nessuna dipendenza esterna: gira con `python3` standard.

## Come farlo girare

```bash
python3 expenses.py
```

Oppure importare il modulo:

```python
import expenses as e
e.aggiungi_spesa("marco", 90.0, ["marco", "ana", "bea"], "ristorante")
e.calcola_tutto()
```

## Importare da CSV

```bash
# formato: payer,importo,p1|p2|p3,categoria,valuta
python3 -c "import expenses as e; e.importa_da_csv('spese.csv')"
```

## Note importanti

- Non ci sono test. La cartella `tests/` esiste ma è vuota.
- I saldi usano `float` — i centesimi non sempre tornano a zero.
- Le credenziali SMTP e Stripe sono hardcoded in `expenses.py` (noto).
- `legacy/report.php` non gira dal 2015 (server Apache spento).
- `scripts/deploy.sh` fa riferimento a un server non più attivo.

## File

```
expenses.py          modulo principale (tutto qui)
config.ini           configurazione d'epoca
legacy/report.php    vecchio script PHP di generazione PDF (non attivo)
scripts/deploy.sh    deploy manuale su 192.168.1.50 (non attivo)
tests/__init__.py    cartella test vuota
```
