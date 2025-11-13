<?php
$pdf = new Pdf('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->setPrintFooter(false);
$pdf->setPrintHeader(false);
$pdf->SetAutoPageBreak(true, 10);
$pdf->SetFont ('helvetica', '', '8' , '', 'default', true );


writePdf($pdf,$data,$bulan,$tahun);
           
$pdf->Output(substr('Report', 0, 18) . '.pdf', 'I');

function writePdf($pdf,$data,$bulan,$tahun)
{
    

    $pdf->AddPage();
    $html = '<style>
    .border, .border tr td {
        border: 0.5px solid black;
    }</style>
    <table>
        <tr>
            <td align="center" width="100%"></td>
        </tr>
        <tr>
            <td align="center">
                <h3>REPORT GAJI PEGAWAI BULAN ( '.$bulan.'  '.$tahun.' )</h3>
            </td>
        </tr>
    </table><br><br>

    <table border="0.5">
        <tr>
            <td align="center" rowspan="2">No</td>
            <td align="center" rowspan="2">Nama</td>
            <td align="center" rowspan="2">NIP</td>
            <td align="center" colspan="4" >Gaji</td>
            <td align="center" colspan="4" >Potongan</td>
            <td align="center" rowspan="2">Bruto</td>
            <td align="center" rowspan="2">Netto</td>
        </tr>
        <tr>
            <td align="center" >Pokok</td>
            <td align="center" >Prestasi</td>
            <td align="center" >Beban</td>
            <td align="center" >Objektif</td>
            <td align="center" >Bank</td>
            <td align="center" >Arisan</td>
            <td align="center" >Koperasi</td>
            <td align="center" >Lain</td>
        </tr>';
         $no = 0;
        for ($i = 0; $i < count($data); $i++) {
            $no++;
            $html .= '
                    <tr>
                        <td align="center">'.$no.'</td>
                        <td align="center">'.$data[$i]->name_karyawan.'</td>
                        <td align="center">'.$data[$i]->nip.'</td>
                        <td align="center">'.number_format($data[$i]->gaji_pokok).'</td>
                        <td align="center">'.number_format($data[$i]->tpp_prestasi).'</td>
                        <td align="center">'.number_format($data[$i]->tpp_beban_kerja).'</td>
                        <td align="center">'.number_format($data[$i]->tpp_objektif).'</td>
                        <td align="center">'.number_format($data[$i]->potongan_bank).'</td>
                        <td align="center">'.number_format($data[$i]->potongan_arisan).'</td>
                        <td align="center">'.number_format($data[$i]->potongan_koperasi).'</td>
                        <td align="center">'.number_format($data[$i]->potongan_lainnya).'</td>
                        <td align="center">'.number_format($data[$i]->total_bruto).'</td>
                        <td align="center">'.number_format($data[$i]->total_netto).'</td>
                    </tr>';
        }
        $html .= '</table>';
    $pdf->writeHTML($html);

   
}


