<?php

namespace App\Controllers;

use App\Services\CatalogService;

class DetailsController extends BaseController
{
    public function __construct(
        private CatalogService $catalogService
    ) {}

    public function show(): void
    {
        $this->requireLogin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            $this->redirect('catalog');
        }

        $item = $this->catalogService->getById($id);

        if (!$item) {
            $this->redirect('catalog');
        }

        $this->view('details', [
            'pageTitle' => $item['title'],
            'section'   => $item['category'],
            'item'      => $item
        ]);
    }
}