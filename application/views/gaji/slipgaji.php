<?php
$pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->setPrintFooter(false);
$pdf->setPrintHeader(false);
$pdf->SetAutoPageBreak(true, 10);


writePdf($pdf,$data);
           
$pdf->Output(substr($data->kode_gaji, 0, 18) . '.pdf', 'I');

function writePdf($pdf,$data)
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
                <h3>SLIP GAJI</h3>
            </td>
        </tr>
    </table><br><br>

    <table>
        <tr>
            <td width="20%"> Periode  </td>
            <td width="2%"> : </td>
            <td align="left"> '.$data->periode.' </td>
        </tr>
        <tr>
            <td width="20%"> Nama  </td>
            <td width="2%"> : </td>
            <td align="left"> '.$data->name_karyawan.' </td>
        </tr>
        <tr>
            <td width="20%"> Jabatan &nbsp;  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> '.$data->jabatan.' </td>
        </tr>
        <tr>
            <td width="15%"> </td>
        </tr>

        <tr>
            <td width="20%"> Gaji Pokok  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> Rp.'.number_format($data->gaji_pokok).' </td>
        </tr>
        <tr>
            <td width="20%"> Tpp Prestasi  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> Rp.'.number_format($data->tpp_prestasi).' </td>
        </tr>
        <tr>
            <td width="20%"> Tpp Beban Kerja  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> Rp.'.number_format($data->tpp_beban_kerja).' </td>
        </tr>
        <tr>
            <td width="20%"> Tpp Objektif  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> Rp.'.number_format($data->tpp_objektif).' </td>
        </tr>
        <tr>
            <td width="15%"> </td>
        </tr>
        <tr>
            <td width="20%" align="center"> <u><i>Potongan</i></u> </td>
        </tr>
        <tr>
            <td width="20%"> Bank  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> Rp.'.number_format($data->potongan_bank).' </td>
        </tr>
        <tr>
            <td width="20%"> Koperasi  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> Rp.'.number_format($data->potongan_koperasi).' </td>
        </tr>
        <tr>
            <td width="20%"> Arisan  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> Rp.'.number_format($data->potongan_arisan).' </td>
        </tr>
        <tr>
            <td width="20%"> Lainnya  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> Rp.'.number_format($data->potongan_lainnya).' </td>
        </tr>
        <tr>
            <td width="15%"> </td>
        </tr>
        <tr>
            <td width="20%" align="center"> <u>Total Bruto</u>  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> Rp.'.number_format($data->gaji_pokok+ $data->tpp_prestasi+ $data->tpp_beban_kerja+$data->tpp_objektif).' </td>
        </tr>
        <tr>
            <td width="20%" align="center"> <u>Potongan</u>  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> Rp.'.number_format($data->potongan_bank+ $data->potongan_koperasi+ $data->potongan_arisan+$data->potongan_lainnya).' </td>
        </tr>
        <tr>
            <td width="20%" align="center"> <u>Total Netto</u>  </td>
            <td align="left" width="2%"> : </td>
            <td align="left"> Rp.'.number_format($data->total_netto).' </td>
        </tr>

        <tr>
            <td width="15%"> </td>
        </tr>
        <tr>
            <td width="50%"></td>
            <td width="10%" align="center"> <u>Jakarta</u>  </td>
            <td align="left" width="2%"> , </td>
            <td align="left"> '.($data->date_gaji).' </td>
        </tr>
        <tr>
            <td width="15%"> </td>
        </tr>
        <tr>
            <td width="15%"> </td>
        </tr>
        <tr>
            <td width="15%"> </td>
        </tr>
        <tr>
            <td width="60%"></td>
            <td width="10%" align="center"> <u>(HRD)</u>  </td>
            <td align="left" width="2%">  </td>
            <td align="left">  </td>
        </tr>
       
    </table><br><br>
    
    ';
    $pdf->writeHTML($html);

   
}


