<?php

function namalengkapdisp($gdpn='', $nama='', $gblk='')
{
	if($gdpn != '')
		$gdpn1 = $gdpn.' ';
	else{
		$gdpn1 = '';
	}

	if($gblk != '')
		$gblk1 = ', '.$gblk;
	else{
		$gblk1 = '';
	}
	return $gdpn1.$nama.$gblk1;
}

function tgldisp($var = '')
{
	$arrbln['01'] = "Januari";
	$arrbln['02'] = "Pebruari";
	$arrbln['03'] = "Maret";
	$arrbln['04'] = "April";
	$arrbln['05'] = "Mei";
	$arrbln['06'] = "Juni";
	$arrbln['07'] = "Juli";
	$arrbln['08'] = "Agustus";
	$arrbln['09'] = "September";
	$arrbln['10'] = "Oktober";
	$arrbln['11'] = "Nopember";
	$arrbln['12'] = "Desember";
	return substr($var,8,2).' '.$arrbln[substr($var,5,2)].' '.substr($var,0,4);
}

function tulis_tgl_garing_pendek($var='')
{
	return substr($var,8,2).'/'.substr($var,5,2).'/'.substr($var,0,4);
}

function tulis_tgl_waktu_garing_pendek($var='')
{
	return substr($var,8,2).'/'.substr($var,5,2).'/'.substr($var,0,4).' '.substr($var,11,5);
}

function addOrdinalNumberSuffix($num) {
    if (!in_array(($num % 100),array(11,12,13))){
      switch ($num % 10) {
        // Handle 1st, 2nd, 3rd
        case 1:  return $num.'st';
        case 2:  return $num.'nd';
        case 3:  return $num.'rd';
      }
    }
    return $num.'<sup>th</sup>';
  }


function tulis_tglpanjang_waktu($var=''){
	$arrbln['01'] = "Januari";
	$arrbln['02'] = "Pebruari";
	$arrbln['03'] = "Maret";
	$arrbln['04'] = "April";
	$arrbln['05'] = "Mei";
	$arrbln['06'] = "Juni";
	$arrbln['07'] = "Juli";
	$arrbln['08'] = "Agustus";
	$arrbln['09'] = "September";
	$arrbln['10'] = "Oktober";
	$arrbln['11'] = "Nopember";
	$arrbln['12'] = "Desember";
	return substr($var,8,2).' '.$arrbln[substr($var,5,2)].' '.substr($var,0,4).'; '.substr($var,11,5);
}

function tulis_tglpanjang_waktu_en($var=''){
	$arrbln['01'] = "January";
	$arrbln['02'] = "February";
	$arrbln['03'] = "March";
	$arrbln['04'] = "April";
	$arrbln['05'] = "May";
	$arrbln['06'] = "June";
	$arrbln['07'] = "July";
	$arrbln['08'] = "August";
	$arrbln['09'] = "September";
	$arrbln['10'] = "October";
	$arrbln['11'] = "November";
	$arrbln['12'] = "December";
	return $arrbln[substr($var,5,2)].' '.addOrdinalNumberSuffix(substr($var,8,2)).', '.substr($var,0,4).'; '.substr($var,11,5);
}


function umurdisp($tgldata){
	$biday = new DateTime($tgldata);
	$today = new DateTime();
	
	$diff = $today->diff($biday);

	$thn = $diff->y;
	$bln = $diff->m;
	$hari = $diff->d;
	echo $thn.' Tahun '.$bln.' Bulan '.$hari.' Hari';
}

function pensiuntmt($upen, $tgllahir){
	$ctgl = substr($tgllahir,8,2);
	$cbln = substr($tgllahir,5,2);
	$cthn = substr($tgllahir,0,4);
	
	if($cbln == 12){
		$pbln = 1;
		$pthn = $cthn + $upen + 1;
	}else{
		$pbln = $cbln + 1;
		$pthn = $cthn + $upen;
	}
	
	if($pbln < 10){
		$pbln = '0'.$pbln;
	}
	
	return '01'.'/'.$pbln.'/'.$pthn;
}

function pangyadtmt($purut, $pangtmt){
	$ptgl = substr($pangtmt,8,2);
	$pbln = substr($pangtmt,5,2);
	$pthn = substr($pangtmt,0,4);
	
	if($purut == 1){
		return "Maksimum";
	}else{
		$pthn = $pthn + 4;
		return $ptgl.'/'.$pbln.'/'.$pthn;
	}
	//return 'urut: '.$purut.'; pangtmt: '.$pangtmt;
}

function buatid(){
	return date("YmdHis").rand(100,999);
}

?>