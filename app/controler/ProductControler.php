<?php
require_once __DIR__ . '/../model/ProductModel.php';

class ProductControler {
    private $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
    }

    function findAllProductAction() {
        $produits = $this->productModel->findAllProduct();
        require_once __DIR__ . '/../view/FindAllProductView.php';
    }

    function addProductAction() {
        require_once __DIR__ . '/../view/AddProductView.php';
    }

    function insertProductAction() {
        $data = [
            'nom' => trim($_POST['nom'] ?? ''),
            'prix' => trim($_POST['prix'] ?? ''),
            'stock' => trim($_POST['stock'] ?? ''),
        ];

        $this->productModel->insertProduct($data);
        header("location: index.php");
    }

    function destroyProductAction() {
        $id = $_GET['id'] ?? 0;
        require_once __DIR__ . '/../view/DestroyProductView.php';
    }

    function deleteProductAction() {
        $this->productModel->deleteProduct($_GET['id'] ?? 0);
        header("location: index.php");
    }

    function editProductAction() {
        $id = $_GET['id'] ?? 0;
        $produit = $this->productModel->findProduct($id);
        require_once __DIR__ . '/../view/EditProductView.php';
    }

    function updateProductAction() {
        $this->productModel->updateProduct($_POST['id'] ?? 0, [
            'nom' => trim($_POST['nom'] ?? ''),
            'prix' => trim($_POST['prix'] ?? ''),
            'stock' => trim($_POST['stock'] ?? ''),
        ]);
        header("location: index.php");
    }
}


