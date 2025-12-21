<?php
// Sistema de Gestió de Tasques
// Versió 1.0

function mostrarUsuari($nom) {
    echo "=== GESTOR DE TASQUES ===\n";
    echo "Usuari actual: $nom\n";
    echo "Benvingut al sistema de tasques!\n\n";
}

function mostrarTasques($tasques) {
    echo "=== LLISTA DE TASQUES ===\n";
    foreach ($tasques as $id => $descripcio) {
        echo "[$id] $descripcio\n";
    }
}

$usuariActual = "Dunia";

$tasques = [
    1 => "Estudiar Git",
    2 => "Fer la pràctica",
    3 => "Gravar el vídeo"
];

mostrarUsuari($usuariActual);
mostrarTasques($tasques);
?>
