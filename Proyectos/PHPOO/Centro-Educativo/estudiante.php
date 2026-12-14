<?php

//La clase de Estudiante hereda de Persona

class Estudiante extends Persona {

//Declaramos los atributos del estudiante
    public $numExpediente;
    public $modulos;

    //Creamos el constructor
    public function __construct($nombre,$apellidos,$dni,$fechaEmision,$fechaValidez,$sexo,$nacionalidad,$numSoporte,$fechaNacimiento,$numExpediente,$modulos) {

    //Llamamos al constructor de Persona

    parent::__construct($nombre,$apellidos,$dni,$fechaEmision,$fechaValidez,$sexo,$nacionalidad,$numSoporte,$fechaNacimiento);

    $this->numExpediente = $numExpediente;
    $this->modulos = $modulos;
    
    }

    //Obtenemos los valores y los devolvemos
    public function getNumExpediente(){

        return $this->numExpediente;

    }

    public function getModulos() {

        return $this->modulos;

    }

    // Modificamos los valores
    public function setNumExpediente($numExpediente){
        $this->numExpediente = $numExpediente;
    }

     public function setModulos($modulos){
        $this->modulos = $modulos;
    }

    public function __destruct(){
        echo "Estudiante eliminado: " . $this->nombre. "<br>";
    }

}

//Creamos un nuevo estudiante siguiendo la estructura del constructor
    $estudiante1 = new estudiante(
    "Deva",
    "Fernandez Pérez",
    "19643265A",
    "05/12/2016",
    "05/12/2026",
    "F",
    "Española",
    "CAA999999",
    "10/05/2004",
    "EXP119",
    ["Programación", "Bases de Datos"]
    );


//Imprimimos los datos del estudiante 

echo "<h3>Datos del estudiante</h3>";

echo "Nombre: " . $estudiante1->getNombre() . "<br>"; //Obtenemos el nombre y lo devolvemos
echo "Número de expediente: " . $estudiante1->getNumExpediente() . "<br>"; //Obtenemos el número de expediente y lo devolvemos

echo "Módulos a los que asiste: ";
echo implode(", ", $estudiante1->getModulos()) . "<br>"; //El implode cambia un array a una cadena de texto
?>