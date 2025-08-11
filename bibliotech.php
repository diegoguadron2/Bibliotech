<?php
require_once 'autor.php';
require_once 'libros.php';

// Crear autores
$autor = new Autor(1, "Gabriel", "García Márquez", "Colombia", "03-06-1927");
$autor2 = new Autor(2, "Brandom ", "Sanderson", "EE. UU.", "19-12-1975");

// Crear libros
$libro1 = new Libro("Cien años de soledad", $autor->getNombreCompleto(), 1962);
$libro2 = new Libro("El nombre del viento", $autor2->getNombreCompleto(), 2003);
$libro3 = new Libro("El camino de los reyes", $autor2->getNombreCompleto(), 2010);


// Agregar libros a los autores
$autor->agregarLibro($libro1);
$autor2->agregarLibro($libro2);
$autor2->agregarLibro($libro3);


//Ejemplo de modificación de atributos
$libro1->setTitulo("Cien años de soledad - Edición Especial");
$libro1->setAutor($autor->getNombreCompleto());
$libro1->setPublicacion(1967);
$autor2->setNombre("Brandon");
$libro2->setPublicacion(2007);

//Mostrar diferente informacion
echo "<br>";
echo $autor->mostrarInformacion();
echo "<br>";
echo $autor->listarLibros();
echo "<br>";
echo $autor2->mostrarInformacion();
echo "<br>";
echo $autor2->listarLibros();

//PRestar un libro
$libro1->prestar();
echo "<br>";
echo $libro1->mostrarInformacion();
echo "<br>";
// Devolver un libro
$libro1->devolver();
echo $libro1->mostrarInformacion();
echo "<br>";


?>