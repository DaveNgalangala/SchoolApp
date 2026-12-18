<?php
include('config.php');


function newEleve(array &$banaClass)
{
    echo "Vous voulez ajouter un élève \n";
    $eleve = [];
    $eleve['Nom'] = readline("Entrez le nom de l'élève : ");
    $eleve['Notes'] = [];
    for ($i = 1; $i <= 3; $i++) {
        do {
            $note = (int) readline("Entrez la note " . $i . " ");
            if ($note < 0 || $note > 20) {
                echo "La note doit être comprise entre 0 et 20.\n";
            }
        } while ($note < 0 || $note > 20);
        $eleve['Notes'][] = $note;
    }
    $banaClass[] = $eleve;
}

function Touteleve(array $banaClass)
{
    echo "Voici la liste de tous les élèves avec moyenne et mention.\n";
    $totalMoyennes = 0;
    $nbValident = 0;
    foreach ($banaClass as $infoEleve) {
        $namEleve = $infoEleve['Nom'] . "  ";
        $moyenne = array_sum($infoEleve['Notes']) / count($infoEleve['Notes']);
        $totalMoyennes += $moyenne;
        if ($moyenne >= 10) {
            $nbValident++;
        }
        echo $namEleve . " " . round($moyenne) . "  ";
        if ($moyenne < 10) {
            echo "Insuffisant \n";
        } elseif ($moyenne <= 12) {
            echo "Passable \n";
        } elseif ($moyenne <= 14) {
            echo "Assez bien \n";
        } elseif ($moyenne <= 16) {
            echo "bien \n";
        } elseif ($moyenne <= 20) {
            echo "Très bien \n";
        }
    }

    $nbEleves = count($banaClass);
    if ($nbEleves > 0) {
        $moyenneClasse = $totalMoyennes / $nbEleves;
        echo "\n";
        echo "Moyenne de la classe : " . round($moyenneClasse, 2) . " /20\n";
        echo "Nombre d'élèves qui valident : " . $nbValident . " / " . $nbEleves . "\n";

        echo "Mention de la classe : ";
        if ($moyenneClasse < 10) {
            echo "Insuffisant \n";
        } elseif ($moyenneClasse <= 12) {
            echo "Passable \n";
        } elseif ($moyenneClasse <= 14) {
            echo "Assez bien \n";
        } elseif ($moyenneClasse <= 16) {
            echo "bien \n";
        } elseif ($moyenneClasse <= 20) {
            echo "Très bien \n";
        }
    } else {
        echo "\nAucun élève dans la classe.\n";
    }
}

function bestEver(array $banaClass){
   $bestMoyenne = -1;
   $yaMayele = null;

   foreach($banaClass as $eleve){
        $total = array_sum($eleve['Notes']);
        $baNote = count($eleve['Notes']);

        $moyenne = $total / $baNote ;

        if($moyenne > $bestMoyenne){
            $bestMoyenne = $moyenne ;
            $yaMayele = $eleve;
        }
   }
   if($yaMayele !== null){
        echo "Le meilleur élève c'est ". $yaMayele['Nom']." ";
        echo "avec une moyenne de ". round($bestMoyenne) . " /20 \n ";
   }
   
}
