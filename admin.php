<?php

/*
 * ╔══╗╔══╗╔╗──╔╗╔═══╗╔══╗╔╗─╔╗╔╗╔╗──╔╗╔══╗╔══╗╔══╗
 * ║╔═╝║╔╗║║║──║║║╔═╗║║╔╗║║╚═╝║║║║║─╔╝║╚═╗║║╔═╝╚═╗║
 * ║║──║║║║║╚╗╔╝║║╚═╝║║╚╝║║╔╗─║║╚╝║─╚╗║╔═╝║║╚═╗──║║
 * ║║──║║║║║╔╗╔╗║║╔══╝║╔╗║║║╚╗║╚═╗║──║║╚═╗║║╔╗║──║║
 * ║╚═╗║╚╝║║║╚╝║║║║───║║║║║║─║║─╔╝║──║║╔═╝║║╚╝║──║║
 * ╚══╝╚══╝╚╝──╚╝╚╝───╚╝╚╝╚╝─╚╝─╚═╝──╚╝╚══╝╚══╝──╚╝
 *
 * @author Tsvira Yaroslav <https://github.com/Yaro2709>
 * @info ***
 * @link https://github.com/Yaro2709/New-Star
 * @Basis 2Moons: XG-Project v2.8.0
 * @Basis New-Star: 2Moons v1.8.0
 */

define('MODE', 'ADMIN');
define('DATABASE_VERSION', 'OLD');

define('ROOT_PATH', str_replace('\\', '/',dirname(__FILE__)).'/');
set_include_path(ROOT_PATH);

require 'includes/pages/adm/AbstractAdminPage.class.php';
require 'includes/pages/adm/ShowErrorPage.class.php';
require 'includes/common.php';
require 'includes/classes/class.Log.php';
/** @var $LNG Language */
//Если не админ, то обратно в игру.
if ($USER['authlevel'] == AUTH_USR)
{
	HTTP::redirectTo('game.php');
}
//Cоздаем сессию админа
$session	= Session::create();
if($session->adminAccess != 1)
{
    include_once('includes/pages/adm/ShowLoginPage.php');
	ShowLoginPage();
	exit;
}
//Настройка страниц
$page 		= HTTP::_GP('page', 'overview');
$mode 		= HTTP::_GP('mode', 'show');
$page		= str_replace(array('_', '\\', '/', '.', "\0"), '', $page);
$pageClass	= 'Show'.ucwords($page).'Page';

$path		= 'includes/pages/adm/'.$pageClass.'.class.php';

// 页面文件名区分大小写（Linux 下 URL 中 page 参数大小写不一致会 404），精确匹配失败时按不区分大小写回退
if(!file_exists($path)) {
	$candidates	= glob('includes/pages/adm/Show*Page.class.php');
	if(is_array($candidates)) {
		foreach($candidates as $candidate) {
			$classFile	= basename($candidate);
			if(strcasecmp($classFile, $pageClass.'.class.php') === 0) {
				$pageClass	= substr($classFile, 0, -strlen('.class.php'));
				$path		= $candidate;
				break;
			}
		}
	}
}

if(!file_exists($path)) {
	ShowErrorPage::printError($LNG['page_doesnt_exist']);
}

// Added Autoload in feature Versions
require $path;

$pageObj	= new $pageClass;
// PHP 5.2 FIX
// can't use $pageObj::$requireModule
$pageProps	= get_class_vars(get_class($pageObj));

if(isset($pageProps['requireModule']) && $pageProps['requireModule'] !== 0 && !isModuleAvailable($pageProps['requireModule'])) {
	ShowErrorPage::printError($LNG['sys_module_inactive']);
}

$modeValid	= false;
if(is_callable(array($pageObj, $mode))) {
	$modeMethod	= new ReflectionMethod($pageObj, $mode);
	$modeValid	= $modeMethod->isPublic()
		&& !$modeMethod->isConstructor()
		&& strpos($mode, '__') !== 0
		&& $modeMethod->getNumberOfRequiredParameters() === 0;
}

if(!$modeValid) {
	if(!isset($pageProps['defaultController']) || !is_callable(array($pageObj, $pageProps['defaultController']))) {
		ShowErrorPage::printError($LNG['page_doesnt_exist']);
	}
	$mode	= $pageProps['defaultController'];
}

$pageObj->{$mode}();
