<?php
declare(strict_types=1);

namespace Com\Daw2\Controllers\practicarexamen2;
use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\practicarexamen2\AuxCountryModel;
use Com\Daw2\Models\practicarexamen2\AuxRolModel;
use Com\Daw2\Models\practicarexamen2\trModel;

class trController extends BaseController
{
    public function getFilteredTrabajadores(): void
    {
        $data = array(
            'titulo' => 'Listado trabajadores',
            'breadcrumb' => ['trabajadores', 'Listado'],
        );

        $input = filter_var_array($_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $model = new trModel();
        $auxRolModel = new AuxRolModel();
        $auxCountryModel = new AuxCountryModel();
        $data['input'] = $input;
        $data['trabajador'] =$model->getTrabajadores($input);
        $data['roles'] = $auxRolModel->getRoles();
        $data['countries'] = $auxCountryModel->getCountries();

        $data['baseURL'] = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');

        $getOrder = $input;
        unset($getOrder['order']);
        $queryOrderParams = http_build_query($getOrder);
        $orderExtra = $queryOrderParams !== '' ? '&' . $queryOrderParams : '';
        $data['orderExtra'] = $orderExtra;
        $nextOrder = [
            'username'=> $model->getNextOrderIndex(1,$input),
            'id_rol'=> $model->getNextOrderIndex(2,$input),
            'salarioBruto'=> $model->getNextOrderIndex(3,$input),
            'retencionIRPF'=> $model->getNextOrderIndex(4,$input),
            'id_country'=> $model->getNextOrderIndex(5,$input),
        ];
        $data['nextOrder'] = $nextOrder;

        $data['lastPage'] = $model->getLastPage();
        $data['currentPage'] = $model->getPageIndex($input);
        $getPage = $input;
        unset($getPage['page']);
        $queryPageParams = http_build_query($getPage);
        $pageExtra = $queryPageParams !== '' ? '&' . $queryPageParams : '';
        $data['pageExtra'] = $pageExtra;

        $this->view->showViews(array('templates/header.view.php', 'practicarexamen2/tr.view.php', 'templates/footer.view.php'), $data);
    }

    public function new(): void
    {
        $data = array(
            'titulo' => 'Crear trabajador',
            'breadcrumb' => ['trabajadores', 'Crear'],
        );
        $input = filter_var_array($_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $model = new trModel();
        $auxRolModel = new AuxRolModel();
        $auxCountryModel = new AuxCountryModel();
        $data['input'] = $input;
        $data['roles'] = $auxRolModel->getRoles();
        $data['countries'] = $auxCountryModel->getCountries();

        $this->view->showViews(array('templates/header.view.php', 'practicarexamen2/trCreate.view.php', 'templates/footer.view.php'), $data);
    }

    public function doNew(array $errors = []): void
    {
        $data = array(
            'titulo' => 'Crear trabajador',
            'breadcrumb' => ['trabajadores', 'Crear'],
        );
        $input = filter_var_array($_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $errors = $this->checkdoNew($input);


        $model = new trModel();
        $auxRolModel = new AuxRolModel();
        $auxCountryModel = new AuxCountryModel();
        $data['input'] = $input;
        $data['errors'] = $errors;
        $data['roles'] = $auxRolModel->getRoles();
        $data['countries'] = $auxCountryModel->getCountries();

        if (empty($errors)) {
            $model->createTrabajador($input);
            header('Location: http://localhost:8080/tr');
            exit();
        }

        $this->view->showViews(array('templates/header.view.php', 'practicarexamen2/trCreate.view.php', 'templates/footer.view.php'), $data);
    }

    public function edit(string $username): void
    {
        $data = array(
            'titulo' => 'Editar trabajador',
            'breadcrumb' => ['trabajadores', 'editar'],
        );
        $input = filter_var_array($_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $model = new trModel();
        $auxRolModel = new AuxRolModel();
        $auxCountryModel = new AuxCountryModel();
        $data['input'] = $input;
        $data['roles'] = $auxRolModel->getRoles();
        $data['countries'] = $auxCountryModel->getCountries();
        $data['trabajador'] = $model->getEdit($username);

        $this->view->showViews(array('templates/header.view.php', 'practicarexamen2/trEdit.view.php', 'templates/footer.view.php'), $data);
    }

    public function doEdit(string $username): void
    {
        $data = array(
            'titulo' => 'Editar trabajador',
            'breadcrumb' => ['trabajadores', 'editar'],
        );
        $input = filter_var_array($_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $model = new trModel();

        $trabajador = $model->getEdit($username);
        $camposForm = ['username', 'id_rol', 'salarioBruto', 'retencionIRPF', 'id_country'];
        $cambios = [];
        foreach ($camposForm as $campo) {
            if(isset($input[$campo]) && $input[$campo] !== $trabajador[$campo]) {
                $cambios[$campo] = $input[$campo];
            }
        }
        if (!empty($cambios)) {
            $data['trabajador'] = $model->doEdit($username, $cambios);
        }
        header('Location: http://localhost:8080/tr');
        exit;

        $this->view->showViews(array('templates/header.view.php', 'practicarexamen2/trEdit.view.php', 'templates/footer.view.php'), $data);
    }

    public function delete(string $username): void
    {
        $model = new trModel();
        $trabajador = $model->delete($username);
        header('Location: http://localhost:8080/tr');
    }

    public function checkdoNew(array $data): array
    {
        $errors = [];
        if(empty($data['username'])){
            $errors['username'] = 'Este campo es obligatorio';
        }
        if(empty($data['id_rol'])){
            $errors['id_rol'] = 'Este campo es obligatorio';
        }
        if(empty($data['salarioBruto'])){
            $errors['salarioBruto'] = 'Este campo es obligatorio';
        }elseif (!is_numeric($data['salarioBruto'])){
            $errors['salarioBruto'] = 'Debe contener un numero';
        }
        if(empty($data['retencionIRPF'])){
            $errors['retencionIRPF'] = 'Este campo es obligatorio';
        }elseif (!is_numeric($data['retencionIRPF'])){
            $errors['retencionIRPF'] = 'Debe contener un numero';
        }
        if(empty($data['id_country'])){
            $errors['id_country'] = 'Este campo es obligatorio';
        }

        return $errors;
    }
}