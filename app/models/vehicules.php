<?php
class vehicules{
    public $id;
    public $modele;
    public $plaque;
    public $statut;

    public function__construct($id, $modele, $plaque, $statut){
        $this->id =$id;
        $this->modele=$modele;
        $this->plaque=$plaque;
        $this->statut=$statut;
    }
    
    
    }
?>