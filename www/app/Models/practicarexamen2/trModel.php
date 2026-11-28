<?php
declare(strict_types=1);

namespace Com\Daw2\Models\practicarexamen2;
use Com\Daw2\Core\BaseDbModel;
use PDO;
use PDOException;

class trModel extends BaseDbModel
{
    private const string SELECT = " SELECT t.*, auxr.nombre_rol, auxc.country_name ";
    private const string FROM = " FROM trabajadores t LEFT JOIN aux_countries auxc ON t.id_country = auxc.id LEFT JOIN aux_rol_trabajador auxr ON t.id_rol = auxr.id_rol ";
    private const string SELECT_COUNT = " SELECT COUNT(*) ";
    private const array ORDER_FIELDS = ['t.username','auxr.nombre_rol', 't.salarioBruto', 't.retencionIRPF', 'auxc.country_name'];
    private const DEFAULT_ORDER_INDEX = 1;
    private const DEFAULT_PAGE_INDEX = 1;
    private const PAGE_SIZE = 20;
    private const  string INSERT = " INSERT INTO trabajadores (username, id_rol, salarioBruto, retencionIRPF, id_country, activo) VALUES ";
    private const string UPDATE = " UPDATE trabajadores SET  ";
    private const string DELETE = " DELETE FROM trabajadores ";
    private array $condiciones = [];
    private array $values = [];


    public function getTrabajadores(array $filtros): array
    {
        $sql= self::SELECT . self::FROM;

        if(!empty($filtros['username'])){
            $this->condiciones[]= 't.username LIKE :username';
            $this->values['username'] = '%' . $filtros['username'] . '%';
        }
        if(!empty($filtros['id_rol'])){
            $this->condiciones[]= 't.id_rol = :id_rol';
            $this->values['id_rol'] = $filtros['id_rol'];
        }
        if (!empty($filtros['salarioBrutoMin'])){
            $this->condiciones[]= 't.salarioBruto >= :salarioBrutoMin';
            $this->values['salarioBrutoMin'] = $filtros['salarioBrutoMin'];
        }
        if (!empty($filtros['salarioBrutoMax'])){
            $this->condiciones[]= 't.salarioBruto <= :salarioBrutoMax';
            $this->values['salarioBrutoMax'] = $filtros['salarioBrutoMax'];
        }
        if (!empty($filtros['retencionIRPFMin'])){
            $this->condiciones[]= 't.retencionIRPF >= :retencionIRPFMin';
            $this->values['retencionIRPFMin'] = $filtros['retencionIRPFMin'];
        }
        if (!empty($filtros['retencionIRPFMax'])){
            $this->condiciones[]= 't.retencionIRPF <= :retencionIRPFMax';
            $this->values['retencionIRPFMax'] = $filtros['retencionIRPFMax'];
        }
        if (!empty($filtros['id_country']) && is_array($filtros['id_country'])){
            $countries = [];
            $i = 1;
            foreach($filtros['id_country'] as $countryId) {
                $countries[":id_country{$i}"]= $countryId;
                $i++;
            }
            $claves= array_keys($countries);
            $this->values = array_merge($this->values, $countries);
            $this->condiciones[]= 't.id_country IN (' . implode(',', $claves) . ')';
        }
        if($this->condiciones !== []){
            $sql.= ' WHERE ' . implode(' AND ', $this->condiciones);
        }
        $orderIndex = $this->getOrderIndex($filtros);
        if ($orderIndex > 0){
            $sql.= ' ORDER BY ' . self::ORDER_FIELDS[$orderIndex - 1] . ' ASC ';
        }else{
            $sql.= ' ORDER BY ' . self::ORDER_FIELDS[abs($orderIndex) - 1] . ' DESC ';
        }

        $page = $this->getPageIndex($filtros);
        $sql.= ' LIMIT ' . (($page - 1)*self::PAGE_SIZE) . ', ' . self::PAGE_SIZE;

        $stmnt = $this->pdo->prepare($sql);
        $stmnt->execute($this->values);
        return $stmnt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrderIndex(array $data): int
    {
        if(empty($data['order']) || $data['order'] == 0){
            return self::DEFAULT_ORDER_INDEX;
        }elseif($data['order'] < -count(self::ORDER_FIELDS) || $data['order'] > count(self::ORDER_FIELDS) || filter_var($data['order'], FILTER_VALIDATE_INT) === false) {
            return self::DEFAULT_ORDER_INDEX;
        }else{
            return (int)$data['order'];
        }
    }

    public function getNextOrderIndex(int $col, array $data): int
    {
        $currentOrder = $this->getOrderIndex($data);
        return $currentOrder === $col ? -$col : $col;
    }

    public function getCountTrabajador(): int
    {
        $sql= self::SELECT_COUNT . self::FROM;
        if($this->condiciones !== []){
            $sql.= ' WHERE ' . implode(' AND ', $this->condiciones);
        }
        $stmnt = $this->pdo->prepare($sql);
        $stmnt->execute($this->values);
        return $stmnt->fetchColumn();
    }

    public function getLastPage(): int
    {
        return max(1, (int)ceil($this->getCountTrabajador() / self::PAGE_SIZE));
    }

    public function getPageIndex(array $data): int
    {
        return (!empty($data['page']) && filter_var($data['page'], FILTER_VALIDATE_INT) !== false) ? (int)$data['page'] : self::DEFAULT_PAGE_INDEX;
    }

    public function createTrabajador(array $data): bool
    {
        $idCountry = is_array($data['id_country']) ? $data['id_country'][0] : $data['id_country'];

        $sql=self::INSERT . "(:username, :id_rol, :salarioBruto, :retencionIRPF, :id_country, 1)";

        $stmnt = $this->pdo->prepare($sql);
        return $stmnt->execute([
            'username' => $data['username'],
            'id_rol' => $data['id_rol'],
            'salarioBruto' => $data['salarioBruto'],
            'retencionIRPF' => $data['retencionIRPF'],
            'id_country' => $idCountry,
        ]);
    }

    public function getEdit(string $username): array|false
    {
        $sql= self::SELECT . self::FROM . " Where username = :username ";
        $stmnt = $this->pdo->prepare($sql);
        $stmnt->execute(['username' => $username]);
        return $stmnt->fetch(PDO::FETCH_ASSOC);
    }

    public function doEdit(string $username, array $cambios): bool
    {
        if(!empty($cambios)){
            $sql= self::UPDATE;
            $condiciones = [];
            $values = ['usernameOG' => $username];
            foreach ($cambios as $cambio => $value) {
                $condiciones[] = "$cambio = :$cambio";
                $values[$cambio] = $value;
            }
            $sql.= implode(', ', $condiciones) . " WHERE username = :usernameOG ";
            $stmnt = $this->pdo->prepare($sql);
            return $stmnt->execute($values);
        }
        return false;
    }

    public function delete(string $username): bool
    {
        $sql = self::DELETE . " WHERE username = :username ";
        $stmnt = $this->pdo->prepare($sql);
        return $stmnt->execute(['username' => $username]);
    }
}