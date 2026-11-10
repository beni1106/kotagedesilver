<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-sparkles';

    protected static string|UnitEnum|null $navigationGroup = 'Katalog';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Produk';

    protected static ?string $pluralModelLabel = 'Produk';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi produk')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('name')
                        ->label('Nama produk')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('code')
                        ->label('Kode produk')
                        ->required()
                        ->maxLength(50)
                        ->unique(ignoreRecord: true),
                    Select::make('category_id')
                        ->label('Kategori')
                        ->relationship('category', 'name_id')
                        ->required()
                        ->searchable()
                        ->preload(),
                    TextInput::make('price')
                        ->label('Harga')
                        ->numeric()
                        ->minValue(0)
                        ->prefix('Rp')
                        ->helperText('Untuk produk satu ukuran. Kosongkan bila harga ditanyakan lewat WhatsApp (tampil "Hubungi kami"). Bila ada pilihan ukuran di bawah, harga diambil dari sana.'),
                    Select::make('material')
                        ->label('Bahan')
                        ->options(Product::MATERIALS),
                    TextInput::make('dimensions')
                        ->label('Ukuran')
                        ->maxLength(100)
                        ->placeholder('mis. 16 cm × 8 cm'),
                    TextInput::make('weight')
                        ->label('Berat')
                        ->maxLength(100)
                        ->placeholder('mis. 12,5 gram'),
                ]),

            Section::make('Pilihan ukuran (opsional)')
                ->description('Isi bila produk ini punya 2 ukuran atau lebih, masing-masing dengan harga sendiri. Kosongkan bila hanya satu ukuran.')
                ->columnSpanFull()
                ->schema([
                    Repeater::make('variants')
                        ->label('Ukuran')
                        ->schema([
                            TextInput::make('label')
                                ->label('Ukuran / varian')
                                ->required()
                                ->maxLength(100)
                                ->placeholder('mis. 50 x 30 cm'),
                            TextInput::make('price')
                                ->label('Harga')
                                ->numeric()
                                ->minValue(0)
                                ->prefix('Rp')
                                ->helperText('Kosongkan bila ditanyakan lewat WhatsApp.'),
                            Toggle::make('is_preorder')
                                ->label('PO untuk ukuran ini')
                                ->inline(false),
                        ])
                        ->columns(3)
                        ->defaultItems(0)
                        ->reorderable()
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                        ->addActionLabel('Tambah ukuran'),
                ]),

            Section::make('Pre-Order (PO)')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    Toggle::make('is_preorder')
                        ->label('Produk ini PO (berlaku untuk semua ukuran)')
                        ->helperText('Untuk PO hanya pada ukuran tertentu, aktifkan di pilihan ukuran di atas.'),
                    TextInput::make('preorder_note')
                        ->label('Keterangan PO')
                        ->maxLength(255)
                        ->placeholder('mis. Estimasi pengerjaan 14 hari kerja')
                        ->helperText('Tampil di halaman produk. Bila kosong, dipakai kalimat standar.'),
                ]),

            Section::make('Foto')
                ->columnSpanFull()
                ->schema([
                    FileUpload::make('images')
                        ->label('Foto produk')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(10240)
                        ->multiple()
                        ->reorderable()
                        ->maxFiles(8)
                        ->disk('public')
                        ->directory('produk')
                        ->visibility('public')
                        ->imageResizeMode('contain')
                        ->imageResizeTargetWidth('1600')
                        ->imageResizeTargetHeight('1600')
                        ->imageResizeUpscale(false)
                        ->helperText('Foto pertama menjadi foto utama. Seret untuk mengubah urutan. Foto otomatis dikecilkan agar halaman cepat dibuka.'),
                ]),

            Section::make('Deskripsi')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    Textarea::make('description_id')->label('Deskripsi (Indonesia)')->rows(6),
                    Textarea::make('description_en')->label('Deskripsi (Inggris, opsional)')->rows(6),
                ]),

            Section::make('Tampilan')
                ->columns(3)
                ->columnSpanFull()
                ->schema([
                    Toggle::make('is_active')->label('Tampilkan di situs')->default(true),
                    Toggle::make('is_featured')->label('Produk pilihan di beranda'),
                    TextInput::make('sort_order')
                        ->label('Urutan')
                        ->numeric()
                        ->default(0)
                        ->helperText('Angka kecil tampil lebih awal.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('images')->label('Foto')->disk('public')->limit(1)->square(),
                TextColumn::make('code')->label('Kode')->searchable()->sortable(),
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('category.name_id')->label('Kategori')->sortable(),
                TextColumn::make('price')->label('Harga')->money('IDR', locale: 'id')->placeholder('Hubungi kami')->sortable(),
                IconColumn::make('is_preorder')->label('PO')->boolean()->toggleable(),
                IconColumn::make('is_featured')->label('Pilihan')->boolean(),
                ToggleColumn::make('is_active')->label('Tampil'),
            ])
            ->filters([
                SelectFilter::make('category_id')->label('Kategori')->relationship('category', 'name_id'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}