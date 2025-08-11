<?php

class Libro {
    private $titulo;
    private $autor;
    private $yearPublication;
    private $disponible;

    public function __construct(
        string $titulo, 
        string $autor, 
        int $yearPublication
    ) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->yearPublication = $yearPublication;
        $this->disponible = true; 
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getAutor(): string {
        return $this->autor;
    }


    public function getPublication(): int {
        return $this->yearPublication;
    }

    public function estaDisponible(): bool {
        return $this->disponible;
    }

    public function setTitulo(string $titulo): void {
        $this->titulo = $titulo;
    }

    public function setAutor(string $autor): void {
        $this->autor = $autor;
    }

    public function setPublicacion(int $yearPublication): void {
    $this-> yearPublication =  $yearPublication;
    }


    public function prestar(): bool {
        if ($this->disponible) {
            $this->disponible = false;
            return true; 
        }
        return false;
    }

    public function devolver(): bool {
        if (!$this->disponible) {
            $this->disponible = true;
            return true; 
        }
        return false; 

    public function mostrarInformacion(): string {
        $disponibilidad = $this->disponible ? "Disponible" : "Prestado";
        return "Título: {$this->titulo}" .
               "Autor: {$this->autor}" .
               "Año de publicación: {$this->yearPublication}" .
               "Estado: {$disponibilidad}";
    }

    public function eliminar(): void {
    
    $this->titulo = null;
    $this->autor = null;
    $this->yearPublication = null;
    $this->disponible = null;
    

}


}
?>