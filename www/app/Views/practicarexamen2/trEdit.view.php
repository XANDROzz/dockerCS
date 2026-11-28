<div class="card shadow mb-4">
    <form method="post" action="">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="font-weight-bold text-primary">Campos</h6>
        </div>
        <div class="card-body ">
            <div class="row">
                <div class="col-12 col-lg-3">
                    <div class="mb-3">
                        <label for="username">username:</label>
                        <input type="text" class="form-control" name="username" id="username" value="<?= htmlspecialchars($trabajador['username']) ?>" placeholder="">
                        <p class="text-danger small"><?= $errors['username'] ?? '' ?></p>
                    </div>
                </div>
                <div class="col-12 col-lg-3">
                    <div class="mb-3">
                        <label for="Rol">Rol:</label>
                        <select class="form-control select2" name="id_rol" id="id_rol">
                            <option value="<?= $trabajador['id_rol'] ?>" selected><?= htmlspecialchars($trabajador['nombre_rol']) ?></option>
                            <?php foreach($roles as $rol): ?>
                                <option value="<?= $rol['id_rol'] ?>" <?= (isset($input['id_rol']) && (int)$input['id_rol'] == $rol['id_rol']) ? 'selected' : '' ?>>
                                    <?= ucfirst($rol['nombre_rol']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-danger small"><?= $errors['id_rol'] ?? '' ?></p>
                    </div>
                </div>
                <div class="col-12 col-lg-3">
                    <label for="salarioBruto">Salario:</label>
                    <div class="row">
                        <div class="col-6">
                            <input type="text" class="form-control" name="salarioBruto" id="salarioBruto" value="<?= htmlspecialchars($trabajador['salarioBruto']) ?>" placeholder="">
                            <p class="text-danger small"><?= $errors['salarioBruto'] ?? '' ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-lg-3">
                    <label for="retencionIRPF">Retención:</label>
                    <div class="row">
                        <div class="col-6">
                            <input type="text" class="form-control" name="retencionIRPF" id="retencionIRPF" value="<?= htmlspecialchars($trabajador['retencionIRPF']) ?>" placeholder="">
                            <p class="text-danger small"><?= $errors['retencionIRPF'] ?? '' ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-3">
                    <div class="mb-3">
                        <label for="pais">pais:</label>
                        <select class="form-control select2" name="id_country" id="id_country">
                            <option value="<?= $trabajador['id_country'] ?>" selected><?= htmlspecialchars($trabajador['country_name']) ?></option>
                            <?php foreach($countries as $country): ?>
                                <option value="<?= $country['id'] ?>" <?= (isset($input['id_country']) && in_array($country['id'], $input['id_country'])) ? 'selected' : '' ?>>
                                    <?= ucfirst($country['country_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-danger small"><?= $errors['id_country'] ?? '' ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <div class="col-12 text-right">
                <a href="/tr" class="btn btn-danger">Volver</a>
                <input type="submit" class="btn btn-primary" name="enviar">
            </div>
        </div>
    </form>