<?php

namespace App\Controllers\Api;

use App\Services\CatalogService;
use App\Controllers\BaseController;

class CatalogApiController extends BaseController
{   //Dependency inversion principle
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        parent::__construct();

        $this->catalogService = $catalogService;
    }

    public function index(): void
    {
        $data = $this->catalogService->getCatalogPage($_GET);

        $this->json($data);
    }

    public function home(): void
    {
        $data = $this->catalogService->getHomePageData();

        $this->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
