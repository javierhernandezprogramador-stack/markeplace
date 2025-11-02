<?php 

require 'app.php';


function incluirTemplate($nombre, $admin = false,  $inicio=false) {
    require TEMPLATE_URL . $nombre . ".php";
}
