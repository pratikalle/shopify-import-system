@extends('layouts.app')

@section('content')

<h2 class="mb-4">
    Import Dashboard
</h2>

<div class="row mb-4">

    <div class="col-md-3">

        <div class="card text-bg-primary">

            <div class="card-body">

                <h5>Total Uploads</h5>

                <h2>
                    {{ $totalUploads }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card text-bg-success">

            <div class="card-body">

                <h5>Total Products</h5>

                <h2>
                    {{ $totalProducts }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card text-bg-info">

            <div class="card-body">

                <h5>Successful Imports</h5>

                <h2>
                    {{ $successfulImports }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card text-bg-danger">

            <div class="card-body">

                <h5>Failed Imports</h5>

                <h2>
                    {{ $failedImports }}
                </h2>

            </div>

        </div>

    </div>

</div>

<table class="table table-bordered table-striped">

    <thead>

        <tr>

            <th>Upload ID</th>

            <th>Product</th>

            <th>SKU</th>

            <th>Status</th>

            <th>Error Message</th>

            <th>Imported At</th>

        </tr>

    </thead>

    <tbody>

    @forelse($imports as $import)

        <tr>

            <td>
                {{ $import->upload_id }}
            </td>

            <td>
                {{ $import->product?->title }}
            </td>

            <td>
                {{ $import->product?->variant_sku }}
            </td>

            <td>

                @if($import->status == 1)

                    <span class="badge bg-success">
                        Successful
                    </span>

                @else

                    <span class="badge bg-danger">
                        Failed
                    </span>

                @endif

            </td>

            <td>
                {{ $import->error_message }}
            </td>

            <td>
                {{ $import->created_at }}
            </td>

        </tr>

    @empty

        <tr>

            <td colspan="6"
                class="text-center">

                No imports found

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

{{ $imports->links() }}

@endsection