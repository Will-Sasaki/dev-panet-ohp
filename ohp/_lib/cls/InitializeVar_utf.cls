<?php
/*
Notice対策。

面倒くさがり屋さんのﾔｰﾂ

*/


class InitializeVar
{

	function __construct()
	{
			### 何もしないょ
	}

		
	static function Req2Dim( $nameList )
	{	
		foreach ( $nameList as $dim1name => $dim2list )
		{	if ( !isset( $_REQUEST[ $dim1name ] ) )
			{	$_REQUEST[ $dim1name ] = Array();
			}
			foreach ( $dim2list as $dim2name )
			{	if ( !isset( $_REQUEST[ $dim1name ][ $dim2name ] ) )
				{	$_REQUEST[ $dim1name ][ $dim2name ] = "";
				}
			}
		}
		
	}


}

?>