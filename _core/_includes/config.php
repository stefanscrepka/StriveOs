<?php

set_time_limit(90);

ob_start();

// Debug

error_reporting(0);

// error_reporting(E_ALL);

// Time

date_default_timezone_set('America/Sao_Paulo');

// Url

$httprotocol = "https://";

if( !$_SERVER['HTTPS'] ) {
	$fixprotocol = 'https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
	header("Location: ".$fixprotocol);
}

$system_url = $httprotocol."striveos.shop/administracao";

$panel_url = $httprotocol."striveos.shop/painel";

$admin_url = $httprotocol."striveos.shop/administracao";

$afiliado_url = $httprotocol."striveos.shop/afiliado";

$just_url = $httprotocol."striveos.shop";

$app_url = $httprotocol."striveos.shop/app";

$simple_url = "striveos.shop";

// Title

$seo_title = "StriveOs";

// Db

$db_host = "localhost";
$db_user = "gfgbbfgbfgb";
$db_pass = "gbfbgfbfbg";
$db_name = "fgfbgfbfbgfgb";

// SMTP

$smtp_name = "LojasGo";
$smtp_user = "contato@striveos.shop";
$smtp_pass = "M@p203gfbbfgb040";

// Manunten

$manutencao = false;

if( $manutencao ) {

	include("manutencao.php");
	die;

}

// Includes

include("functions.php");

// Tokens


// Recaptcha
// Gerar em: https://www.google.com/recaptcha/admin/
$recaptcha_sitekey = "6LdY57ggAAAAAF2Xy_0ZnYSLTgmjMTJ4PMUfEjnq";
$recaptcha_secretkey = "6LdY57ggAAAAAI4Ek1-5-TA996AgFycX5zOy45OT";

//External token Utilizado para receber os callbacks do mercado pago pro sistema, pode manter padrão
$external_token = "RTyuhcUA4BR3A1FKLYLxKYfylrPMhMMg35IskTG4R7jYw457855";

// Mercado pago
// Gerar em: https://www.mercadopago.com.br/developers/panel/credentials
$mp_sandbox = false;

if( $mp_sandbox == true ) {
	$mp_public_key = "APP_USR-60f7478e-a09b-4074-a439-3a6be05ad13e";
	$mp_acess_token = "APP_USR-4391616515753569-091414-fb8fc6f0ac81cfe1d6b3a039ae3f1365-2692576362";
} else {
	$mp_public_key = "APP_USR-60f7478e-a09b-4074-a439-3a6be05ad13e";
	$mp_acess_token = "APP_USR-4391616515753569-091414-fb8fc6f0ac81cfe1d6b3a039ae3f1365-2692576362";
	$mp_client_id = "2979437687022548";
	$mp_client_secret = "ffhhu2TLKeJ9fb5GOq7I943EfSyviOBB";
}

// Plano padr (id)

$plano_default = "5";

// Root path

$rootpath = $_SERVER["DOCUMENT_ROOT"];

// Images

$image_max_width = 1000;
$image_max_height = 1000;
$gallery_max_files  = 10;

// Global header and footer

$system_header = "";
$system_footer = "";

// Keep Alive

if( $_SESSION['user']['logged'] == "1" && strlen( $_SESSION['user']['keepalive'] ) >= 10 && $_SESSION['user']['keepalive'] != $_COOKIE['keepalive'] ) {
	setcookie( 'keepalive', "kill", time() - 3600 );
	if( strlen( $_SESSION['user']['keepalive'] ) >= 10 ) {
		setcookie( 'keepalive', $_SESSION['user']['keepalive'], (time() + (120 * 24 * 3600)) );
	}
}

$keepalive = $_COOKIE['keepalive'];

if( $_SESSION['user']['logged'] != "1" && strlen( $keepalive ) >= 10 ) {

	make_login($keepalive,"","keepalive","2");

}

?>