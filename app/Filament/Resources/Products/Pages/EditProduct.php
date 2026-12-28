<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\EditRecord\Concerns\HasWizard;

/**
 * Ubah produk: langkah yang sama dengan Tambah, tetapi boleh lompat ke langkah mana pun, dan tombol Simpan selalu ada
 * di atas (tidak perlu berjalan sampai langkah terakhir hanya untuk mengganti harga).
 */
class EditProduct extends EditRecord
{
    use HasWizard;

    protected static string $resource = ProductResource::class;

    public function getSteps(): array
    {
        return ProductResource::steps();
    }

    protected function hasSkippableSteps(): bool
    {
        return true;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('simpan')
                ->label('Simpan perubahan')
                ->icon('heroicon-o-check')
                ->action('save'),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return ProductResource::hydrate($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return ProductResource::normalize($data);
    }
}
