<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;

/** Tambah produk: langkah demi langkah, harus berurutan (tiap langkah divalidasi sebelum lanjut). */
class CreateProduct extends CreateRecord
{
    use HasWizard;

    protected static string $resource = ProductResource::class;

    public function getSteps(): array
    {
        return ProductResource::steps();
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return ProductResource::normalize($data);
    }
}
