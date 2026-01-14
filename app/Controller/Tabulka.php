<?php namespace app\Controller;

use DbConfig;
use Latte;
use app\Repository\ZaznamRepository;
use app\App;


class Tabulka
   implements App
{

   public function run() :void {

      $orderBy = $_GET['order'] ?? 'datum';

      $zaznamRepo = new ZaznamRepository(DbConfig::getDbConnection());
      $res = $zaznamRepo->getAll($orderBy);

      $engine = Latte::getEngine();
      $engine->render('tabulka.latte', ['res' => $res]);
   }
}
