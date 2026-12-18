<?php
// Menu en boucle écris par Dave NGALANGALA 
include('config.php');  
include('fonctions.php');

while(true){
    echo "========== MENU DE CLASSE ========== \n";
    echo "Tapez 1 : ajouter un élève et ses notes.\n";
    echo "Tapez 2 : afficher tous les élèves avec moyenne et mention.\n";
    echo "Tapez 3 : afficher le meilleur élève.\n";
    echo "Tapez 4 : quitter.\n";
    $select =  readline("Choisissez une option : ");
    if(!is_numeric($select) || $select > 4){
        echo "Votre saisie est incorrecte, pas des lettres ou caracteres \n";
        $select =  readline("Choisissez une option : ");
    }elseif($select < 1){
        echo "Votre saisie est incorrecte, pas des lettres ou caracteres et choisissez les options présentes \n";
        $select =  readline("Choisissez une option : ");
    }
    if($select == 1){
        newEleve($banaClass);
    }elseif($select == 2){
        Touteleve($banaClass);
    }elseif($select == 3){
        bestEver($banaClass);
    }
    elseif($select == 4){
        echo"Vous avez quitter le menu\n";
        break;
    }
    
}