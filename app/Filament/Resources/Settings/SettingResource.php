<?php

namespace App\Filament\Resources\Settings;

use App\Filament\Resources\Settings\Pages\ManageSettings;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = 'Situs';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Pengaturan';

    protected static ?string $pluralModelLabel = 'Pengaturan situs';

    protected static ?string $recordTitleAttribute = 'label';

    // Daftar pengaturan tetap (dipakai langsung oleh tampilan), jadi hanya nilainya yang diubah.
    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('label')
                ->label('Pengaturan')
                ->disabled()
                ->dehydrated(false),
            Textarea::make('value')
                ->label('Isi')
                ->rows(4)
                ->helperText('Nomor WhatsApp ditulis tanpa tanda + atau spasi, mis. 6285224542593. Rekening bank: satu baris per bank, format "Bank | Atas nama | Nomor | Cabang".'),
            Textarea::make('value_en')
                ->label('Isi versi Inggris (opsional)')
                ->rows(4)
                ->helperText('Bila kosong, dipakai isi bahasa Indonesia.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id')
            ->columns([
                TextColumn::make('label')->label('Pengaturan')->searchable(),
                TextColumn::make('value')->label('Isi')->limit(70),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSettings::route('/'),
        ];
    }
}
