<?php

namespace Com\Daw2\Models\practicarexamen2;

use Com\Daw2\Core\BaseDbModel;
use PDO;
use PDOException;

class AuxCountryModel extends BaseDbModel
{
    private const string COUNTRIES = ' SELECT * FROM aux_countries auxc ORDER BY auxc.id ASC ';

    public function getCountries(): array
    {
        $sql = self::COUNTRIES;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}