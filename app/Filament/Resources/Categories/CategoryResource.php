<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string|UnitEnum|null $navigationGroup = 'Toko';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Kategori';

    protected static ?string $pluralModelLabel = 'Kategori';

    protected static ?string $recordTitleAttribute = 'name_id';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name_id')->label('Nama kategori')->required()->maxLength(255),
            Select::make('group')
                ->label('Kelompok menu')
                ->options(Category::GROUPS)
                ->required()
                ->default('perhiasan')
                ->helperText('Menentukan kategori ini muncul di menu header yang mana.'),
            TextInput::make('sort_order')->label('Urutan')->numeric()->default(0)->helperText('Angka kecil tampil lebih awal.'),
            FileUpload::make('image')
                ->label('Foto kotak kategori di beranda (opsional)')
                ->image()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(10240)
                ->disk('public')
                ->directory('kategori')
                ->visibility('public')
                ->imageResizeMode('cover')
                ->imageResizeTargetWidth('800')
                ->imageResizeTargetHeight('800')
                ->helperText('Bila kosong, dipakai foto produk pertama di kategori ini.'),
            Section::make('Versi bahasa Inggris (boleh dikosongkan)')->collapsed()->schema([
                TextInput::make('name_en')->label('Nama kategori')->maxLength(255),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name_id')->label('Nama')->searchable(),
                TextColumn::make('name_en')->label('Nama (Inggris)'),
                TextColumn::make('group')
                    ->label('Kelompok menu')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => Category::GROUPS[$state] ?? $state),
                TextColumn::make('products_count')->label('Jumlah produk')->counts('products'),
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                // Kategori yang masih berisi produk tidak boleh dihapus.
                DeleteAction::make()->hidden(fn (Category $record) => $record->products()->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCategories::route('/'),
        ];
    }
}
