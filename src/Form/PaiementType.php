
<?php

namespace App\Form;

use App\Entity\Inscription;
use App\Entity\Paiement;
use App\Entity\Reservation;
use App\Entity\Vente;
use App\Enum\ModePaiement;
use App\Enum\StatutPaiement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaiementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('montant', MoneyType::class, [
                'label' => 'Montant (TND)',
                'currency' => 'TND',
                'scale' => 2,
            ])
            ->add('mode', ChoiceType::class, [
                'label' => 'Mode de paiement',
                'choices' => [
                    'Espèces' => ModePaiement::ESPECES,
                    'Carte' => ModePaiement::CARTE,
                    'Mobile' => ModePaiement::MOBILE,
                ],
                'choice_value' => fn (?ModePaiement $mode) => $mode?->value,
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'En attente' => StatutPaiement::EN_ATTENTE,
                    'Payé' => StatutPaiement::PAYE,
                    'Annulé' => StatutPaiement::ANNULE,
                    'Remboursé' => StatutPaiement::REMBOURSE,
                ],
                'choice_value' => fn (?StatutPaiement $statut) => $statut?->value,
            ])
            ->add('reservation', EntityType::class, [
                'class' => Reservation::class,
                'choice_label' => 'id',
                'label' => 'Réservation',
                'placeholder' => 'Aucune réservation',
                'required' => false,
            ])
            ->add('vente', EntityType::class, [
                'class' => Vente::class,
                'choice_label' => 'id',
                'label' => 'Vente',
                'placeholder' => 'Aucune vente',
                'required' => false,
            ])
            ->add('inscription', EntityType::class, [
                'class' => Inscription::class,
                'choice_label' => 'id',
                'label' => 'Inscription',
                'placeholder' => 'Aucune inscription',
                'required' => false,
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Enregistrer le paiement',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Paiement::class,
        ]);
    }
}
