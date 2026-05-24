<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CharactersController extends Controller
{
   public $Characters= [
  [
    "id"=> 1,
    "name"=> "Meliodas",
    "description"=> "Capitano dei Seven Deadly Sins, rappresenta l’Ira del Drago",
    "story"=> "Ex leader dell’Ordine dei Demoni e figlio del Re Demone. Tradisce il suo clan per amore di Elizabeth e guida i Sins contro il male.",
    "weapon"=> "Lostvayne (spada sacra)",
    "url"=> "https://i.pinimg.com/736x/4f/56/89/4f56894cb49e0f8d47f0ce4521ae4fd0.jpg"
  ],
  [
    "id"=> 2,
    "name"=> "Elizabeth Liones",
    "description"=> "Terza principessa del regno di Liones e reincarnazione di una dea",
    "story"=> "Viaggia con i Sins per salvare il regno e spezzare la maledizione che la lega a Meliodas attraverso le reincarnazioni.",
    "weapon"=> "Poteri di guarigione divina",
    "url"=> "https://i.pinimg.com/736x/62/c5/d0/62c5d0f93db8f3f2c77b106f04472818.jpg"
  ],
  [
    "id"=> 3,
    "name"=> "Ban",
    "description"=> "Lupo dell’Avarizia, immortale e ex ladro",
    "story"=> "Ha bevuto dalla Fontana della Giovinezza, diventando immortale. Cerca di riportare in vita Elaine.",
    "weapon"=> "Holy Staff Courechouse",
    "url"=> "https://i.pinimg.com/736x/ab/ad/58/abad58c42ac11cd7136e9f6f049d1631.jpg"
  ],
  [
    "id"=> 4,
    "name"=> "King (Harlequin)",
    "description"=> "Re delle Fate e rappresentante dell’Accidia",
    "story"=> "Protettore della Foresta delle Fate e fratello di Elaine. Lotta per proteggere Diane e il suo popolo.",
    "weapon"=> "Spirit Spear Chastiefol",
    "url"=> "https://i.pinimg.com/1200x/55/c7/54/55c754f2c337f02dd687497f424f1b14.jpg"
  ],
  [
    "id"=> 5,
    "name"=> "Diane",
    "description"=> "Gigantessa del peccato dell’Invidia,Moglie di Harelquin.",
    "story"=> "Ex membro del Clan dei Giganti, ha perso memoria del suo passato prima di unirsi ai Sins.",
    "weapon"=> "War Hammer Gideon",
    "url"=> "https://i.pinimg.com/736x/52/5a/72/525a724b6c07835c071102c70d89a178.jpg"
  ],
  [
    "id"=> 6,
    "name"=> "Gowther",
    "description"=> "Peccato della Lussuria, creato come pupazzo magico",
    "story"=> "Essere artificiale creato da un grande mago, cerca di comprendere le emozioni umane.",
    "weapon"=> "Twin Bow Herritt",
    "url"=> "https://i.pinimg.com/1200x/4d/21/fe/4d21fec21080fd7348230ca056a05b4c.jpg"
  ],
  [
    "id"=> 7,
    "name"=> "Merlin",
    "description"=> "Peccato di Gola, la più grande maga dei Britannia",
    "story"=> "Genio magico che manipola eventi per proteggere Camelot e i Sins.",
    "weapon"=> "Morning Star Aldan",
    "url"=> "https://i.pinimg.com/736x/c7/75/69/c775698115ed0cc029c8cb8e207b60d7.jpg"
  ],
  [
    "id"=> 8,
    "name"=> "Escanor",
    "description"=> "Peccato dell’Orgoglio del Leone,L'essere più forte",
    "story"=> "Uomo che diventa incredibilmente potente durante il giorno grazie al potere del sole..",
    "weapon"=> "Divine Axe Rhitta",
    "url"=> "https://i.pinimg.com/736x/e8/38/b3/e838b33a816bfd321276cc3cb1bd9ba2.jpg"
  ],
  [
    "id"=> 9,
    "name"=> "Demon King",
    "description"=> "Sovrano supremo del Clan dei Demoni",
    "story"=> "Padre di Meliodas e Zeldris, antagonista principale che controlla le Ten Commandments.",
    "weapon"=> "Poteri demoniaci assoluti",
    "url"=> "https://i.pinimg.com/1200x/5e/0c/63/5e0c6344ad1af50ae905df8bca2f7c04.jpg"
  ],
  [
    "id"=> 10,
    "name"=> "Zeldris",
    "description"=> "Comandante delle Ten Commandments",
    "story"=> "Figlio del Re Demone, fedele al suo clan ma con forte senso dell’onore e legame con Gelda.",
    "weapon"=> "Ominous Nebula (abilità/spada)",
    "url"=> "https://i.pinimg.com/1200x/cf/0c/a7/cf0ca72dbec55ac16b140a5dee3430b6.jpg"
  ],
  [
    "id"=> 11,
    "name"=> "Estarossa (Mael)",
    "description"=> "Ex membro delle Ten Commandments, arcangelo caduto",
    "story"=> "Identità alterata da un Comandamento; vero nome Mael, arcangelo del Clan della Dea.",
    "weapon"=> "Full Counter + poteri dei Commandments",
    "url"=> "https://i.pinimg.com/736x/ea/a1/6f/eaa16f685cf4b212833fcabbbaec50ec.jpg"
  ],
  [
    "id"=> 12,
    "name"=> "Hendrickson",
    "description"=> "Ex Holy Knight di LionesAssassino del padre di Elyzabeth",
    "story"=> "Iniziale antagonista umano, poi legato al ritorno dei Demoni tramite esperimenti.",
    "weapon"=> "Poteri alchemici e demoniaci",
    "url"=> "https://i.pinimg.com/1200x/8a/a0/39/8aa03973b06a83f87d7dfad13bb2c92f.jpg"
  ]
];

     public function general(){
        return view("general",["Characters"=>$this->Characters]);
    }
    public function detail($id){
        foreach($this->Characters as $pg ){
            if ($id == $pg["id"]) {
              return view("detail",["character"=> $pg])  ;
            }

        }
    }
}
