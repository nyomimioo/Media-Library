<?php

namespace App\Controllers\Api;

use App\Services\CatalogService;
use App\Controllers\BaseController;

class DetailsApiController extends BaseController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            $this->json([
                'success' => false,
                'message' => 'Invalid ID'
            ], 400);
        }

        $item = $this->catalogService->getSingleItem($id);

        if (empty($item)) {
            $this->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        $this->json([
            'success' => true,
            'data' => $item
        ]);
    }
}
