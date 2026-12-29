<?php

namespace App\Filament\Resources\Shipments;

use App\Filament\Resources\Shipments\Pages\ManageShipments;
use App\Models\Shipment;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class ShipmentResource extends Resource
{
    protected static ?string $model = Shipment::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-truck';

    protected static string|UnitEnum|null $navigationGroup = 'Toko';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Kiriman';

    protected static ?string $pluralModelLabel = 'Kiriman terakhir';

    protected static ?string $navigationLabel = 'Kiriman terakhir';

    protected static ?string $recordTitleAttribute = 'product_name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('product_name')->label('Produk yang dikirim')->required()->maxLength(255),
            TextInput::make('destination')
                ->label('Kota / negara tujuan')
                ->maxLength(255)
                ->helperText('Tulis kota saja. Jangan cantumkan nama atau alamat pembeli.'),
            TextInput::make('courier')
                ->label('Kurir')
                ->maxLength(100)
                ->datalist(['JNE', 'J&T', 'TIKI', 'POS Indonesia', 'SiCepat', 'DHL', 'FedEx']),
            DatePicker::make('shipped_on')->label('Tanggal kirim')->default(now()),
            TextInput::make('tracking_number')
                ->label('Nomor resi (hanya terlihat di admin)')
                ->maxLength(100)
                ->helperText('Tidak ditampilkan di situs.'),
            Toggle::make('is_public')->label('Tampilkan di situs')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('shipped_on', 'desc')
            ->columns([
                TextColumn::make('shipped_on')->label('Tanggal')->date('d M Y')->sortable(),
                TextColumn::make('product_name')->label('Produk')->searchable(),
                TextColumn::make('destination')->label('Tujuan'),
                TextColumn::make('courier')->label('Kurir'),
                TextColumn::make('tracking_number')->label('Resi')->copyable()->toggleable(),
                ToggleColumn::make('is_public')->label('Tampil'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageShipments::route('/'),
        ];
    }
}
