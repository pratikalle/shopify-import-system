<?php

namespace App\Jobs;

use App\Models\ImportRecord;
use App\Models\Product;
use App\Models\Upload;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Services\ShopifyService;

class ProcessCsvJob implements ShouldQueue
{
    use Queueable;

    public int $uploadId;

    public int $tries = 3; 

    /**
     * Create a new job instance.
     */
    public function __construct(int $uploadId)
    {
        $this->uploadId = $uploadId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $upload = Upload::find($this->uploadId);

        if (!$upload) { 
            throw new Exception( "Upload record {$this->uploadId} not found." );
        }

        try {

            $upload->update([
                'status' => 1
            ]);

            $filePath = storage_path(
                'app/private/' . $upload->file_path
            );

            if (!file_exists($filePath)) {
                throw new Exception('CSV file not found.');
            }

            $handle = fopen($filePath, 'r');

            if (!$handle) {
                throw new Exception('Unable to open CSV.');
            }

            $headers = fgetcsv($handle);

            // $totalRecords = 0;

            while (($row = fgetcsv($handle)) !== false) {

                try{

                $rowData = array_combine(
                    $headers,
                    $row
                );

                $product = Product::updateOrCreate(
                    [
                        'variant_sku' => $rowData['Variant SKU']
                    ],

                    [
                    'upload_id' => $upload->id,
                    'handle' => $rowData['Handle'] ?? null,
                    'title' => $rowData['Title'] ?? null,
                    'body_html' => $rowData['Body HTML'] ?? null,
                    'vendor' => $rowData['Vendor'] ?? null,
                    'product_type' => $rowData['Product Type'] ?? null,
                    'tags' => $rowData['Tags'] ?? null,
                    'variant_price' => $rowData['Variant Price'] ?? null,
                    'variant_compare_at_price' => $rowData['Variant Compare At Price'] ?? null,
                    'inventory_qty' => $rowData['Variant Inventory Qty'] ?? 0,
                    'image_src' => $rowData['Image Src'] ?? null,
                    'image_alt_text' => $rowData['Image Alt Text'] ?? null,
                    'published' => isset($rowData['Published']) ? strtoupper($rowData['Published']) === 'TRUE' : null,
                    'variant_requires_shipping' =>
                        isset($rowData['Variant Requires Shipping'])
                            ? strtoupper($rowData['Variant Requires Shipping']) === 'TRUE'
                            : null,

                    'variant_taxable' =>
                        isset($rowData['Variant Taxable'])
                            ? strtoupper($rowData['Variant Taxable']) === 'TRUE'
                            : null,

                    'variant_inventory_tracker' =>
                        $rowData['Variant Inventory Tracker'] ?? null,

                    'variant_inventory_policy' =>
                        $rowData['Variant Inventory Policy'] ?? null,

                    'variant_fulfillment_service' =>
                        $rowData['Variant Fulfillment Service'] ?? null,

                    'variant_weight' =>
                        $rowData['Variant Weight'] ?? null,

                    'variant_weight_unit' =>
                        $rowData['Variant Weight Unit'] ?? null,

                    'image_position' =>
                        $rowData['Image Position'] ?? null,

                    'status' => 0
                ]);

                // $totalRecords++;

                \Log::info('Before Shopify Call');

                $shopifyService = app(ShopifyService::class);
                $response = $shopifyService->createProduct([
                    'title' => $product->title,
                    'product_type' => $product->product_type,
                    'vendor' => $product->vendor,
                ]);

                \Log::info('shopify id:'.$response['data']['productCreate']['product']['id']);

                if (isset($response['data']['productCreate']['product']['id'])) {
                    \Log::info('shopify id in:'.$response['data']['productCreate']['product']['id']);
                    $product->update([
                        'shopify_product_id' =>$response['data']['productCreate']['product']['id'],
                        'status' => 2
                    ]);
                }

                ImportRecord::create([
                    'upload_id' => $upload->id,
                    'product_id' => $product->id,
                    'status' => 1,
                    'error_message' => null
                ]);

                }catch (\Exception $e) {

                    ImportRecord::create([
                        'upload_id' => $upload->id,
                        'product_id' => 0,
                        'status' => 2,
                        'error_message' => $e->getMessage()
                    ]);

                    continue;
                }
            }

            fclose($handle);

            $upload->update([
                'status' => 2,
                // 'total_records' => $totalRecords
            ]);

        } catch (Exception $e) {

            $upload->update([
                'status' => 3
            ]);

            throw $e;
        }
    }
}
