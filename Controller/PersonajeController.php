<?php

require_once __DIR__ . "/../model/Mago.php";
require_once __DIR__ . "/../model/Guerrero.php";
require_once __DIR__ . "/../model/Arquero.php";

require_once __DIR__ . "/../view/VistaPersonaje.php";

class PersonajeController {
    private VistaPersonaje $vista;
    /**
     * @param VistaPersonaje $vista
     */

    public function __construct(VistaPersonaje $vista) 
    {
        $this->vista = $vista;
    }

    public function datos(){
        $personajes = array(
           new Arquero(12, 10, 6, "Compuesto"),
        new Arquero(10, 11, 4, "Élfico"),
        new Guerrero(18, 14, 12, "Bastarda"),
        new Guerrero(20, 15, 14, "Katana"),
        new Mago(8, 7, 3, "Hielo"),
        new Mago(9, 8, 4, "Rayo")
        );
        foreach ($personajes as $personaje){
            $this->vista->mostrarPersonaje($personaje);
        }
    }
}