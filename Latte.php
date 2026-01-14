<?php

use Latte\Bridges\Tracy\TracyExtension;
use Latte\Engine;
use Latte\Loaders\FileLoader;

class Latte
{

   public static function getEngine() :Engine {
      if(!isset(self::$engine)){
         self::$engine ??= new Engine();
         self::$engine->setTempDirectory('./zeta/latte')
            ->addExtension(new TracyExtension());
         self::$engine->setLoader(
               new FileLoader(__DIR__ . '/app/Templates')
         );
      }

      return self::$engine;
   }

   private static Engine $engine;
}
