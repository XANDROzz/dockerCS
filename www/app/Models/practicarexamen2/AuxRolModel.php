<?php

namespace Com\Daw2\Models\practicarexamen2;

use Com\Daw2\Core\BaseDbModel;
use PDO;
use PDOException;
class AuxRolModel extends BaseDbModel
{
    private const string ROLES = ' SELECT * FROM aux_rol_trabajador auxr ORDER BY auxr.id_rol ASC ';

    public function getRoles(): array
    {
        $sql = self::ROLES;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}