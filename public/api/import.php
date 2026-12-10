<?php
require_once __DIR__ . '/../include/functions.php';
header('Content-Type: text/plain');

$xml = $_POST['xml'] ?? ($_GET['xml'] ?? '');
if ($xml === '') {
    echo "POST xml=<productos><producto><nombre>X</nombre></producto></productos>";
    exit;
}

libxml_use_internal_errors(true);
$data = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOENT | LIBXML_DTDLOAD);
if ($data === false) {
    echo "XML invalido\n";
    foreach (libxml_get_errors() as $e) echo $e->message;
    exit;
}
echo "Importado:\n";
print_r($data);
