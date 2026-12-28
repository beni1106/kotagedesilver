<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|UnitEnum|null $navigationGroup = 'Isi situs';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Halaman';

    protected static ?string $pluralModelLabel = 'Halaman situs';

    protected static ?string $navigationLabel = 'Halaman situs';

    protected static ?string $recordTitleAttribute = 'title_id';

    // Halaman sudah terhubung ke menu dan footer, jadi hanya isinya yang boleh diubah.
    public static function canCreate(): bool
    {
        return false;
    }

    /** Petunjuk di atas kolom isi untuk halaman yang tampilannya bergantung pada susunan isinya. */
    private static function bodyHint(?Page $page): ?string
    {
        return match ($page?->slug) {
            'cara-belanja' => 'Tulis kalimat pembuka, lalu langkah-langkahnya sebagai DAFTAR BERNOMOR (tombol 1. 2. 3. di atas), lalu kalimat penutup. Setiap nomor menjadi satu layar onboarding.',
            'pengiriman' => 'Paragraf pertama menjadi pembuka halaman. Mulai dari judul bagian (Heading) pertama, isinya tampil sebagai penjelasan bobot volumetrik. Paket layanan JNE diubah di menu Kontak dan info toko.',
            default => null,
        };
    }

    /** Cara Belanja wajib berisi daftar bernomor; tanpa itu onboarding diam-diam berubah menjadi halaman teks biasa. */
    private static function bodyRules(?Page $page): array
    {
        if ($page?->slug !== 'cara-belanja') {
            return [];
        }

        return [
            // Editor kaya teks menyimpan isi sebagai HTML (<ol>) atau sebagai struktur JSON (orderedList), tergantung tahap.
            // Kolom yang benar-benar kosong (mis. versi Inggris yang tidak diisi) tidak diperiksa.
            function (string $attribute, mixed $value, \Closure $fail): void {
                $flat = is_array($value) ? (string) json_encode($value) : (string) $value;
                $hasText = is_array($value) ? str_contains($flat, '"text"') : trim(strip_tags($flat)) !== '';

                if ($hasText && ! preg_match('/<ol|orderedList/', $flat)) {
                    $fail('Halaman Cara Belanja harus berisi daftar bernomor (tombol 1. 2. 3.). Tanpa itu, tampilan langkah demi langkah tidak muncul.');
                }
            },
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()
                ->columnSpanFull()
                ->schema([
                    TextInput::make('slug')
                        ->label('Alamat di browser')
                        ->prefix('/')
                        ->disabled()
                        ->dehydrated(false),
                    TextInput::make('title_id')->label('Judul halaman')->required()->maxLength(255),
                    RichEditor::make('body_id')
                        ->label('Isi halaman')
                        ->helperText(fn (?Page $record): ?string => self::bodyHint($record))
                        ->rules(fn (?Page $record): array => self::bodyRules($record)),
                ]),
            Section::make('Versi bahasa Inggris (boleh dikosongkan)')
                ->description('Bila kosong, pengunjung versi Inggris melihat teks Indonesia.')
                ->collapsed()
                ->columnSpanFull()
                ->schema([
                    TextInput::make('title_en')->label('Judul halaman')->maxLength(255),
                    RichEditor::make('body_en')
                        ->label('Isi halaman')
                        ->rules(fn (?Page $record): array => self::bodyRules($record)),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title_id')->label('Halaman')->searchable(),
                TextColumn::make('slug')->label('Alamat')->prefix('/'),
                TextColumn::make('updated_at')->label('Terakhir diubah')->since(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
