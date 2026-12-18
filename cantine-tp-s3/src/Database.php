<?php

declare(strict_types=1);

namespace App;

use PDO;
use RuntimeException;

/**
 * Connexion à la base SQLite (fournie dans le projet de départ).
 */
final class Database
{
    public static function racine(): string
    {
        return dirname(__DIR__);
    }

    public static function cheminParDefaut(): string
    {
        return self::racine() . '/data/cantine.db';
    }

    /**
     * Ouvre la base existante.
     */
    public static function connexion(?string $chemin = null): PDO
    {
        $chemin ??= self::cheminParDefaut();

        if ($chemin !== ':memory:' && !is_file($chemin)) {
            throw new RuntimeException(
                "Base introuvable : $chemin. Lancer d'abord : php bin/init-db.php"
            );
        }

        return self::ouvrir($chemin);
    }

    /**
     * Crée une base neuve à partir de schema.sql puis seed.sql.
     * Une base déjà présente au même chemin est remplacée.
     */
    public static function creer(?string $chemin = null): PDO
    {
        $chemin ??= self::cheminParDefaut();

        if ($chemin !== ':memory:') {
            $dossier = dirname($chemin);
            if (!is_dir($dossier)) {
                mkdir($dossier, 0775, true);
            }
            if (is_file($chemin)) {
                unlink($chemin);
            }
        }

        $pdo = self::ouvrir($chemin);
        $pdo->exec((string) file_get_contents(self::racine() . '/schema.sql'));
        $pdo->exec((string) file_get_contents(self::racine() . '/seed.sql'));

        return $pdo;
    }

    private static function ouvrir(string $chemin): PDO
    {
        $pdo = new PDO('sqlite:' . $chemin);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');

        return $pdo;
    }
<<<<<<< HEAD
    
    private static function validationSaisies ( PDO $pdo , string $nom , string $couvert , string $menu , string $dateDebut , string $dateFin , string $dateJour) : bool {
        $longueur = mb_strlen(trim($nom));

        if ( $longueur < 1 || $longueur > 40 ){
            return false ;
        }

    // filter_var : verifie la valeur saisie si elle est valide puis la convertit en entier
        $verification = filter_var($couvert , FILTER_VALIDATE_INT );
        if ( $verification === false ){
            return false ;
        }
        else if ( $verification < 1 || $verification > 50 ){
            return false ;
        }

    // !self:: appel une fonciton qui se trouve dans la meme classe
        if ( !self::validationMenus($menu, $pdo) ) {
            return false;
        }

        if ( !self::validationDates($dateDebut , $dateFin , $dateJour )){
            return false ;
        }
    
        return true ;
    }

    private static function validationMenus ( string $idMenu , PDO $pdo ) : bool {

        $stmt = $pdo->prepare("SELECT * FROM menus WHERE id = ? ");
        $stmt->execute([$idMenu]);
        $menu = $stmt->fetch();

        if ( !$menu ){
            return false ;
        }

        return true ;
    }

    private static function validationDates ( string $debut , string $fin , string $jour ) : bool {
        $debut = DateTime::createFromFormat('Y-m-d', $debut);
        $fin   = DateTime::createFromFormat('Y-m-d', $fin);
        $jour  = DateTime::createFromFormat('Y-m-d', $jour);

        if (!$debut || $debut->format('Y-m-d') !== $dateDebut) {
            return false;
        }
        if (!$fin || $fin->format('Y-m-d') !== $dateFin) {
            return false;
        }
        if (!$jour || $jour->format('Y-m-d') !== $dateJour) {
            return false;
        }
        if ($fin < $debut) {
            return false;
        }

        return true ;
    }

     private static function delaiDate(string $date_jours, string $date_debut): bool
=======

    private static function delaiDate(string $date_jours, string $date_debut): bool
>>>>>>> 0335030 (T3: R3 delai de date)
    {
        $date_j = new DateTime($date_jours);
        $date_d = new DateTime($date_debut);
        $ecarte = $date_j->diff($date_d)->days;

        if ($date_d > $date_j && $ecarte >= 2) {
            return true;
        }
        else{
            return false;
        }
    }
<<<<<<< HEAD

}
=======
}
>>>>>>> 0335030 (T3: R3 delai de date)
