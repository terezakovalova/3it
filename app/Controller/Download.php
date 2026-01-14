<?php namespace app\Controller;

use app\Repository\ZaznamRepository;
use app\Service\DownloadService;
use app\App;
use DbConfig;

class Download
   implements App
{

   public function run(){

      $downloadService = new DownloadService();
      try {
         $data = $downloadService->download();
      } catch (\Throwable $e) {
         bdump($e->getMessage());
         return;
      }

      $zaznamRepo = new ZaznamRepository(DbConfig::getDbConnection());

      foreach($data as $item)
      {
         $zaznamRepo->insert($item);
      }

      $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
      header("Location: " . $protocol . $_SERVER['HTTP_HOST']);
      exit;
   }
}


