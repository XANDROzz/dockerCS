<div class="row">
    <div class="col-12">
        <form method="post" action="">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="font-weight-bold text-primary">Filtros</h6>
            </div>
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="nombre">nombre:</label>
                                <input type="text" class="form-control" name="nombre" id="nombre" value="<?= $usuario['nombre'] ?>" placeholder="Juan">
                                <p class="text-danger small"><?= $errors['nombre'] ?? '' ?></p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="rol">rol:</label>
                                <select class="form-control select2" name="id_rol" id="id_rol">
                                    <option value="<?= $usuario['id_rol'] ?>" selected><?= ucfirst($usuario['rol']) ?></option>
                                    <?php foreach ($roles as $rol): ?>
                                        <option value="<?= $rol['id_rol'] ?>" <?= (isset($input['id_rol']) && $input['id_rol'] === $rol['id_rol']) ? 'selected' : '' ?>>
                                            <?= ucfirst($rol['rol']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="text-danger small"><?= $errors['id_rol'] ?? '' ?></p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="email">email:</label>
                                <input type="text" class="form-control" name="email" id="email" value="<?= $usuario['email']?>" placeholder="ejemplo@gmail.com">
                                <p class="text-danger small"><?= $errors['email'] ?? '' ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="idioma">idioma:</label>
                                <select class="form-control select2" name="idioma" id="idioma">
                                    <option value="<?= $usuario['idioma'] ?>" selected><?= ucfirst($usuario['idioma']) ?></option>
                                    <?php foreach ($idiomas as $idioma): ?>
                                        <option value="<?= $idioma['idioma'] ?>" <?= (isset($input['idioma']) && $input['idioma'] === $idioma['idioma']) ? 'selected' : '' ?>>
                                            <?= ucfirst($idioma['idioma']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="text-danger small"><?= $errors['idioma'] ?? '' ?></p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="contraseña">contraseña:</label>
                                <input type="password" class="form-control" name="pass" id="pass" value="" placeholder="">
                                <p class="text-danger small"><?= $errors['pass'] ?? '' ?></p>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="justify-content-end align-items-baseline mb-4 mr-4">
                            <div class="mb-3">
                                <a href="/usr" class="btn btn-danger">Volver</a>
                                <input type="submit" class="btn btn-primary" name="Aplicar filtros" value="Aplicar">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>