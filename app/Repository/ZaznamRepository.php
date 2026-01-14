<?php namespace app\Repository;

use DbConfig;
use dibi;
use dibi\Connection;

class ZaznamRepository
{
    public function __construct(private Connection $db)
    {

    }

    public function insert(array $zaznam) :void
    {
        dibi::query("INSERT IGNORE INTO `zaznamy`",
        [
            'jmeno' => $zaznam['jmeno'],
            'prijmeni' => $zaznam['prijmeni'],
            'datum' => $zaznam['date']
        ]);
    }

    public function getAll(string $orderBy = 'datum') :array
    {
        $allowed = ['datum', 'jmeno', 'prijmeni'];

        if(!in_array($orderBy, $allowed, true))
            $orderBy = 'datum';

        $zaznamy = dibi::query('SELECT * FROM `zaznamy` ORDER BY %n', $orderBy)->fetchAll();

        return $zaznamy;
    }
}