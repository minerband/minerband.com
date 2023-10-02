<?php

namespace App\EventSubscriber;

use App\Entity\Page;
use App\Service\Status;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityPersistedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

readonly class PageSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private TokenStorageInterface $tokenStorage,
    )
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            BeforeEntityPersistedEvent::class => ['setPageAuthor'],
        ];
    }

    public function setPageAuthor(
        BeforeEntityPersistedEvent $event,
    ): void
    {
        $entity = $event->getEntityInstance();

        if (!($entity instanceof Page)) return;

        $entity->setAuthor($this->tokenStorage->getToken()->getUser());
    }
}