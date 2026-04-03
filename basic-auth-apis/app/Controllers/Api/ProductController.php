<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;


use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;




class ProductController extends ResourceController
{

    /* 

        "title" required,
        "cost", required
        "description", optional but if provided then need to handle 
        "product_image"  optional but if provided need to handle ,
*/

    protected $modelName = "App\Models\ProductModel";
    protected $format = 'json';


    //====================== create product ===================

    public function addProduct()
    {
        try {
            $validationRules = [
                "title" => [
                    "rules" => "required|min_length[3]",
                    "errors" => [
                        "required" => "Product title is required",
                        "min_length" => "Title must be greater than 3 char"
                    ]
                ],
                "cost" => [
                    "rules" => "required|integer|greater_than[0]",
                    "errors" => [
                        "required" => "Product cost is required",
                        "integer" => "cost must be a integer value",
                        "greater_than" => "Product cost must be greater than 0 value"
                    ]
                ],

            ];


            if (!$this->validate($validationRules)) {

                return $this->fail($this->validator->getErrors());
            }


            $data = $this->request->getPost();

            $file = $this->request->getFile('product_image');

            if ($file && $file->isValid()) {
                $imageUrl = $this->uploadToCloudinary($file);
                $data['product_image'] = $imageUrl;
            }

            // print_r($data);


            $title = $data['title'];
            $cost = $data['cost'];
            $description = $data['description'] ?? "";
            $product_image = $data["product_image"] ?? "";



            $productdata = $this->model->insert([
                "title" => $title,

                "cost" => $cost,

                "description" => $description,

                "product_image" => $product_image

            ]);


            if (!$productdata) {
                return $this->respond([
                    "status" => false,
                    "message" => "Product insertion failed"
                ]);
            }


            return $this->respond([
                "status" => true,
                "message" => "Product stored successfully"
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                "status" => false,
                "message" => $e->getMessage()
            ]);
        };
    }

    //========================== List Product ===================

    public function listProduct()
    {
        try {
            $products = $this->model->findAll();

            return $this->respond([

                "status" => true,
                "message" => "Products list fetched successfully",
                "products" => $products
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                "status" => false,
                "message" => $e->getMessage()
            ]);
        }
    }

    //========================== Get Single =====================

    public function getSingleProduct($product_id)
    {
        try {
            $products = $this->model->find($product_id);

            if (!$products) {
                return $this->respond([
                    "status" => false,
                    "message" => "Product not found"
                ]);
            }
            return $this->respond([

                "status" => true,
                "message" => "Products list fetched successfully",
                "products" => $products
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                "status" => false,
                "message" => $e->getMessage()
            ]);
        }
    }


    //======================== update product ============

    public function updateProduct($product_id)
    {
        try {
            $product = $this->model->find($product_id);

            if (!$product) {
                return $this->respond([
                    "status" => false,
                    "message" => "Product not found"
                ]);
            }

            $data = $this->request->getPost();

            // $data = json_decode(file_get_contents("php://input"), true);

            if (empty($data)) {
                return $this->respond([
                    "status" => false,
                    "message" => "Nothing to update"
                ]);
            }

            $file = $this->request->getFile('product_image');

            if ($file && $file->isValid()) {
                $imageUrl = $this->uploadToCloudinary($file);
                $data['product_image'] = $imageUrl;
            }


            $updatedProduct = [

                "product_id" => $product_id,
                "title" => $data["title"] ?? $product["title"],
                "description" => $data["description"] ?? $product["description"],
                "cost" => $data["cost"] ?? $product["cost"],
                "product_image" => $data["product_image"] ?? $product["product_image"],
            ];


            $isUpdated = $this->model->update($product_id, $updatedProduct);

            if (!$isUpdated) {
                return $this->respond([
                    "status" => false,
                    "message" => "Product update failed"
                ]);
            }

            return $this->respond([
                "status" => true,
                "message" => "Product updated successfully"
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                "status" => false,
                "message" => $e->getMessage()
            ]);
        }
    }

    //======================= delete product =============

    public function deleteProduct($product_id)
    {
        try {


            $product = $this->model->find($product_id);

            if (!$product) {
                return $this->respond([
                    "status" => false,
                    "message" => "Product not found"
                ]);
            }


            $delete =  $this->model->delete($product_id);

            if (!$delete) {
                return $this->respond([
                    "status" => false,
                    "message" => "Product deletion failed"
                ]);
            }

            return $this->respond([
                "status" => true,
                "message" => "Product deleted successfully"
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                "status" => false,
                "message" => $e->getMessage()
            ]);
        }
    }



    //===================== Functions ========================


    //================ upload file ============


    private function uploadToCloudinary($file)
    {
        $cloudinary = new Cloudinary(
            Configuration::instance()
        );

        $upload = $cloudinary->uploadApi()->upload(
            $file->getTempName(),
            [
                "folder" => "students",
            ]
        );

        return $upload['secure_url'];
    }
}
