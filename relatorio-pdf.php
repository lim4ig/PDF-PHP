<?php
// Fazer o download do DomPDF e colocar na pasta do seu projeto
// Extrair o arquivo e deixar tudo dentro da pasta dompdf/ (tomar cuidado com subpastas)

//incluir o autoloader
require_once 'dompdf/autoload.inc.php';

//Referencias necessárias
use Dompdf\Dompdf;

$relatorio = "
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Gerar PDF</title>
    <style>
        body{ font-family:Arial, sans-serif }
        h1{ color:#006699 ; text-align: center}
        p{ font-size: 16px; line-height:1.5 }

    </style>
</head>
<body>
    <h1>Relatório de Vendas do Trimestre</h1>
    <p>Este relatório contém as informações dos meses Janeiro, Fevereiro e Março de 2026</p>
</body>
</html>
";

// instantiate and use the dompdf class
$dompdf = new Dompdf();
$dompdf->loadHtml($relatorio);

// (Optional) Setup the paper size and orientation
$dompdf->setPaper('A4', 'portrait'); //portrait = folha de pé , landscape = folha deitada

// Render the HTML as PDF
$dompdf->render();

// Output the generated PDF to Browser
$dompdf->stream("vendas.pdf", array("Attachment" => true)); // true = download, false = navegador
?>