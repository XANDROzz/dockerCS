<?php
declare(strict_types=1);

namespace Com\Daw2\Models\practicarexamen3;

use Com\Daw2\Core\BaseDbModel;
use PDO;
use PDOException;

class UsrModel extends BaseDbModel
{
    private array $condiciones = [];
    private array $values = [];

    private const array ORDER_FIELDS = ['us.nombre', 'us.id_rol', 'us.email', 'us.idioma', 'us.last_date'];
    private const DEFAULT_ORDER_INDEX = 1;

    private const DEFAULT_PAGE_INDEX = 1;
    private const PAGE_SIZE = 20;

    private const string SELECT = " SELECT us.*, auxr.rol ";
    private const string FROM = " FROM usuario_sistema us LEFT JOIN aux_rol auxr ON us.id_rol = auxr.id_rol ";
    private const string SELECT_COUNT = " SELECT COUNT(*) ";
    private const string SELECT_FROM_PASS = "SELECT us.nombre, auxr.rol, us.email, us.idioma, us.last_date, us.baja, us.pass FROM usuario_sistema us LEFT JOIN aux_rol auxr ON us.id_rol = auxr.id_rol";
    private const string INSERT = " INSERT INTO usuario_sistema (nombre, id_rol, email, idioma, last_date, pass, baja) VALUES ";
    private const string UPDATE = " UPDATE usuario_sistema SET ";
    private const string DELETE = " DELETE FROM usuario_sistema ";
    public function getIdioma(): array
    {
        $sql = "SELECT DISTINCT us.idioma FROM usuario_sistema us ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getUsrByFilter(array $filter): array
    {
        $sql = self::SELECT . self::FROM;

        if (!empty($filter['nombre'])){
            $this->condiciones[] = "us.nombre LIKE :nombre";
            $this->values["nombre"] = "%" . $filter['nombre'] . "%";
        }
        if (!empty($filter['id_rol'])){
            $this->condiciones[] = "us.id_rol = :id_rol";
            $this->values["id_rol"] = $filter['id_rol'];
        }
        if (!empty($filter['email'])){
            $this->condiciones[] = "us.email LIKE :email";
            $this->values["email"] = $filter['email'];
        }
        if (!empty($filter['idioma'])){
            $this->condiciones[] = "us.idioma LIKE :idioma";
            $this->values["idioma"] = $filter['idioma'];
        }
        if (!empty($filter['last_date'])){
            $this->condiciones[] = "us.last_date LIKE :last_date";
            $this->values["last_date"] = $filter['last_date'];
        }

        if ($this->condiciones !== []){
            $sql.= " WHERE " . implode(" AND ", $this->condiciones);
        }

        $orderIndex = $this->getOrder($filter);
        if ($orderIndex > 0){
            $sql.= " ORDER BY " . self::ORDER_FIELDS[$orderIndex - 1] . " ASC ";
        }elseif ($orderIndex < 0){
            $sql.= " ORDER BY " . self::ORDER_FIELDS[abs($orderIndex) - 1] . " DESC ";
        }

        $page = $this->getPage($filter);
        $sql.= " LIMIT " . (self::PAGE_SIZE * ($page - 1)) . ", " . self::PAGE_SIZE;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->values);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrder(array $data): int
    {
        if(empty($data['order']) || $data['order'] === 0 || filter_var($data['order'], FILTER_VALIDATE_INT) === false){
            return self::DEFAULT_ORDER_INDEX;
        }elseif ($data['order'] < -count(self::ORDER_FIELDS) || $data['order'] > count(self::ORDER_FIELDS)){
            return self::DEFAULT_ORDER_INDEX;
        }else{
            return (int)$data['order'];
        }
    }

    public function nextOrderIndex(int $col, array $data): int
    {
        $currentOrder = $this->getOrder($data);
        return $currentOrder === $col ? -$col : $col;
    }

    public function getPage(array $data): int
    {
        return (!empty($data['page']) && filter_var($data['page'], FILTER_VALIDATE_INT)) ? (int)$data['page'] : self::DEFAULT_PAGE_INDEX;
    }

    public function getCountUsers(): int
    {
        $sql = self::SELECT_COUNT . self::FROM;
        if($this->condiciones !== []){
            $sql.= " WHERE " . implode(" AND ", $this->condiciones);
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->values);
        return $stmt->fetchColumn();
    }

    public function getLastPage(array $data): int
    {
        return max(1, (int)ceil($this->getCountUsers() / self::PAGE_SIZE));
    }

    public function createUsuario(array $data): bool
    {
        $passwordHash = password_hash($data['pass'], PASSWORD_DEFAULT);
        $sql = self::INSERT . " (:nombre, :id_rol, :email, :idioma, NOW(), :pass, 0) ";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            "nombre" => $data['nombre'],
            "id_rol" => $data['id_rol'],
            "email" => $data['email'],
            "idioma" => $data['idioma'],
            "pass" => $passwordHash,
        ]);
    }

    public function getEdit($nombre): array
    {
        $sql = self::SELECT . self::FROM . "WHERE nombre = :nombre ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["nombre" => $nombre]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function doEdit(string $nombre, array $cambios): bool
    {
        $sql = self::UPDATE;
        $condiciones = [];
        $values = ['nombreOG' => $nombre];
        foreach ($cambios as $cambio => $value) {
            if($cambio === 'pass'){
                $values['pass'] = password_hash($value, PASSWORD_DEFAULT);
                $condiciones[] = "pass = :pass";
            }else {
                $condiciones[] = "$cambio = :$cambio";
                $values[$cambio] = $value;
            }
        }
        $sql.= implode(", ", $condiciones) . " WHERE nombre = :nombreOG ";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }

    public function delete(string $nombre): bool
    {
        $sql = self::DELETE . " WHERE nombre = :nombre ";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(["nombre" => $nombre]);
    }

    public function getByEmail(string $email): false|array
    {
        $sql = self::SELECT_FROM_PASS . " WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function refreshLastDate(int $idUsuario):bool
    {
        $sql = self::UPDATE . "last_date=NOW() WHERE id_usuario = $idUsuario ";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute();
    }
}