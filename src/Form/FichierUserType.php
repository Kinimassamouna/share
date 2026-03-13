<?php

namespace App\Form;

use App\Entity\Fichier;
use App\Entity\Scategorie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FichierUserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $scategories = $options['scategories'];

        $builder
            ->add('fichier', FileType::class, [
                'label' => 'Choisir un fichier',
                'required' => true,
                'mapped' => false,
            ])
            ->add('scategories', EntityType::class, [
                'class' => Scategorie::class,
                'choices' => $scategories,
                'multiple' => true,
                'expanded' => true,
                'label' => 'Sous-catégories',
            ])
            ->add('ajouter', SubmitType::class, [
                'label' => 'Ajouter',
                'attr' => ['class' => 'btn btn-primary mt-3']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Fichier::class,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id'   => 'fichier_user_item',
            'scategories' => [], // on passera la liste depuis le controller
        ]);
    }
}
