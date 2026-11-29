<div class="row">
    <div class="col-12">
        <form method="get" action="">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="font-weight-bold text-primary">Filtros</h6>
            </div>
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="nombre">nombre:</label>
                                <input type="text" class="form-control" name="nombre" id="nombre" value="" placeholder="Juan">
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="rol">rol:</label>
                                <select class="form-control select2" name="id_rol" id="id_rol">
                                    <option value="" disabled selected>-</option>
                                    <?php foreach ($roles as $rol): ?>
                                        <option value="<?= $rol['id_rol'] ?>" <?= (isset($input['id_rol']) && $input['id_rol'] === $rol['id_rol']) ? 'selected' : '' ?>>
                                            <?= ucfirst($rol['rol']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="email">email:</label>
                                <input type="text" class="form-control" name="email" id="email" value="" placeholder="">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="idioma">idioma:</label>
                                <select class="form-control select2" name="idioma" id="idioma">
                                    <option value="" disabled selected>-</option>
                                    <?php foreach ($idiomas as $idioma): ?>
                                        <option value="<?= $idioma['idioma'] ?>" <?= (isset($input['idioma']) && $input['idioma'] === $idioma['idioma']) ? 'selected' : '' ?>>
                                            <?= ucfirst($idioma['idioma']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="ultima fecha">ultima fecha:</label>
                                <input type="text" class="form-control" name="last_date" id="last_date" value="" placeholder="yyyy-mm-dd hh:mm:ss">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="justify-content-end align-items-baseline mb-4 mr-4">
                            <div class="mb-3">
                                <a href="/usr" class="btn btn-danger">Reiniciar filtros</a>
                                <input type="submit" class="btn btn-primary" name="Aplicar filtros" value="Aplicar">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <div class="card shadow mb-4 col-12">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="font-weight-bold text-primary">Usuarios</h6>
                <a href="/usr/new/" class="btn btn-primary">Nuevo usuario</a>
            </div>
            <div class="card-body" id="card-table">
                <table class="table table-striped" id="tabla">
                    <tr>
                        <th><a href="<?= $baseURL ?>?order=<?= $nextOrder['nombre'] . $orderExtra?>">Nombre</a></th>
                        <th><a href="<?= $baseURL ?>?order=<?= $nextOrder['id_rol'] . $orderExtra?>">Rol</a></th>
                        <th><a href="<?= $baseURL ?>?order=<?= $nextOrder['email'] . $orderExtra?>">Email</a></th>
                        <th><a href="<?= $baseURL ?>?order=<?= $nextOrder['idioma'] . $orderExtra?>">Idioma</a></th>
                        <th><a href="<?= $baseURL ?>?order=<?= $nextOrder['last_date'] . $orderExtra?>">Ultima fecha</a></th>
                        <th><a href="">Acciones</a></th>
                    </tr>
                    <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr class=" <?= $usuario['baja'] ? 'table table-danger' : '' ?>">
                            <td class="px-4 py-2">
                                <?= $usuario['nombre'] ?>
                            </td>
                            <td class="px-4 py-2">
                                <?= $usuario['rol'] ?>
                            </td>
                            <td class="px-4 py-2">
                                <?= $usuario['email'] ?>
                            </td>
                            <td class="px-4 py-2">
                                <?= $usuario['idioma'] ?>
                            </td>
                            <td class="px-4 py-2">
                                <?= $usuario['last_date'] ?>
                            </td>
                            <td class="px-4 py-2">
                                <a href="/usr/edit/<?= urlencode($usuario['nombre']) ?>" class="btn btn-success">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="/usr/delete/<?= urlencode($usuario['nombre']) ?>" class="btn btn-danger">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer justify-content-center">
                <nav>
                    <ul class="pagination justify-content-center flex-row">
                        <?php if ($currentPage > 1): ?>
                        <li class="pagination-item">
                            <a href="<?= $baseURL ?>?page=1<?= $pageExtra ?>" class="btn btn-primary">
                                <<
                            </a>
                        </li>
                        <li class="pagination-item">
                            <a href="<?= $baseURL ?>?page=<?= ($currentPage - 1) . $pageExtra ?>" class="btn btn-primary">
                                <
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="pagination-item">
                            <a href="#" class="btn btn-primary">
                                <?= $currentPage ?>
                            </a>
                        </li>
                        <?php if ($lastPage > $currentPage): ?>
                        <li class="pagination-item">
                            <a href="<?= $baseURL ?>?page=<?= ($currentPage + 1) . $pageExtra ?>" class="btn btn-primary">
                                >
                            </a>
                        </li>
                        <li class="pagination-item">
                            <a href="<?= $baseURL ?>?page=<?= $lastPage . $pageExtra ?>" class="btn btn-primary">
                                >>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>