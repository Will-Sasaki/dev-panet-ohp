<?php

function CallBack_ConvertDecode( $value )
{	return mb_convert_encoding( $value , "SJIS" , "UTF-8" );
}
function CallBack_ConvertEncode( $value )
{	return mb_convert_encoding( $value , "UTF-8" , "SJIS" );
}


function TmpTextProcess( $value )
{		# 今面倒になったんでさくっと一時ファンクション
		global $mysql;
#	$value = StripSlashes( $value );
	$value = mysqli_escape_string( $mysql->connection , $value );
	$value = "'".$value."'";
	if ( preg_match( "/\\\'$/" , $value ) )
	{	$value = SubStr( $value , 0 , -1 )." '";
		
	}
		return $value;
}

?>