<?php

require_once __DIR__ . '/../models/BitacoraModel.php';
require_once __DIR__ . '/BaseController.php';

class BitacoraController extends BaseController {

    private BitacoraModel $modelo;

    public function __construct() {

        parent::__construct();
        
        $this->modelo = new BitacoraModel($this->conexion);
    }

    public function index(): array {
        return $this->responder(true, 'Historial de operaciones.', $this->modelo->listar());
    }
}