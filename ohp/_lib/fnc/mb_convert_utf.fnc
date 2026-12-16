<?php

function CallBack_ConvertDecode( $value )
{	return mb_convert_encoding( $value , "UTF-8" , "SJIS" );
}
function CallBack_ConvertEncode( $value )
{	return mb_convert_encoding( $value , "SJIS" , "UTF-8" );
}


function TmpTextProcess( $value )
{		# 今面倒になったんでさくっと一時ファンクション
#	$value = StripSlashes( $value );
	$value = mysql_escape_string( $value );
	$value = "'".$value."'";
	if ( preg_match( "/\\\'$/" , $value ) )
	{	$value = SubStr( $value , 0 , -1 )." '";
		
	}
		return $value;
}

?>