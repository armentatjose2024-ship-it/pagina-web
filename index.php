<?php
//este archivo es el primero q lee
//todo navegador
//todas la paginas web lo tienen
//el nombre es con index.php, no se cambia, ni se edita


//aqui se lee las variables GET
// RECOMENDACION crear las variables PHP con el mismo nombre de las variabesl GET o POST
//isset es in if que indica "Si existes entonces"
// ? lado positivo del if
// : sino el lado negativo del if, asigna valor nullo
$accion= isset ($_GET['accion'])? $_GET['accion']: null;

echo "el valor de mi variable accion es: ".$accion;

//el punto indica concatenar, sin espacios


//este es un archivo que se incluye en el codigo del index
include("menu.php");


//agregar un switch para mostrar informacion dinamica
// en cada case lee el valor de la variable accion
switch ($accion)//accion indica el archivo PHP a leer
{
	case 'verListaAlumnos':
		//aqui se agrega el archivo php a desplegar
		include("Alumnos/ListaAlumnos.php");
		break;
		
		case 'EliminarAlumno':
		//aqui se agrega el archivo PHP a desplegar
		include("Alumnos/EliminarAlumno.php");
	    break;
		
		case 'verFormModificarAlumno':
		//aqui se agrega el archivo php a desplegar
		include("Alumnos/FormModificarAlumno.php");
		break;
		
		case 'verFormRegistrarAlumno':
        include("Alumnos/FormRegistrarAlumno.php");
        break;
		
		default:
			//aqui se agrega el archivo php a desplegar
		include("Home.php");
		break;
	
	break;
	
}
//escribir el nombre del archivo externo de forma exacta
//este es un archivo que se incluye en el codigo del index
include("pie_pagina.php");
?>
<!--En todas las paginas web solo hay un h1-->
<!--TODAS LAS PAGINAS WEB DEBEN TENER ENCABEZADO(informacion de la pagina web)-->




