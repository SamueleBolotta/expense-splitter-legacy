<?php
/**
 * report.php — generazione report PDF spese condivise
 * marco, 2013-2014
 *
 * ATTENZIONE: questo script non gira da quando è andato via marco (fine 2014).
 * Il server Apache è stato spento nel 2016. Non tentare di eseguirlo senza
 * riconfigurare il path di FPDF e il DB MySQL (che non esiste più).
 *
 * Lasciato qui per documentazione storica e per capire il formato del file
 * di input che expenses.py scriveva in /tmp/expense_report_input.txt
 */

// --- configurazione hardcoded (stessa logica di expenses.py) ---
define('DB_HOST', '192.168.1.50');
define('DB_USER', 'expense_user');
define('DB_PASS', 'Mysql2014!');         // TODO: spostare fuori dal codice
define('DB_NAME', 'expense_splitter');
define('FPDF_PATH', '/opt/fpdf/fpdf.php');

// --- path del file di input generato da Python ---
define('INPUT_FILE', '/tmp/expense_report_input.txt');
define('OUTPUT_DIR', '/opt/expense-splitter/report/');

// require_once(FPDF_PATH);   // non attivo — FPDF non installato da anni

/**
 * Legge il file di input scritto da expenses.py (Python)
 * Formato:
 *   ## SALDI
 *   nome:importo
 *   ## TRANSAZIONI
 *   da->a:importo
 */
function leggi_input_python($path) {
    if (!file_exists($path)) {
        error_log("report.php: file input non trovato: $path");
        return array('saldi' => array(), 'transazioni' => array());
    }

    $saldi = array();
    $transazioni = array();
    $sezione = '';

    $righe = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($righe as $riga) {
        $riga = trim($riga);
        if ($riga === '## SALDI') {
            $sezione = 'saldi';
            continue;
        }
        if ($riga === '## TRANSAZIONI') {
            $sezione = 'transazioni';
            continue;
        }
        if ($sezione === 'saldi' && strpos($riga, ':') !== false) {
            list($nome, $importo) = explode(':', $riga, 2);
            $saldi[trim($nome)] = floatval($importo);
        }
        if ($sezione === 'transazioni' && strpos($riga, ':') !== false) {
            list($movimento, $importo) = explode(':', $riga, 2);
            // movimento è "da->a"
            if (strpos($movimento, '->') !== false) {
                list($da, $a) = explode('->', $movimento, 2);
                $transazioni[] = array(
                    'da'      => trim($da),
                    'a'       => trim($a),
                    'importo' => floatval($importo),
                );
            }
        }
    }

    return array('saldi' => $saldi, 'transazioni' => $transazioni);
}

/**
 * Genera il "PDF" — in realtà era HTML con stili inline nel 2013,
 * poi doveva diventare un vero PDF con FPDF nel 2014. Non è mai diventato niente.
 */
function genera_report_html($dati) {
    $html = '<html><head><meta charset="utf-8">';
    $html .= '<style>body{font-family:monospace;} table{border-collapse:collapse;}';
    $html .= 'td,th{border:1px solid #ccc;padding:4px 8px;}</style>';
    $html .= '</head><body>';
    $html .= '<h2>Expense Splitter v1.3 — Report</h2>';

    // saldi
    $html .= '<h3>Saldi</h3><table>';
    $html .= '<tr><th>Nome</th><th>Saldo (EUR)</th><th>Stato</th></tr>';
    foreach ($dati['saldi'] as $nome => $saldo) {
        $stato = $saldo > 0 ? 'CREDITORE' : ($saldo < 0 ? 'DEBITORE' : 'PARI');
        $colore = $saldo > 0 ? 'green' : ($saldo < 0 ? 'red' : 'gray');
        $html .= "<tr><td>$nome</td>";
        $html .= "<td style='color:$colore;text-align:right;'>" . number_format($saldo, 2) . "</td>";
        $html .= "<td>$stato</td></tr>";
    }
    $html .= '</table>';

    // transazioni
    $html .= '<h3>Pagamenti da effettuare</h3>';
    if (empty($dati['transazioni'])) {
        $html .= '<p>Nessun pagamento necessario.</p>';
    } else {
        $html .= '<table>';
        $html .= '<tr><th>Da</th><th>A</th><th>Importo (EUR)</th></tr>';
        foreach ($dati['transazioni'] as $t) {
            $html .= "<tr><td>{$t['da']}</td><td>{$t['a']}</td>";
            $html .= "<td style='text-align:right;'>" . number_format($t['importo'], 2) . "</td></tr>";
        }
        $html .= '</table>';
    }

    $html .= '<p><small>generato da report.php — expense-splitter 2014</small></p>';
    $html .= '</body></html>';
    return $html;
}

/**
 * Salva il report su file.
 * TODO: implementare la versione PDF con FPDF (rimasto stub)
 */
function salva_report($html, $nome_file) {
    $path = OUTPUT_DIR . $nome_file;
    if (!is_dir(OUTPUT_DIR)) {
        // mkdir(OUTPUT_DIR, 0755, true);  // commentato: i permessi sul server erano un casino
        error_log("report.php: output dir non esiste: " . OUTPUT_DIR);
        return false;
    }
    return file_put_contents($path, $html) !== false;
}

// --- esecuzione principale ---
// (non attiva — PHP non gira da quando è andato via marco)
/*
$dati = leggi_input_python(INPUT_FILE);
$html = genera_report_html($dati);
$nome = 'report_' . date('Ymd_His') . '.html';
if (salva_report($html, $nome)) {
    echo "report salvato: $nome\n";
} else {
    echo "errore nel salvataggio del report\n";
    exit(1);
}
*/

// echo "report.php: esecuzione disabilitata\n";
?>
