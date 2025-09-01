<?php
session_start();
include_once("conexao_estudante.php");  // Certifique-se de que o caminho está correto

require('tcpdf/tcpdf.php');  // Certifique-se de que o caminho está correto

class MYPDF extends TCPDF {
    // Cabeçalho
    public function Header() {
        $this->SetFont('helvetica', 'B', 10);
        $this->Cell(0, 10, 'Relatorio de Alunos', 0, 1, 'C');
        $this->Ln(5);
        $this->SetFont('helvetica', 'B', 8);

        $header = array('Nome', 'Nome do Pai', 'Nome da Mae', 'Naturalidade', 'Data de Nascimento', 'Genero', 'BI/Passaporte', 'Data de Emissao', 'Rua/Avenida/Bairro', 'Numero', 'Telefone', 'Classe','Valor_da_Matricula');
        $widths = array(30, 30, 30, 20, 25, 15, 35, 25, 40, 10, 20, 10,30);  // Ajuste das larguras das colunas
        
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

$querySelect = $link->query("SELECT * FROM aluno");

$widths = array(30, 30, 30, 20, 25, 15, 35, 25, 40, 10, 20, 10);  // Ajuste das larguras das colunas

while ($registros = $querySelect->fetch_assoc()) {
    $pdf->Cell($widths[0], 10, $registros['nome'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[1], 10, $registros['nome_do_pai'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[2], 10, $registros['nome_da_mae'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[3], 10, $registros['naturalidade'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[4], 10, $registros['data_de_nascimento'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[5], 10, $registros['genero'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[6], 10, $registros['bi_passaporte'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[7], 10, $registros['data_de_emissao'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[8], 10, $registros['rua_avenida_bairro'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[9], 10, $registros['numero_da_rua_avenida_bairro'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[10], 10, $registros['numero_de_telefone'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[11], 10, $registros['classe'], 1, 0, 'C', 0, '', 1);
    $pdf->Cell($widths[11], 10, $registros['valor_da_matricula'], 1, 0, 'C', 0, '', 1);
    $pdf->Ln();
}

$pdf->Output();
?>
