<?php
// Sistema de Gestió de Tasques
// Versió 1.0

function mostrarUsuari($nom) {
    echo "=== GESTOR DE TASQUES ===\n";
    echo "Usuari actual: $nom\n";
    echo "Benvingut al sistema!\n";
}

$usuariActual = "Dunia";

mostrarUsuari($usuariActual);
?>
