<?php

//La clase de Estudiante hereda de Persona

class Docente extends Persona {

//Declaramos los atributos del estudiante
    public $especialidad;
    public $modulos;

    //Creamos el constructor
    public function __construct($nombre,$apellidos,$dni,$fechaEmision,$fechaValidez,$sexo,$nacionalidad,$numSoporte,$fechaNacimiento,$especialidad,$modulos) {

    //Llamamos al constructor de Persona

    parent::__construct($nombre,$apellidos,$dni,$fechaEmision,$fechaValidez,$sexo,$nacionalidad,$numSoporte,$fechaNacimiento);

    $this->especialidad = $especialidad;
    $this->modulos = $modulos;
    
    }

    //Obtenemos los valores y los devolvemos
    public function getEspecialidad(){

        return $this->especialidad;

    }

    public function getModulos() {

        return $this->modulos;

    }

    // Modificamos los valores
    public function setEspecialidad($especialidad){
        $this->especialidad = $especialidad;
    }

     public function setModulos($modulos){
        $this->modulos = $modulos;
    }

    public function __destruct(){
        echo "Docente eliminado: " . $this->nombre. "<br>";
    }

}

    $docente1 = new Docente(
    "Marco",
    "Álvarez López",
    "19523965A",
    "02/08/2016",
    "02/08/2026",
    "M",
    "Española",
    "CAA777777",
    "10/05/1995",
    "Informática",
    ["Programación", "Bases de Datos"]
    );


echo "<h3>Datos del docente</h3>";

echo "Nombre: " . $docente1->getNombre() . "<br>"; //Obtenemos el nombre y lo devolvemos
echo "Especialidad: " . $docente1->getEspecialidad() . "<br>"; //Obtenemos la especialidad y la devolvemos

echo "Módulos que imparte: ";
echo implode(", ", $docente1->getModulos()) . "<br>"; // Permite cambiar un array a una cadena de texto

?>