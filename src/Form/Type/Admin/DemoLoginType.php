<?php

namespace App\Form\Type\Admin;

use App\DataFixtures\ORM\UserFixture;
use Enhavo\Bundle\UserBundle\Form\Type\LoginType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DemoLoginType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'attr' => [
                'data-demo-email' => UserFixture::DEMO_EMAIL,
                'data-demo-password' => UserFixture::DEMO_PASSWORD,
            ],
        ]);
    }

    public function getParent(): string
    {
        return LoginType::class;
    }
}
