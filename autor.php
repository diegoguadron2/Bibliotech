<?php
class Autor {
    private $id;
    private $nombre;
    private $apellido;
    private $pais;
    private $fechaNacimiento;
    private $librosEscritos;

    public function __construct(
        int $id,
        string $nombre, 
        string $apellido, 
        string $pais, 
        string $fechaNacimiento
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->pais = $pais;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->librosEscritos = [];
    }

    public function getId(): int {
        return $this->id;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getApellido(): string {
        return $this->apellido;
    }

    public function getNombreCompleto(): string {
        return $this->nombre . " " . $this->apellido;
    }

    public function getPais(): string {
        return $this->pais;
    }

    public function getFechaNacimiento(): string {
        return $this->fechaNacimiento;
    }

    public function getLibrosEscritos(): array {
        return $this->librosEscritos;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function setApellido(string $apellido): void {
        $this->apellido = $apellido;
    }

    public function setPais(string $pais): void {
        $this->pais = $pais;
    }

    public function setFechaNacimiento(string $fechaNacimiento): void {
        $this->fechaNacimiento = $fechaNacimiento;
    }

    public function agregarLibro(Libro $libro): void {
        $this->librosEscritos[] = $libro;
    }

    public function contarLibros(): int {
        return count($this->librosEscritos);
    }

    public function mostrarInformacion(): string {
        return "ID: {$this->id}" .
               " Nombre completo: {$this->getNombreCompleto()}" .
               " País: {$this->pais}" .
               "Fecha de nacimiento: {$this->fechaNacimiento}" .
               " Libros escritos: {$this->contarLibros()}";
    }

    public function listarLibros(): string {
        if (empty($this->librosEscritos)) {
            return "El autor no tiene libros registrados.";
        }

        $listado = "Libros de {$this->getNombreCompleto()}:";
        foreach ($this->librosEscritos as $libro) {
            $listado .= "- " . $libro->getTitulo() . " (" . $libro->getPublication() . ")\n";
        }
        return $listado;
    }


    public function eliminar(): void {
    $this->id = null;
    $this->nombre = null;
    $this->apellido = null;
    $this->pais = null;
    $this->fechaNacimiento = null;
    $this->librosEscritos = null;
    }
    


}
?>