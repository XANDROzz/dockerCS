<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <form method="get" action="">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="font-weight-bold text-primary">Filtros</h6>
                </div>
                <div class="card-body ">
                    <div class="row">
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="username">username:</label>
                                <input type="text" class="form-control" name="username" id="username" value="" placeholder="Luis">
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="Rol">Rol:</label>
                                <select class="form-control select2" name="id_rol" id="id_rol">
                                    <option value="" disabled selected>-</option>
                                    <?php foreach($roles as $rol): ?>
                                        <option value="<?= $rol['id_rol'] ?>" <?= (isset($input['id_rol']) && (int)$input['id_rol'] == $rol['id_rol']) ? 'selected' : '' ?>>
                                            <?= ucfirst($rol['nombre_rol']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <label for="salarioBruto">Salario:</label>
                            <div class="row">
                                <div class="col-6">
                                    <input type="text" class="form-control" name="salarioBrutoMin" id="salarioBrutoMin" value="" placeholder="Mínimo">
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control" name="salarioBrutoMax" id="salarioBrutoMax" value="" placeholder="Máximo">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-lg-3">
                            <label for="retencionIRPF">Retención:</label>
                            <div class="row">
                                <div class="col-6">
                                    <input type="text" class="form-control" name="retencionIRPFMin" id="retencionIRPFMin" value="" placeholder="Mínimo">
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control" name="retencionIRPFMax" id="retencionIRPFMax" value="" placeholder="Máximo">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="pais">pais:</label>
                                <select class="form-control select2" multiple name="id_country[]" id="id_country">
                                    <option value="" disabled>-</option>
                                    <?php foreach($countries as $country): ?>
                                        <option value="<?= $country['id'] ?>" <?= (isset($input['id_country']) && in_array($country['id'], $input['id_country'])) ? 'selected' : '' ?>>
                                            <?= ucfirst($country['country_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="col-12 text-right">
                        <a href="/tr" class="btn btn-danger">Reiniciar filtros</a>
                        <input type="submit" class="btn btn-primary" name="enviar">
                    </div>
                </div>
            </form>
        </div>
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between col-12">
            <div class="col-6">
                <h6 class="font-weight-bold text-primary">Trabajadores</h6>
            </div>

            <div class="col-6 text-right">
                <a href="/tr/new/" class="btn btn-primary">
                    <i class="">Nuevo Trabajador</i>
                </a>
            </div>
        </div>

        <div class="card-body" id="card-table">
            <table class="table table-striped" id="tabla">
                <tr>
<!--                    <th><a href="--><?php //= $baseURL ?><!--?order=--><?php //= $nextOrder['username'] . $orderExtra?><!--">Username</a></th>-->
                    <th><a href="<?= $baseURL ?>?order=<?= $nextOrder['id_rol'] . $orderExtra?>">Rol</a></th>
                    <th><a href="<?= $baseURL ?>?order=<?= $nextOrder['salarioBruto'] . $orderExtra?>">Salario</a></th>
                    <th><a href="<?= $baseURL ?>?order=<?= $nextOrder['retencionIRPF'] . $orderExtra?>">Retencion</a></th>
                    <th><a href="<?= $baseURL ?>?order=<?= $nextOrder['id_country'] . $orderExtra?>">Pais</a></th>
                    <th class="text-primary font-weight-bold"><a href=""></a>Acciones</th>
                </tr>
                <tbody>
                    <?php foreach($trabajador as $trabajador): ?>
                        <tr class="<?= $trabajador['activo'] ? '' : 'table table-danger' ?>">
                            <td class="px-4 py-2">
                                <?= $trabajador['username'] ?>
                            </td>
                            <td class="px-4 py-2">
                                <?= $trabajador['nombre_rol'] ?>
                            </td>
                            <td class="px-4 py-2">
                                <?= $trabajador['salarioBruto'] ?>
                            </td>
                            <td class="px-4 py-2">
                                <?= $trabajador['retencionIRPF'] ?>
                            </td>
                            <td class="px-4 py-2">
                                <?= $trabajador['country_name'] ?>
                            </td>
                            <td class="px-4 py-2">
                                <a href="/tr/edit/<?= urlencode($trabajador['username']) ?>" class="btn btn-success">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="/tr/delete/<?= urlencode($trabajador['username']) ?>" class="btn btn-danger">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <nav aria-label="Navegación por paginas">
                <ul class="pagination justify-content-center">
                    <?php if($currentPage !== 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo $baseURL ?>?page=1<?= $pageExtra ?>" aria-label="First">
                                <span aria-hidden="true">&laquo;</span>
                                <span class="sr-only">First</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo $baseURL ?>?page=<?= ($currentPage - 1) . $pageExtra?>" aria-label="Previous">
                                <span aria-hidden="true">&lt;</span>
                                <span class="sr-only">Previous</span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="page-item active"><a class="page-link" href="#"><?= $currentPage ?></a></li>
                    <?php if ($lastPage > $currentPage):
                        ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= $baseURL ?>?page=<?= ($currentPage + 1) . $pageExtra?>" aria-label="Next">
                                <span aria-hidden="true">&gt;</span>
                                <span class="sr-only">Next</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="<?= $baseURL ?>?page=<?= $lastPage . $pageExtra?>" aria-label="Last">
                                <span aria-hidden="true">&raquo;</span>
                                <span class="sr-only">Last</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </div>
</div>
