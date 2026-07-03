<?php 

namespace App\Model;

class Persona{
    private int $idPersona;
    private string $apellido;
    private string $nombre;
    private string $documento;

    public function __construct(string $apellido, string $nombre, string $documento)
    {
        $this->apellido = $apellido;
        $this->nombre = $nombre;
        $this->documento = $documento;
    }


    public function getFullName():string
    {
        return $this->apellido . ', ' . $this->nombre;
    }
}