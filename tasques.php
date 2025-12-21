<?php
// Mòdul de tasques independent

function afegirTasca(&$tasques, $descripcio) {
    $nouId = count($tasques) + 1;
    $tasques[$nouId] = $descripcio;
    return $nouId;
}

function eliminarTasca(&$tasques, $id) {
    if (isset($tasques[$id])) {
        unset($tasques[$id]);
        return true;
    }
    return false;
}
?>
