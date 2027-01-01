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

// 锁令牌包含加锁时间，便于自动回收因进程异常中断而残留的锁
$token		= sprintf('%010d:%s', TIMESTAMP, substr(getRandomString(), 0, 20));
$lockTimeout	= 300;
$staleBefore	= sprintf('%010d:', TIMESTAMP - $lockTimeout);
$db		= Database::get();

$fleetResult	= $db->update("UPDATE %%FLEETS_EVENT%% SET `lock` = :token
	WHERE `time` <= :time
	AND (
		`lock` IS NULL
		OR (
			`lock` <> 'ADM_LOCK'
			AND (
				`lock` NOT REGEXP '^[0-9]{10}:'
				OR `lock` < :staleBefore
			)
		)
	);", array(
	':time'		=> TIMESTAMP,
	':token'	=> $token,
	':staleBefore'	=> $staleBefore
));

if($db->rowCount() !== 0) {
	require 'includes/classes/class.FlyingFleetHandler.php';
	
	try {
		$fleetObj	= new FlyingFleetHandler();
		$fleetObj->setToken($token);
		$fleetObj->run();
	} finally {
		// 即使事件处理中途异常退出，也要释放本批次锁，避免舰队事件永久卡住
		try {
			$db->update("UPDATE %%FLEETS_EVENT%% SET `lock` = NULL WHERE `lock` = :token;", array(
				':token' => $token
			));
		} catch (Exception $e) {
			// 数据库暂时不可用时释放可能失败，残留锁会在超时后由后续请求回收
		}
	}
}
