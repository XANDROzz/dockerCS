<?php
declare(strict_types=1);

namespace Com\Daw2\Models\practicarexamen3;

use Com\Daw2\Core\BaseDbModel;
use PDO;
use PDOException;

class AuxRolModel extends BaseDbModel
{
    private const string GET_ROLES = " SELECT * FROM aux_rol auxr ORDER BY auxr.id_rol ASC";

    public function getRoles(): array
    {
        $sql = self::GET_ROLES;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}