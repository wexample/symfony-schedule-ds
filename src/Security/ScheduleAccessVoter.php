<?php

namespace Wexample\SymfonyScheduleDs\Security;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * Grants the schedule screen to whoever holds the configured role, so each app
 * decides who sees its tasks while the controller names a single attribute.
 */
final class ScheduleAccessVoter extends Voter
{
    public const string ATTRIBUTE = 'SCHEDULE_ACCESS';

    public function __construct(
        private readonly Security $security,
        #[Autowire('%wexample_symfony_schedule_ds.access_role%')]
        private readonly string $accessRole,
    ) {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ATTRIBUTE === $attribute;
    }

    protected function voteOnAttribute(
        string $attribute,
        mixed $subject,
        TokenInterface $token,
        ?Vote $vote = null
    ): bool {
        return $this->security->isGranted($this->accessRole);
    }
}
