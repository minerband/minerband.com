<?php

namespace App\EventSubscriber;

use App\Entity\Log;
use Doctrine\ORM\EntityManagerInterface;
use Liip\ImagineBundle\Controller\ImagineController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;

readonly class RequestSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private Security               $security,
    )
    {
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();

        if (ImagineController::class === $this->getClassName($request->attributes->get('_controller'))) {
            return;
        }

        if (null !== $userAgent = $request->headers->get('User-Agent')) return;

        $log = new Log();
        $log->setMethod($request->getMethod());
        $log->setIp($request->getClientIp());
        $log->setSession($request->getSession()->getId());
        $log->setUser($this->security->getUser());
        $log->setUrl($request->getPathInfo());
        $log->setUserAgent($userAgent);

        $route = $request->attributes->get('_route');

        if ($logType = match (true) {
            str_contains($route, "api_monitor") => null,
            str_contains($route, "api_comparator") => "comparator_search",
            str_contains($route, "api") => "api",
            default => "app",
        }) {
            $log->setType($logType);

            $this->entityManager->persist($log);
            $this->entityManager->flush();
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [
            RequestEvent::class => 'onKernelRequest',
        ];
    }

    private function getClassName($string): string
    {
        $parts = explode("::", $string);
        return $parts[0];
    }
}