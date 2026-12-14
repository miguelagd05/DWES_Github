<?php

class Persona {

// Declaramos los atributos públicos
public $nombre;
public $apellidos;
public $dni;
public $fechaEmision;
public $fechaValidez;
public $sexo;
public $nacionalidad;
public $numSoporte;
public $fechaNacimiento;

// El public function construct se ejecuta automáticamente al crear un objeto nuevo
//Recibe todos los datos y los guarda en los atributos especificados
public function persona($nombre,$apellidos,$dni,$fechaEmision,$fechaValidez,$sexo, $nacionalidad,$numSoporte,$fechaNacimiento){
    $this->nombre = $nombre;
    $this->apellidos = $apellidos;
    $this->dni = $dni;
    $this->fechaEmision = $fechaEmision;
    $this->fechaValidez = $fechaValidez;
    $this->sexo = $sexo;
    $this->nacionalidad = $nacionalidad;
    $this->numSoporte = $numSoporte;
    $this->fechaNacimiento = $fechaNacimiento;

}

//Aquí ponemos los getters para obtener y devolver el valor de los distintos atributos
public function getNombre(){
    return $this->nombre;
}

public function getApellidos(){
    return $this->apellidos;
}

public function getDNI(){
    return $this->dni;
}

public function getFechaEmision(){
    return $this->fechaEmision;
}

public function getFechaValidez(){
    return $this->fechaValidez;
}

public function getSexo(){
    return $this->sexo;
}

public function getNacionalidad(){
    return $this->nacionalidad;
}

public function getNumSoporte(){
    return $this->numSoporte;
}

public function getFechaNacimiento(){
    return $this->fechaNacimiento;
}


// Aquí ponemos los setters para modificar el valor de los atributos de un objeto
public function setNombre($nombre){
    $this->nombre = $nombre;
}

public function setApellidos($apellidos){
    $this->apellidos = $apellidos;
}

public function setDNI($dni){
    $this->dni = $dni;
}

public function setFechaEmision($fechaEmision){
    $this->fechaEmision = $fechaEmision;
}

public function setFechaValidez($fechaValidez){
    $this->fechaValidez = $fechaValidez;
}

public function setSexo($sexo){
    $this->sexo = $sexo;
}

public function setNacionalidad($nacionalidad){
    $this->nacionalidad = $nacionalidad;
}

public function setNumSoporte($numSoporte){
    $this->numSoporte = $numSoporte;
}

public function setFechaNacimiento($fechaNacimiento){
    $this->fechaNacimiento = $fechaNacimiento;
}


//El destructor se ejecuta cuando el objeto deja de utilizarse o cuando el programa finaliza
public function __destruct(){
    echo "Conexion cerrada: {$this->nombre}<br>";
    echo "Conexion cerrada: {$this->apellidos}<br>";
    echo "Conexion cerrada: {$this->dni}<br>";
    echo "Conexion cerrada: {$this->fechaEmision}<br>";
    echo "Conexion cerrada: {$this->fechaValidez}<br>";
    echo "Conexion cerrada: {$this->sexo}<br>";
    echo "Conexion cerrada: {$this->nacionalidad}<br>";
    echo "Conexion cerrada: {$this->numSoporte}<br>";
    echo "Conexion cerrada: {$this->fechaNacimiento}<br>";
}

}

//Aquí creamos un nuevo objeto
$persona1 = new Persona("Carmen","Española Española","99999999R","02/06/2021","02/06/2031","F","Española","CAA000000","01/01/1980");

//Mostramos los distintos datos

echo "Nombre: " .$persona1->getNombre() . "<br>";
echo "Apellidos: " .$persona1->getApellidos() . "<br>";
echo "DNI: " .$persona1->getDNI() . "<br>";
echo "Fecha Emisión: " .$persona1->getFechaEmision() . "<br>";
echo "Fecha Validez: " .$persona1->getFechaValidez() . "<br>";
echo "Sexo: " .$persona1->getSexo() . "<br>";
echo "Nacionalidad: " .$persona1->getNacionalidad() . "<br>";
echo "Número soporte: " .$persona1->getNumSoporte() . "<br>";
echo "Fecha Nacimiento: " .$persona1->getFechaNacimiento() . "<br>";

?>