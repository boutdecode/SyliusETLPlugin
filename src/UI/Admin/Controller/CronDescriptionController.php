<?php

declare(strict_types=1);

namespace BoutDeCode\SyliusETLPlugin\UI\Admin\Controller;

use BoutDeCode\SyliusETLPlugin\UI\Admin\Cron\CronDescriber;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
#[Route('/admin/etl/cron-description', name: 'bout_de_code_sylius_etl_plugin_admin_cron_description', methods: ['GET'])]
final class CronDescriptionController
{
    public function __construct(private readonly CronDescriber $describer)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $expression = $request->query->get('expression');

        return new JsonResponse([
            'description' => is_string($expression) ? $this->describer->describe($expression) : null,
        ]);
    }
}
