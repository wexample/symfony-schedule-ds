<?php

namespace Wexample\SymfonyScheduleDs\Controller\Pages;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Wexample\SymfonyLoader\Controller\AbstractPagesController;
use Wexample\SymfonySchedule\Repository\ScheduledRunRepository;
use Wexample\SymfonySchedule\Service\ScheduleRegistry;
use Wexample\SymfonyScheduleDs\Security\ScheduleAccessVoter;
use Wexample\SymfonyScheduleDs\Traits\SymfonyScheduleDsBundleClassTrait;

/**
 * The recurring tasks of every schedule, with their next run and how their last
 * one went; under them, the latest runs. Access follows
 * wexample_symfony_schedule_ds.access_role.
 */
#[Route(path: '/schedule/', name: 'schedule_')]
#[IsGranted(ScheduleAccessVoter::ATTRIBUTE)]
final class ScheduleController extends AbstractPagesController
{
    use SymfonyScheduleDsBundleClassTrait;

    public const string ROUTE_INDEX = 'schedule_index';

    private const int RECENT_RUNS = 50;

    #[Route(path: '', name: 'index', methods: [Request::METHOD_GET])]
    public function index(
        ScheduleRegistry $registry,
        ScheduledRunRepository $runs,
    ): Response {
        $tasks = $registry->getTasks();
        $labels = [];

        foreach ($tasks as $key => $task) {
            $labels[$key] = $task->label;
        }

        return $this->renderPage('index', [
            'tasks' => $tasks,
            'runs' => $runs->findRecent(self::RECENT_RUNS),
            'labels' => $labels,
        ]);
    }
}
