<?php
include_once("connexion.php");
class categorie extends Modele{
 private $id,$nomCateg,$imageCateg;
 function __construct(){
    parent::__construct();
     }
 function ajoutCategorie($nomCateg,$imageCateg){
 $query="insert into categorie(nomCateg,imageCateg)values (?, ?)";
 $res=$this->pdo->prepare($query);
return $res->execute(array($nomCateg,$imageCateg));
    }
function modifCategorie($id,$nomCateg,$imageCateg){
        $query="update categorie set nomCateg=?,imageCateg=? where id=?";
        $res=$this->pdo->prepare($query);
       return $res->execute(array($nomCateg,$imageCateg));
           }
function supprimeCategorie($id) {
        $query = "delete from categorie where id=?";
        $res=$this->pdo->prepare($query);
       return $res->execute(array($id));
        }
 function listeCategorie(){
            $query="select * from categorie";
            $res=$this->pdo->prepare($query);
            $res->execute();
            $result= $res->fetchAll();
            return $result;
               }
public function getCategorie($id)
  {  
        $req = "select * from categorie where id=?";
        $result = $this->pdo->prepare($req);
        $result->execute(array($id));
        return $result;
  }
}
?>