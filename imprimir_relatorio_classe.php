<?php
session_start();
include_once("conexao_classe.php");  // Certifique-se de que o caminho está correto

require('tcpdf/tcpdf.php');  // Certifique-se de que o caminho está correto

class MYPDF extends TCPDF {
    // Cabeçalho
    public function Header() {
        $this->SetFont('helvetica', 'B', 10);
        $this->Cell(0, 10, 'Relatorio de Classe', 0, 1, 'C');
        $this->Ln(5);
        $this->SetFont('helvetica', 'B', 8);

        $header = array('Nome','Data de Nascimento','Telefone', 'Classe','Nome_da_Classe');
        $widths = array(20, 20, 20, 20,20,20);  // Ajuste das larguras das colunas
        
        foreach ($header as $i => $col) {
            $this->Cell($widths[$i], 10, $col, 1, 0, 'C', 0, '', 1);
        }
        $this->Ln();
    }

    // Rodapé
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Pagina '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, 0, 'C');
    }
}

$pdf = new MYPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 8);

$querySelect = $link->query("SELECT * FROM class");

$widths = array(20, 20, 20, 20,20,20);  // Ajuste das larguras das colunas

while ($registros = $querySelect->fetch_assoc()) {
    $pdf->Cell($widths[0], 10, $registros['codigo'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[1], 10, $registros['nome'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[2], 10, $registros['data_de_nascimento'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[3], 10, $registros['telefone'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[4], 10, $registros['classe'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[5], 10, $registros['nome_da_classe'], 1, 0, 'C', 0, '', 1);
    $pdf->Ln();
}

$pdf->Output();

?>


