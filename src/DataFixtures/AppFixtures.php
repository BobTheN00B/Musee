<?php

namespace App\DataFixtures;

use App\Entity\Artiste;
use App\Entity\Oeuvre;
use App\Entity\Pays;
use App\Entity\TypeOeuvre;
use App\Entity\Utilisateur;
use App\Entity\Zone;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        $admin = (new Utilisateur())->setEmail('admin@musee.test')->setNom('Musée')->setPrenom('Administratrice')->setNumTel('0000000000')->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin1234')); $manager->persist($admin);

        $visiteur = (new Utilisateur())->setEmail('visiteur@musee.test')->setNom('Curieuse')->setPrenom('Camille')->setNumTel('0000000001')->setRoles(['ROLE_USER']);
        $visiteur->setPassword($this->hasher->hashPassword($visiteur, 'visiteur1234')); $manager->persist($visiteur);

        $zones=[]; foreach (['Hall des possibles','Galerie du futur','Laboratoire'] as $name) { $z=(new Zone())->setNom($name); $manager->persist($z); $zones[]=$z; }
        $pays=[]; foreach (['France','Japon','Sénégal','États-Unis','Brésil'] as $name) { $p=(new Pays())->setNom($name); $manager->persist($p); $pays[]=$p; }
        $types=[]; foreach (['Santé','Énergie','Espace','Intelligence artificielle','Environnement','Société'] as $name) { $t=(new TypeOeuvre())->setLibelle($name); $manager->persist($t); $types[]=$t; }

        $artistData=[['Ada','Mbeki'],['Noor','Al-Sayed'],['Lina','Okafor'],['Sora','Tanaka'],['Milo','Roussel']]; $artists=[];
        foreach ($artistData as [$prenom,$nom]) { $a=(new Artiste())->setPrenom($prenom)->setNom($nom)->setDescription('Inventrice ou inventeur fictif engagé dans une innovation collective au service de l’humanité.'); $manager->persist($a); $artists[]=$a; }

        $works=[
            ['Poumon urbain régénérant','Une forêt verticale capable de filtrer l’air des métropoles.',2008],['Cœur solaire portable','Une batterie souple qui transforme la lumière diffuse en énergie domestique.',2012],
            ['Réseau de traduction des signes','Un interprète numérique instantané pour rendre les conversations accessibles.',2016],['Serre lunaire autonome','Un écosystème fermé imaginé pour cultiver des aliments sur des bases orbitales.',2020],
            ['Registre mondial des glaciers','Un jumeau numérique retraçant la santé des glaciers en temps réel.',2024],['Mémoire vivante','Une archive distribuée et durable des savoirs menacés de disparition.',2028],
            ['Bracelet de réhabilitation douce','Un exosquelette léger qui accompagne la récupération après accident.',2031],['Bateau des plastiques','Un navire autonome qui collecte les micro-déchets océaniques.',2034],
            ['Bibliothèque des langues','Une intelligence partagée qui préserve les langues sans les enfermer.',2036],['Jardin lunaire comestible','Une installation hydroponique conçue pour nourrir les voyageurs spatiaux.',2039],
            ['Toit à eau intelligente','Un système récupérant, filtrant et distribuant l’eau de pluie.',2041],['Agora des futurs','Une plateforme citoyenne transformant les idées locales en projets collectifs.',2044]
        ];
        foreach ($works as $i => [$nom,$description,$year]) {
            $o=(new Oeuvre())->setNom($nom)->setDescription($description)->setPhoto('placeholder.svg')->setDatePublication(new \DateTime($year.'-06-15'))->setExiste(true)->setZone($zones[$i%count($zones)])->setPays($pays[$i%count($pays)])->setTypeOeuvre($types[$i%count($types)]);
            $o->addArtiste($artists[$i%count($artists)]); $manager->persist($o);
        }
        $manager->flush();
    }
}
