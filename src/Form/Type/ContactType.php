<?php

namespace App\Form\Type;

use App\Entity\ContactForm;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatorInterface;

class ContactType extends AbstractType
{
    public function __construct(
        private readonly TranslatorInterface $translator,
    ) {}

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'contact.name',
                'attr' => ['placeholder' => ' ', 'autocomplete' => 'name'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'contact.email',
                'attr' => ['placeholder' => ' ', 'autocomplete' => 'email'],
            ])
            ->add('company', TextType::class, [
                'label' => 'contact.company',
                'required' => false,
                'attr' => ['placeholder' => ' ', 'autocomplete' => 'organization'],
            ])
            ->add('projectType', ChoiceType::class, [
                'label' => 'contact.project_type',
                'placeholder' => 'contact.project_type_placeholder',
                'required' => false,
                'choices' => [
                    'contact.project_types.housing' => 'housing',
                    'contact.project_types.workplace' => 'workplace',
                    'contact.project_types.culture' => 'culture',
                    'contact.project_types.retrofit' => 'retrofit',
                    'contact.project_types.other' => 'other',
                ],
            ])
            ->add('message', TextareaType::class, [
                'label' => 'contact.message',
                'attr' => ['rows' => 6, 'placeholder' => ' '],
            ])
            ->add('disclaimer', CheckboxType::class, [
                'required' => false,
                'label' => $options['disclaimer_label'] ?? 'contact.disclaimer',
                'translation_domain' => $options['disclaimer_label'] ? false : 'theme',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ContactForm::class,
            'disclaimer_label' => null,
            'translation_domain' => 'theme',
            'attr' => fn (Options $options) => [
                'data-submit-label' => $this->translator->trans('contact.submit', [], 'theme'),
                'data-success-title' => $this->translator->trans('contact.success_title', [], 'theme'),
                'data-success-text' => $this->translator->trans('contact.success_text', [], 'theme'),
            ],
        ]);
    }
}
