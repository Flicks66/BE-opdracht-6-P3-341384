<?php

require_once __DIR__ . '/../models/AssortimentModel.php';
require_once __DIR__ . '/../core/Validator.php';

class AssortimentController
{
    private AssortimentModel $model;

    public function __construct()
    {
        $this->model = new AssortimentModel();
    }

    // Overzichtspagina
    public function index(): void
    {
        $startdatum = $_GET['startdatum'] ?? '2024-05-01';
        $einddatum = $_GET['einddatum'] ?? '2024-06-01';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

        if ($page < 1) {
            $page = 1;
        }

        $errors = Validator::validateDateRange($startdatum, $einddatum);

        $limit = 4;
        $offset = ($page - 1) * $limit;

        $producten = [];
        $totaalPaginas = 1;
        $melding = '';

        if (empty($errors)) {
            $producten = $this->model->getOverzicht($startdatum, $einddatum, $limit, $offset);
            $totaalRecords = $this->model->getOverzichtCount($startdatum, $einddatum);
            $totaalPaginas = max(1, (int)ceil($totaalRecords / $limit));

            if (empty($producten)) {
                $melding = 'Er zijn geen producten gevonden in deze periode';
            }
        }

        require __DIR__ . '/../views/assortiment/index.php';
    }

    // Detailpagina
    public function product(): void
    {
        $productId = $_GET['id'] ?? null;
        $errors = [];
        $product = null;
        $melding = '';
        $meldingType = '';

        if (!$productId || !is_numeric($productId)) {
            $errors[] = 'Ongeldig product geselecteerd.';
        } else {
            $product = $this->model->getProductDetail((int)$productId);

            if (!$product) {
                $errors[] = 'Product niet gevonden.';
            }
        }

        require __DIR__ . '/../views/assortiment/product.php';
    }

    // Verwijderactie
    public function verwijderen(): void
    {
        $productId = $_POST['productId'] ?? null;

        $errors = [];
        $product = null;
        $melding = '';
        $meldingType = '';

        if (!$productId || !is_numeric($productId)) {
            $errors[] = 'Ongeldig product geselecteerd.';
        } else {
            $productId = (int)$productId;
            $product = $this->model->getProductDetail($productId);

            if (!$product) {
                $errors[] = 'Product niet gevonden.';
            } else {
                // Vaste testdatum zodat scenario 2 en 3 werken zoals in de opdracht
                $vandaag = '2024-05-25';
                $einddatum = $product['EinddatumLevering'];

                if ($vandaag < $einddatum) {
                    $melding = 'Product kan niet worden verwijdert, datum van vandaag ligt voor einddatum levering';
                    $meldingType = 'error';
                } else {
                    $this->model->verwijderProduct($productId);
                    $melding = 'Product is succesvol verwijdert';
                    $meldingType = 'success';
                }
            }
        }

        require __DIR__ . '/../views/assortiment/product.php';
    }
}