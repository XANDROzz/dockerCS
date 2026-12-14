<?php
declare(strict_types=1);

namespace Com\Daw2\Controllers\practicarexamen3;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\practicarexamen3\AuxRolModel;
use Com\Daw2\Models\practicarexamen3\UsrModel;

class UsrController extends BaseController
{
    private const int ROL_ADMIN = 1;
    private const int ROL_ENCARGADO = 2;
    private const int ROL_STAFF = 3;
    public function getUsr():void
    {
        $data = array(
            'titulo'=>'Listado de usuarios',
            'breadcrumb'=>['Usuarios', 'Listado'],
        );
        $input = filter_var_array($_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $data['input'] = $input;
        $model = new UsrModel();
        $auxRolModel = new AuxRolModel();

        $data['roles'] = $auxRolModel->getRoles();
        $data['idiomas'] = $model->getIdioma();
        $data['usuarios'] = $model->getUsrByFilter($input);
        $data['baseURL'] = strtok($_SERVER["REQUEST_URI"] ?? '/', '?');

        $getOrder = $input;
        unset($getOrder['order']);
        $queryOrderParams = http_build_query($getOrder);
        $orderExtra = $queryOrderParams !== '' ? '&' . $queryOrderParams : '';
        $data['orderExtra'] = $orderExtra;
        $nextOrder = [
            'nombre'=>$model->nextOrderIndex(1, $input),
            'id_rol'=>$model->nextOrderIndex(2, $input),
            'email'=>$model->nextOrderIndex(3, $input),
            'idioma'=>$model->nextOrderIndex(4, $input),
            'last_date'=>$model->nextOrderIndex(5, $input),
        ];
        $data['nextOrder'] = $nextOrder;

        $getPage = $input;
        unset($getPage['page']);
        $queryPageParams = http_build_query($getPage);
        $pageExtra = $queryPageParams !== '' ? '&' . $queryPageParams : '';
        $data['pageExtra'] = $pageExtra;
        $data['currentPage'] = $model->getPage($input);
        $data['lastPage'] = $model->getLastPage($input);

        $this->view->showViews(array('templates/header.view.php', 'practicarexamen3/Usr.view.php', 'templates/footer.view.php'), $data);
    }

    public function new(): void
    {
        $data = array(
            'titulo'=>'Nuevo usuario',
            'breadcrumb'=>['Usuarios', 'Nuevo'],
        );
        $input = filter_var_array($_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $model = new UsrModel();
        $auxRolModel = new AuxRolModel();

        $data['roles'] = $auxRolModel->getRoles();
        $data['idiomas'] = $model->getIdioma();

        $this->view->showViews(array('templates/header.view.php', 'practicarexamen3/UsrCreate.view.php', 'templates/footer.view.php'), $data);
    }

    public function doNew(): void
    {
        $data = array(
            'titulo'=>'Nuevo usuario',
            'breadcrumb'=>['Usuarios', 'Nuevo'],
        );
        $input = filter_var_array($_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $errors = $this->checkDoNew($input);

        $model = new UsrModel();
        $auxRolModel = new AuxRolModel();

        $data['errors'] = $errors;
        $data['roles'] = $auxRolModel->getRoles();
        $data['idiomas'] = $model->getIdioma();

        if (empty($errors)){
            $model->createUsuario($input);
            header('location: http://localhost:8080/usr');
            exit;
        }

        $this->view->showViews(array('templates/header.view.php', 'practicarexamen3/UsrCreate.view.php', 'templates/footer.view.php'), $data);
    }

    public function checkDoNew(array $data): array
    {
        $errors = [];
        if(empty($data['nombre'])){
            $errors['nombre'] = 'Este campo es obligatorio';
        }
        if(empty($data['id_rol'])){
            $errors['id_rol'] = 'Este campo es obligatorio';
        }
        if(empty($data['email'])){
            $errors['email'] = 'Este campo es obligatorio';
        }elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)){
            $errors['email'] = 'Este campo no es valido';
        }
        if(empty($data['idioma'])){
            $errors['idioma'] = 'Este campo es obligatorio';
        }
        if(empty($data['pass'])){
            $errors['pass'] = 'Este campo es obligatorio';
        }elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}/', $data['pass'])){
            $errors['pass'] = 'Este campo no es valido';
        }

        return $errors;
    }

    public function edit($nombre): void
    {
        $data = array(
            'titulo'=>'Editar usuario',
            'breadcrumb'=>['Usuarios', 'Editar'],
        );
        $input = filter_var_array($_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $model = new UsrModel();
        $auxRolModel = new AuxRolModel();

        $data['roles'] = $auxRolModel->getRoles();
        $data['idiomas'] = $model->getIdioma();
        $data['usuario'] = $model->getEdit($nombre);

        $this->view->showViews(array('templates/header.view.php', 'practicarexamen3/UsrEdit.view.php', 'templates/footer.view.php'), $data);
    }

    public function doEdit($nombre): void
    {
        $data = array(
            'titulo'=>'Editar usuario',
            'breadcrumb'=>['Usuarios', 'Editar'],
        );
        $input = filter_var_array($_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $model = new UsrModel();
        $auxRolModel = new AuxRolModel();
        $usuario = $model->getEdit($nombre);

        $camposForm = ['nombre','id_rol','email', 'idioma', 'pass'];
        $cambios = [];
        foreach ($camposForm as $campo){
            if (!empty($input[$campo]) && (string)$input[$campo] !== (string)$usuario[$campo]){
                if($campo == 'pass'){
                    if(password_verify($input['pass'], $usuario['pass']) !== true) {
                        $cambios['pass'] = $input['pass'];
                    };
                }else {
                    $cambios[$campo] = $input[$campo];
                }
            }
        }
        if ($cambios !== []){
            $model->doEdit($nombre, $cambios);
        }
        header('location: http://localhost:8080/usr');
        exit;

        $this->view->showViews(array('templates/header.view.php', 'practicarexamen3/UsrEdit.view.php', 'templates/footer.view.php'), $data);
    }

    public function delete(string $username): void
    {
        $model = new UsrModel();
        $model->delete($username);
        header('location: http://localhost:8080/usr');
        exit;
    }

    public function login(bool $error = false): void
    {
        $this->view->show('login.view.php', ['error' => $error]);
    }

    public function doLogin(): void
    {
        $error = false;
        if(!empty($_POST['email']) && !empty($_POST['pass'])){
            $email = $_POST['email'];
            $password = $_POST['pass'];
            $model = new UsrModel();
            $usuario = $model->getByEmail($email);
            if($usuario !== false && password_verify($password, $usuario['pass'])) {
                session_regenerate_id(true);
                $_SESSION['usuario'] = null;
                $model->refreshLastDate((int)$usuario['id_usuario']);
                $_SESSION['permisos'] = $this->getPermisos((int)$usuario['id_rol']);
            } else {
                $error = true;
            }
        } else {
            $error = true;
        }
        if(!$error) {
            header('Location: /');
        } else {
            $this->login(true);
        }
    }

    private function getPermisos(int $idRol): array {
        $permisos = [
            'trabajadores' => '',
            'usuarios-sistema' => '',
            'operadores' => '',
            'iterativas' => ''
        ];
        return match ($idRol) {
            self::ROL_ADMIN => array_merge($permisos, [
                'trabajadores' => 'rwd',
                'usuarios-sistema' => 'rwd',
                'operadores' => 'r',
                'iterativas' => 'r'
            ]),
            self::ROL_ENCARGADO => array_merge($permisos, [
                'trabajadores' => 'r',
                'operadores' => 'r',
                'iterativas' => 'r'
            ]),
            self::ROL_STAFF => array_merge($permisos, [
                'operadores' => 'r',
                'iterativas' => 'r'
            ]),
            default => $permisos
        };
    }


}