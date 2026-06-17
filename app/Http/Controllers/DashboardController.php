<?php

namespace App\Http\Controllers;

use App\Models\ImportRecord;
use App\Models\Product;
use App\Models\Upload;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $imports = ImportRecord::with([
            'product',
            'upload'
        ])->latest()->paginate(20);

        $totalUploads = Upload::count();

        $totalProducts = Product::count();

        $successfulImports = ImportRecord::where('status',ImportRecord::STATUS_SUCCESS)->count();

        $failedImports = ImportRecord::where('status',ImportRecord::STATUS_FAILED)->count();

        return view(
            'dashboard.index',
            compact(
                'imports',
                'totalUploads',
                'totalProducts',
                'successfulImports',
                'failedImports'
            )
        );
    }
}
