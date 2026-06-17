<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ShopifyService
{
    public function createProduct(array $data)
    {
        $query = <<<'GRAPHQL'
mutation ProductCreate($product: ProductCreateInput!) {
  productCreate(product: $product) {
    product {
      id
      title
    }
    userErrors {
      field
      message
    }
  }
}
GRAPHQL;

        $variables = [

            'product' => [

                'title' => $data['title'],

                'productType' => $data['product_type'],

                'vendor' => $data['vendor'],
            ]
        ];

        return Http::withHeaders([

            'X-Shopify-Access-Token' =>
                config('shopify.access_token'),

            'Content-Type' => 'application/json'

        ])->post(

            'https://' .config('shopify.store_url') .'/admin/api/2025-01/graphql.json',

            [
                'query' => $query,
                'variables' => $variables
            ]

        )->json();
    }
}