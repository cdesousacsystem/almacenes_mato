<div class="row mb-3">
    <div class="col-md-6 mb-3">
        <label for="caducidad" class="form-label">Caducidad de descuentos:</label>
        <input type="date" class="form-control" name="caducidad" id="caducidad"
               VALUE="<?php echo $row['caducidad']; ?>">
    </div>
    <div class="col-md-12 mb-3">
        <h5>DESCUENTO EN FAMILIAS:</h5>
    </div>
    <div class="col-md-12 mb-4">
        <div class="container_contactos p-3">
            <div class="row mb-3">
                <div class="col-md-10 mb-3">
                    <label for="cliente_copiar1" class="form-label">Copiar descuentos de:</label>
                    <select class="form-select" id="cliente_copiar1" name="cliente_copiar1"
                            data-placeholder="Elija un cliente">
                    </select>
                </div>
                <div class="col-md-2 mb-3" style="align-self: end;">
                    <button class="btn btn-primary w-100" onclick="copiarDtoFamilias(event)"><i class="fa-solid fa-copy"></i>&nbsp;Copiar</button>
                </div>
            </div>
            <hr>
            <div class="row mb-3">
                <div class="col-md-8 mb-3">
                    <label for="select-familia" class="form-label">Familia:</label>
                    <select class="form-select" id="select-familia" data-placeholder="Elija una familia">
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="dto_familia" class="form-label">Descuento:</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="dto_familia" aria-describedby="basic-addon2">
                        <span class="input-group-text" id="basic-addon2"><i class="fa-solid fa-percent"></i></span>
                    </div>
                </div>
                <div class="col-md-1 mb-3" style="margin-top: 2.0rem !important;">
                    <button class="btn btn-primary" onclick="addDtoFam(event)"><i
                                class="fa fa-plus"></i>
                    </button>
                </div>
                <div class="col-md-12 mb-5">
                    <div>
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">Familia</th>
                                <th scope="col">Valor (%)</th>
                                <th scope="col">Acciones</th>
                            </tr>
                            </thead>
                            <tbody id="div_dto_familias"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12 mb-3">
        <h5>DESCUENTO EN ARTÍCULOS:</h5>
    </div>
    <div class="col-md-12">
        <div class="container_contactos p-3">
            <div class="row mb-3">
                <div class="col-md-8 mb-3">
                    <label for="cliente_copiar2" class="form-label">Copiar descuentos de:</label>
                    <select class="form-select" id="cliente_copiar2" data-placeholder="Elija un cliente">
                    </select>
                </div>
                <div class="col-md-2 mb-3" style="align-self: end;">
                    <button class="btn btn-primary w-100" onclick="copiarDtoArticulos(event)"><i class="fa-solid fa-copy"></i>&nbsp;Copiar</button>
                </div>
                <div class="col-md-2 mb-3" style="align-self: end;">
                    <button class="btn btn-success w-100" onclick="excelDtoArticulos(event, '<?php echo $idCliente; ?>')"><i class="fa-solid fa-file-excel"></i>&nbsp;Excel</button>
                </div>
            </div>
            <hr>
            <div class="row mb-3">
                <div class="col-md-6 mb-3">
                    <label for="select-articulo" class="form-label">Artículo:</label>
                    <select class="form-select" id="select-articulo" data-placeholder="Elija un articulo">
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="dto_articulo" class="form-label">Descuento:</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="dto_articulo" aria-describedby="basic-addon2">
                        <span class="input-group-text" id="basic-addon2"><i class="fa-solid fa-percent"></i></span>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="dto_articulo_valor" class="form-label">Descuento (valor):</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="dto_articulo_valor" aria-describedby="basic-addon">
                        <span class="input-group-text" id="basic-addon"><i class="fa-solid fa-euro-sign"></i></span>
                    </div>
                </div>
                <div class="col-md-1 mb-3" style="margin-top: 2.0rem !important;">
                    <button class="btn btn-primary" onclick="addDtoArt(event)"><i
                                class="fa fa-plus"></i>
                    </button>
                </div>
                <div class="col-md-12 mb-5">
                    <div>
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">Familia</th>
                                <th scope="col">Valor (%)</th>
                                <th scope="col">Valor (€)</th>
                                <th scope="col">Acciones</th>
                            </tr>
                            </thead>
                            <tbody id="div_dto_articulos"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>