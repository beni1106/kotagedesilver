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
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-sparkles';

    protected static string|UnitEnum|null $navigationGroup = 'Toko';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Produk';

    protected static ?string $pluralModelLabel = 'Produk';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        // Dipakai juga oleh halaman Tambah dan Ubah (lewat HasWizard): satu langkah per layar, berurutan.
        return $schema->components([
            Wizard::make(static::steps())->skippable()->columnSpanFull(),
        ]);
    }

    /**
     * Langkah-langkah form produk, berurutan dari yang paling mendasar. Setiap langkah hanya menampilkan isian yang relevan dengan
     * jawaban sebelumnya (mis. satu ukuran berarti tidak ada daftar ukuran tambahan), sehingga tidak ada isian yang saling bertabrakan.
     *
     * @return array<int, Step>
     */
    public static function steps(): array
    {
        return [
            Step::make('Produk')
                ->icon('heroicon-o-identification')
                ->columns(2)
                ->schema([
                    TextInput::make('name')->label('Nama produk')->required()->maxLength(255)->columnSpanFull(),
                    TextInput::make('code')->label('Kode produk')->required()->maxLength(50)->unique(ignoreRecord: true)
                        ->helperText('Kode inilah yang disebut pembeli saat bertanya lewat WhatsApp.'),
                    Select::make('category_id')->label('Kategori')->relationship('category', 'name_id')->required()->searchable()->preload(),
                    Select::make('material')->label('Bahan')->options(Product::MATERIALS),
                ]),

            Step::make('Foto')
                ->icon('heroicon-o-photo')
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
                        ->helperText('Seret untuk mengubah urutan. Foto otomatis dikecilkan agar halaman cepat dibuka. Boleh dilewati dulu.'),
                ]),

            Step::make('Ukuran')
                ->icon('heroicon-o-banknotes')
                ->columns(2)
                ->schema([
                    Toggle::make('has_variants')
                        ->label('Produk ini punya lebih dari satu pilihan ukuran?')
                        ->helperText('Matikan bila hanya ada satu ukuran dan satu harga.')
                        ->default(false)
                        ->live()
                        ->columnSpanFull(),

                    // Satu ukuran
                    TextInput::make('price')->label('Harga')->numeric()->minValue(0)->prefix('Rp')
                        ->helperText('Kosongkan bila harga ditanyakan lewat WhatsApp (tampil "Hubungi kami").')
                        ->visible(fn (Get $get): bool => ! $get('has_variants')),
                    TextInput::make('dimensions')->label('Ukuran')->maxLength(100)->placeholder('mis. 16 cm × 8 cm')
                        ->visible(fn (Get $get): bool => ! $get('has_variants')),

                    // Banyak ukuran: masing-masing punya nama dan harga sendiri
                    Repeater::make('variants')
                        ->label('Daftar ukuran')
                        ->schema([
                            TextInput::make('label')->label('Nama ukuran')->required()->maxLength(100)->placeholder('mis. 50 x 30 cm'),
                            TextInput::make('price')->label('Harga')->numeric()->minValue(0)->prefix('Rp')
                                ->helperText('Kosongkan bila ditanyakan lewat WhatsApp.'),
                        ])
                        ->columns(2)
                        ->minItems(2)
                        ->defaultItems(2)
                        ->reorderable()
                        ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                        ->addActionLabel('Tambah ukuran')
                        ->columnSpanFull()
                        ->visible(fn (Get $get): bool => (bool) $get('has_variants')),

                    TextInput::make('weight')->label('Berat')->maxLength(100)->placeholder('mis. 12,5 gram'),
                ]),

            Step::make('Pre-order')
                ->icon('heroicon-o-clock')
                ->schema([
                    Radio::make('po_mode')
                        ->label('Apakah produk ini pre-order (PO)?')
                        ->options(fn (Get $get): array => array_filter([
                            'tidak' => 'Tidak, barang siap kirim',
                            'semua' => 'Ya, semua ukuran PO',
                            'sebagian' => $get('has_variants') ? 'Hanya ukuran tertentu yang PO' : null,
                        ]))
                        ->default('tidak')
                        ->live(),
                    CheckboxList::make('po_sizes')
                        ->label('Ukuran mana yang PO?')
                        ->options(fn (Get $get): array => collect((array) $get('variants'))
                            ->map(fn ($v) => $v['label'] ?? null)
                            ->filter()
                            ->mapWithKeys(fn ($label) => [$label => $label])
                            ->all())
                        ->visible(fn (Get $get): bool => $get('po_mode') === 'sebagian' && $get('has_variants')),
                    TextInput::make('preorder_note')
                        ->label('Keterangan PO')
                        ->maxLength(255)
                        ->placeholder('mis. Estimasi pengerjaan 14 hari kerja')
                        ->helperText('Tampil di halaman produk. Bila kosong, dipakai kalimat standar.')
                        ->visible(fn (Get $get): bool => in_array($get('po_mode'), ['semua', 'sebagian'], true)),
                ]),

            Step::make('Deskripsi')
                ->icon('heroicon-o-document-text')
                ->schema([
                    Textarea::make('description_id')->label('Deskripsi produk')->rows(6),
                    Section::make('Versi bahasa Inggris (boleh dikosongkan)')
                        ->collapsed()
                        ->schema([
                            Textarea::make('description_en')->label('Deskripsi')->rows(6),
                        ]),
                ]),

            Step::make('Tampilkan')
                ->icon('heroicon-o-eye')
                ->columns(2)
                ->schema([
                    Toggle::make('is_active')->label('Tampilkan di situs')->default(true),
                    Toggle::make('is_featured')->label('Produk pilihan di beranda'),
                    TextInput::make('sort_order')->label('Urutan')->numeric()->default(0)
                        ->helperText('Angka kecil tampil lebih awal. Biarkan 0 bila tidak perlu.'),
                ]),
        ];
    }

    /**
     * Isian bantu pada form (has_variants, po_mode, po_sizes) tidak ada di database. Dari record, tentukan nilai awalnya.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function hydrate(array $data): array
    {
        $variants = array_values((array) ($data['variants'] ?? []));
        $data['has_variants'] = count($variants) > 0;
        $data['po_sizes'] = collect($variants)->filter(fn ($v) => ! empty($v['is_preorder']))->pluck('label')->values()->all();
        $data['po_mode'] = ! empty($data['is_preorder']) ? 'semua' : (count($data['po_sizes']) ? 'sebagian' : 'tidak');

        return $data;
    }

    /**
     * Ubah isian form menjadi kolom database. Jawaban "satu ukuran" menghapus daftar ukuran lama, jawaban "tidak PO" menghapus catatan PO.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function normalize(array $data): array
    {
        $multi = (bool) ($data['has_variants'] ?? false);
        $mode = $data['po_mode'] ?? 'tidak';
        $poSizes = (array) ($data['po_sizes'] ?? []);

        if ($multi) {
            $data['variants'] = collect((array) ($data['variants'] ?? []))
                ->filter(fn ($v) => filled($v['label'] ?? null))
                ->map(fn ($v) => [
                    'label' => $v['label'],
                    'price' => filled($v['price'] ?? null) ? (int) $v['price'] : null,
                    'is_preorder' => $mode === 'sebagian' && in_array($v['label'], $poSizes, true),
                ])
                ->values()
                ->all();
            $data['price'] = null;      // harga diambil dari pilihan ukuran
            $data['dimensions'] = null; // ukuran ada di nama tiap pilihan
        } else {
            $data['variants'] = null;
        }

        $data['is_preorder'] = $mode === 'semua';
        if ($mode === 'tidak') {
            $data['preorder_note'] = null;
        }

        unset($data['has_variants'], $data['po_mode'], $data['po_sizes']);

        return $data;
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
                Filter::make('tanpa_foto')
                    ->label('Hanya yang belum punya foto')
                    ->toggle()
                    ->query(fn ($query) => $query->where(fn ($q) => $q->whereNull('images')->orWhere('images', '[]')->orWhere('images', ''))),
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