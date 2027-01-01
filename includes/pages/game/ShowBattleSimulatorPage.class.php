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

class ShowBattleSimulatorPage extends AbstractGamePage
{
	public static $requireModule = MODULE_SIMULATOR;

	function __construct() 
	{
		parent::__construct();
	}

	private function sanitizeBattleUnits($units, $allowed)
	{
		$result = array();

		if(!is_array($units))
		{
			return $result;
		}

		foreach($units as $ID => $Count)
		{
			$ID = (int) $ID;
			if(!in_array($ID, $allowed, true) || !is_scalar($Count) || !is_numeric($Count))
			{
				continue;
			}

			$Count = (float) $Count;
			if($Count <= 0)
			{
				continue;
			}

			$result[$ID] = $Count;
		}

		return $result;
	}

	function send()
	{
		global $reslist, $pricelist, $LNG, $resource;
		
		$BattleArray	= HTTP::_GP('battleinput', array());
		if(empty($BattleArray) || !is_array($BattleArray)) {
			$this->sendJSON(0);
		}

		$attackers		= array();
		$defenders		= array();
		$elements	= array(0, 0);
		$slotCount		= 0;
		foreach($BattleArray as $BattleSlotID => $BattleSlot)
		{
			$BattleSlotID	= (int) $BattleSlotID;
			$slotCount++;
			if($slotCount > 20 || !is_array($BattleSlot))
			{
				break;
			}

			$attackerUnits	= isset($BattleSlot[0]) ? $this->sanitizeBattleUnits($BattleSlot[0], $reslist['fleet']) : array();
			if(!empty($attackerUnits) || ($BattleSlotID == 0 && isset($BattleSlot[0]) && is_array($BattleSlot[0])))
			{
				$attacker	= array();
				$attacker['fleetDetail'] 		= array(
					'fleet_start_galaxy' => 1,
					'fleet_start_system' => 33,
					'fleet_start_planet' => 7, 
					'fleet_start_type' => 1, 
					'fleet_end_galaxy' => 1, 
					'fleet_end_system' => 33, 
					'fleet_end_planet' => 7, 
					'fleet_end_type' => 1, 
					'fleet_resource_metal' => 0,
					'fleet_resource_crystal' => 0,
					'fleet_resource_deuterium' => 0
				);
				
				$attacker['player']				= array(
					'id' => (1000 + $BattleSlotID + 1),
					'username'	=> $LNG['bs_atter'].' Nr.'.($BattleSlotID + 1),
					'dm_defensive' => 0,
					'dm_attack' => 0
				); 
                
               foreach($reslist['battle_bonus'] as $bonus){
					$bonusValue	= isset($BattleSlot[0][$bonus]) && is_scalar($BattleSlot[0][$bonus]) && is_numeric($BattleSlot[0][$bonus]) ? (float) $BattleSlot[0][$bonus] : 0;
                    $attacker['player']				+= array(
                        ''.$resource[$bonus].'' => $bonusValue,
                    ); 
                }
				
				$attacker['player']['factor']	= getFactors($attacker['player'], 'attack');
				
				$attacker['unit'] 	= $attackerUnits;
				
				$attackers[]	= $attacker;
			}
				
			$defenderUnits	= isset($BattleSlot[1]) ? $this->sanitizeBattleUnits($BattleSlot[1], array_merge($reslist['fleet'], $reslist['defense'])) : array();
			if(!empty($defenderUnits) || ($BattleSlotID == 0 && isset($BattleSlot[1]) && is_array($BattleSlot[1])))
			{
				$defender	= array();
				$defender['fleetDetail'] 		= array(
					'fleet_start_galaxy' => 1,
					'fleet_start_system' => 33,
					'fleet_start_planet' => 7, 
					'fleet_start_type' => 1, 
					'fleet_end_galaxy' => 1, 
					'fleet_end_system' => 33, 
					'fleet_end_planet' => 7, 
					'fleet_end_type' => 1, 
					'fleet_resource_metal' => 0,
					'fleet_resource_crystal' => 0,
					'fleet_resource_deuterium' => 0
				);
				
				$defender['player']				= array(
					'id' => (2000 + $BattleSlotID + 1),
					'username'	=> $LNG['bs_deffer'].' Nr.'.($BattleSlotID + 1),
					'dm_attack' => 0,
					'dm_defensive' => 0,
				); 
                
               foreach($reslist['battle_bonus'] as $bonus){
					$bonusValue	= isset($BattleSlot[1][$bonus]) && is_scalar($BattleSlot[1][$bonus]) && is_numeric($BattleSlot[1][$bonus]) ? (float) $BattleSlot[1][$bonus] : 0;
                    $defender['player']				+= array(
                        ''.$resource[$bonus].'' => $bonusValue,
                    ); 
                }
				
				$defender['player']['factor']	= getFactors($defender['player'], 'attack');
				
				$defender['unit'] 	= $defenderUnits;
				$defenders[]	= $defender;
			}
		}

		if(empty($attackers) || empty($defenders)) {
			$this->sendJSON(0);
		}
		
		$LNG->includeData(array('FLEET'));
		
		require_once 'includes/classes/missions/functions/calculateAttack.php';
		require_once 'includes/classes/missions/functions/calculateSteal.php';
		require_once 'includes/classes/missions/functions/GenerateReport.php';
		
		$combatResult	= calculateAttack($attackers, $defenders, Config::get()->Fleet_Cdr, Config::get()->Defs_Cdr);
		
		if($combatResult['won'] == "a")
		{
			$stealMetal		= isset($BattleArray[0][1][901]) && is_scalar($BattleArray[0][1][901]) && is_numeric($BattleArray[0][1][901]) ? max(0, (float) $BattleArray[0][1][901]) : 0;
			$stealCrystal	= isset($BattleArray[0][1][902]) && is_scalar($BattleArray[0][1][902]) && is_numeric($BattleArray[0][1][902]) ? max(0, (float) $BattleArray[0][1][902]) : 0;
			$stealDeuterium	= isset($BattleArray[0][1][903]) && is_scalar($BattleArray[0][1][903]) && is_numeric($BattleArray[0][1][903]) ? max(0, (float) $BattleArray[0][1][903]) : 0;
			$stealResource = calculateSteal($attackers, array(
			'metal' => $stealMetal,
			'crystal' => $stealCrystal,
			'deuterium' => $stealDeuterium
			), true);
		}
		else
		{
			$stealResource = array(
				901 => 0,
				902 => 0,
				903 => 0
			);
		}
		
		$debris	= array();
		
		foreach(array(901, 902) as $elementID)
		{
			$debris[$elementID]			= $combatResult['debris']['attacker'][$elementID] + $combatResult['debris']['defender'][$elementID];
		}
		
		$debrisTotal		= array_sum($debris);
		
		$moonFactor			= Config::get()->moon_factor;
		$maxMoonChance		= Config::get()->moon_chance;
		
		$chanceCreateMoon	= round($debrisTotal / 100000 * $moonFactor);
		$chanceCreateMoon	= min($chanceCreateMoon, $maxMoonChance);
		
		$sumSteal	= array_sum($stealResource);
		
		$stealResourceInformation	= sprintf($LNG['bs_derbis_raport'], 
			pretty_number(ceil($debrisTotal / $pricelist[219]['capacity'])), $LNG['tech'][219],
			pretty_number(ceil($debrisTotal / $pricelist[209]['capacity'])), $LNG['tech'][209]
		);
		
		$stealResourceInformation	.= '<br>';
		
		$stealResourceInformation	.= sprintf($LNG['bs_steal_raport'], 
			pretty_number(ceil($sumSteal / $pricelist[202]['capacity'])), $LNG['tech'][202], 
			pretty_number(ceil($sumSteal / $pricelist[203]['capacity'])), $LNG['tech'][203], 
			pretty_number(ceil($sumSteal / $pricelist[217]['capacity'])), $LNG['tech'][217]
		);

		$reportInfo	= array(
			'thisFleet'				=> array(
				'fleet_start_galaxy'	=> 1,
				'fleet_start_system'	=> 33,
				'fleet_start_planet'	=> 7,
				'fleet_start_type'		=> 1,
				'fleet_end_galaxy'		=> 1,
				'fleet_end_system'		=> 33,
				'fleet_end_planet'		=> 7,
				'fleet_end_type'		=> 1,
				'fleet_start_time'		=> TIMESTAMP,
			),
			'debris'				=> $debris,
			'stealResource'			=> $stealResource,
			'moonChance'			=> $chanceCreateMoon,
			'moonDestroy'			=> false,
			'moonName'				=> NULL,
			'moonDestroyChance'		=> NULL,
			'moonDestroySuccess'	=> NULL,
			'fleetDestroyChance'	=> NULL,
			'fleetDestroySuccess'	=> NULL,
			'additionalInfo'		=> $stealResourceInformation,
		);
		
		$reportData	= GenerateReport($combatResult, $reportInfo);
		$reportID	= md5(uniqid('', true).TIMESTAMP);

        $db = Database::get();

        $sql = "INSERT INTO %%RW%% SET rid = :reportID, raport = :reportData, time = :time;";
        $db->insert($sql,array(
            ':reportID'     => $reportID,
            ':reportData'   => serialize($reportData),
            ':time'         => TIMESTAMP
        ));

        $this->sendJSON($reportID);
	}
	
	function show()
	{
		global $USER, $PLANET, $reslist, $resource;

		$BattleArray	= array();

		$Slots			= min(max((int) HTTP::_GP('slots', 1), 1), 20);

        foreach($reslist['battle_bonus'] as $bonus){
            $BattleArray[0][0][$bonus]	= $USER[$resource[$bonus]];
        }
		
		if(empty($_REQUEST['battleinput']))
		{
			foreach($reslist['fleet'] as $ID)
			{
				if(FleetFunctions::GetFleetMaxSpeed($ID, $USER) > 0)
				{
					// Add just flyable elements
					$BattleArray[0][0][$ID]	= $PLANET[$resource[$ID]];
				}
			}
		}
		else
		{
			$BattleArray	= HTTP::_GP('battleinput', array());
		}
		
		$Incoming	= HTTP::_GP('im', array());
		if(is_array($Incoming))
		{
			foreach($Incoming as $ID => $Count)
			{
				$ID		= (int) $ID;
				if(!is_scalar($Count) || !is_numeric($Count))
				{
					continue;
				}
				$BattleArray[0][1][$ID]	= floatToString(max(0, (float) $Count));
			}
		}
		
		$this->tplObj->loadscript('battlesim.js');
		
		$this->assign(array(
			'Slots'			=> $Slots,
			'battleinput'	=> $BattleArray,
		));
		
		$this->display('page.battleSimulator.default.tpl');   
	}
}
