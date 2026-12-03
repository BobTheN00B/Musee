<?php

namespace App\Form;

use App\Entity\Artiste;
use App\Entity\Oeuvre;
use App\Entity\Pays;
use App\Entity\TypeOeuvre;
use App\Entity\Zone;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OeuvreFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['label' => 'Nom'])
            ->add('description', TextareaType::class, ['label' => 'Description'])
            ->add('datePublication', DateType::class, ['label' => 'Date', 'widget' => 'single_text'])
            ->add('existe', CheckboxType::class, ['label' => 'Visible au public', 'required' => false])
            ->add('TypeOeuvre', EntityType::class, ['class' => TypeOeuvre::class, 'choice_label' => 'libelle', 'label' => 'Salle'])
            ->add('artistes', EntityType::class, ['class' => Artiste::class, 'choice_label' => fn (Artiste $a) => trim($a->getPrenom().' '.$a->getNom()), 'multiple' => true, 'required' => false, 'label' => 'Créateurs'])
            ->add('zone', EntityType::class, ['class' => Zone::class, 'choice_label' => 'nom', 'label' => 'Zone'])
            ->add('pays', EntityType::class, ['class' => Pays::class, 'choice_label' => 'nom', 'label' => 'Pays']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Oeuvre::class]);
    }
}
