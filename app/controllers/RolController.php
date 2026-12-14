<?php

require_once __DIR__ . '/../models/RolModel.php';
require_once __DIR__ . '/BaseController.php';

class RolController extends BaseController {

    private RolModel $modelo;

    public function __construct() {

        parent::__construct();
        
        $this->modelo = new RolModel($this->conexion);
    }

    public function index(): array {
        return $this->responder(true, 'Listado de roles.', $this->modelo->listar());
    }
}
