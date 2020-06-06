<?php

#██╗░░██╗██╗██████╗░░█████╗░████████╗███████╗░█████╗░███╗░░░███╗
#██║░░██║██║██╔══██╗██╔══██╗╚══██╔══╝██╔════╝██╔══██╗████╗░████║
#███████║██║██████╔╝██║░░██║░░░██║░░░█████╗░░███████║██╔████╔██║
#██╔══██║██║██╔══██╗██║░░██║░░░██║░░░██╔══╝░░██╔══██║██║╚██╔╝██║
#██║░░██║██║██║░░██║╚█████╔╝░░░██║░░░███████╗██║░░██║██║░╚═╝░██║
#╚═╝░░╚═╝╚═╝╚═╝░░╚═╝░╚════╝░░░░╚═╝░░░╚══════╝╚═╝░░╚═╝╚═╝░░░░░╚═╝

namespace HiroTeam\randomore;

use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\Listener;
use pocketmine\item\Item;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;

class RandomOre extends PluginBase implements Listener
{

    private $config;

    public function onEnable(){
        $this -> getServer() -> getPluginManager() -> registerEvents($this, $this);

        @mkdir($this->getDataFolder());
        if(!file_exists($this->getDataFolder()."config.yml")){
            $this->saveResource('config.yml');
        }
        $this->config = new Config($this->getDataFolder().'config.yml', Config::YAML);
    }

    public function getAll() : array{
        $all = $this->config->getAll()["add"];
        return $all;
    }
    public function TotalChance(): int{
        $LuckTotal = 0;
        foreach($this->getAll() as $item => $luck){
            $LuckTotal = $LuckTotal + $luck["chance"];
        }
        return $LuckTotal;
    }
    public function getItem(array $drop): Item{
        $result = Item::get($drop[0], $drop[1], $drop[2]);
        return $result;
    }
    public function ChanceResultat(): Item {
        $random = mt_rand(1, $this->TotalChance());
        $Depart = 0;
        $resteavant = $this->TotalChance();
        foreach($this->getAll() as $item => $drop){

            $Depart = $Depart + $drop["chance"];
            $resteapres = $Depart - $random;

            if(abs($resteapres) < $resteavant ){
                $resteavant = abs($resteapres);
                $drops = $this->getItem($drop["item"]);
            }
        }
        return $drops;
    }
    public function onBreak(BlockBreakEvent $event): void{
        $block = $event->getBlock();

        $RandomOre = $this->config->get("randomore");
        if($RandomOre === $block->getId() . ":". $block->getDamage()) {
            $event->setDrops([$this->ChanceResultat()]);
        }
    }
}