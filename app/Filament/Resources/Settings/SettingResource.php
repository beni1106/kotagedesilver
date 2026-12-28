<?php

namespace App\Filament\Resources\Settings;

use App\Filament\Resources\Settings\Pages\ManageSettings;
use App\Models\Setting;
use App\Support\SettingLines;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Pengaturan';

    protected static ?string $pluralModelLabel = 'Kontak dan info toko';

    protected static ?string $navigationLabel = 'Kontak dan info toko';

    protected static ?string $recordTitleAttribute = 'label';

    /** Nama yang ramah untuk tiap pengaturan, menggantikan label teknis di database. */
    private const NAMES = [
        'whatsapp' => 'Nomor WhatsApp',
        'phone' => 'Nomor telepon / SMS',
        'email' => 'Alamat email',
        'address' => 'Alamat showroom',
        'company' => 'Nama perusahaan',
        'tagline' => 'Slogan situs',
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'couriers' => 'Kurir pengiriman',
        'banks' => 'Rekening bank',
        'shipping_services' => 'Paket layanan pengiriman',
    ];

    private const HINTS = [
        'whatsapp' => 'Awali dengan 62, tanpa tanda + dan tanpa spasi. Contoh: 6285224542593',
        'phone' => 'Tulis seperti yang ingin dibaca pengunjung. Contoh: 085224542593',
        'email' => 'Contoh: toko@kotagedesilver.com',
        'address' => 'Boleh lebih dari satu baris.',
        'instagram' => 'Salin alamat lengkap dari browser. Contoh: https://www.instagram.com/namaakun/',
        'facebook' => 'Salin alamat lengkap dari browser, diawali https://',
        'couriers' => 'Pisahkan dengan tanda titik tengah. Contoh: JNE · TIKI · Kargo udara',
    ];

    /** Pengaturan yang punya versi Inggris. */
    private const TRANSLATED = ['address', 'tagline', 'couriers'];

    public static function nameFor(?Setting $record): string
    {
        return self::NAMES[$record?->key] ?? (string) $record?->label;
    }

    // Daftar pengaturan tetap (dipakai langsung oleh tampilan), jadi hanya nilainya yang diubah.
    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        $is = fn (string ...$keys) => fn (?Setting $record): bool => in_array($record?->key, $keys, true);
        $plain = fn (?Setting $record): bool => ! in_array($record?->key, ['banks', 'shipping_services', 'address'], true);

        return $schema->columns(1)->components([
            TextInput::make('nama')
                ->label('Yang diubah')
                ->formatStateUsing(fn (?Setting $record) => self::nameFor($record))
                ->disabled()
                ->dehydrated(false),

            // Isian satu baris untuk kebanyakan pengaturan
            TextInput::make('value')
                ->label('Isi')
                ->required()
                ->maxLength(500)
                ->helperText(fn (?Setting $record) => self::HINTS[$record?->key] ?? null)
                ->rule(fn (?Setting $record) => $record?->key === 'whatsapp' ? 'regex:/^62\d{8,13}$/' : 'string')
                ->validationMessages(['regex' => 'Tulis dengan awalan 62, hanya angka, tanpa + dan spasi.'])
                ->visible($plain),
            Textarea::make('value_single')
                ->label('Isi')
                ->rows(3)
                ->visible($is('address'))
                ->helperText(self::HINTS['address']),

            // Rekening bank: form biasa, bukan teks dengan tanda |
            Repeater::make('banks_items')
                ->label('Daftar rekening')
                ->addActionLabel('Tambah rekening')
                ->itemLabel(fn (array $state): ?string => $state['bank'] ?? null)
                ->reorderable()
                ->schema([
                    TextInput::make('bank')->label('Nama bank')->placeholder('BCA')->required(),
                    TextInput::make('holder')->label('Atas nama')->required(),
                    TextInput::make('number')->label('Nomor rekening')->required()->helperText('Boleh memakai tanda strip.'),
                    TextInput::make('branch')->label('Cabang (boleh kosong)'),
                ])
                ->columns(2)
                ->visible($is('banks')),

            // Paket pengiriman
            Repeater::make('services_items')
                ->label('Daftar paket')
                ->addActionLabel('Tambah paket')
                ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                ->reorderable()
                ->schema([
                    TextInput::make('name')->label('Nama paket')->placeholder('Reguler')->required(),
                    TextInput::make('subtitle')->label('Kepanjangan atau julukan')->placeholder('Layanan ekspres'),
                    TextInput::make('eta')->label('Lama sampai')->placeholder('Jabodetabek 1-2 hari')->required(),
                    Toggle::make('standard')->label('Paket andalan toko (diberi tanda khusus)')->inline(false),
                    Textarea::make('note')->label('Keterangan singkat')->rows(2)->columnSpanFull(),
                    Section::make('Versi Inggris (boleh dikosongkan)')
                        ->collapsed()
                        ->columns(2)
                        ->columnSpanFull()
                        ->schema([
                            TextInput::make('subtitle_en')->label('Kepanjangan'),
                            TextInput::make('eta_en')->label('Lama sampai'),
                            Textarea::make('note_en')->label('Keterangan')->rows(2)->columnSpanFull(),
                        ]),
                ])
                ->columns(2)
                ->visible($is('shipping_services')),

            Section::make('Versi Inggris (boleh dikosongkan)')
                ->collapsed()
                ->description('Kalau kosong, pengunjung berbahasa Inggris melihat teks Indonesia.')
                ->schema([
                    Textarea::make('value_en')->label('Isi dalam bahasa Inggris')->rows(3),
                ])
                ->visible($is(...self::TRANSLATED)),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id')
            ->paginated(false)
            ->columns([
                TextColumn::make('label')
                    ->label('Pengaturan')
                    ->state(fn (Setting $record) => self::nameFor($record))
                    ->weight('semibold'),
                TextColumn::make('value')
                    ->label('Isi saat ini')
                    ->state(fn (Setting $record) => match ($record->key) {
                        'banks' => count(SettingLines::parseBanks($record->value)).' rekening',
                        'shipping_services' => count(SettingLines::parseServices($record->value)).' paket',
                        default => $record->value,
                    })
                    ->limit(70),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Ubah')
                    ->modalWidth('3xl')
                    ->modalHeading(fn (Setting $record) => 'Ubah: '.self::nameFor($record))
                    ->mutateRecordDataUsing(function (array $data, Setting $record): array {
                        return match ($record->key) {
                            'banks' => $data + ['banks_items' => SettingLines::parseBanks($record->value)],
                            'shipping_services' => $data + ['services_items' => SettingLines::parseServices($record->value, $record->value_en)],
                            'address' => $data + ['value_single' => $record->value],
                            default => $data,
                        };
                    })
                    ->mutateDataUsing(function (array $data, Setting $record): array {
                        switch ($record->key) {
                            case 'banks':
                                $data['value'] = SettingLines::composeBanks($data['banks_items'] ?? []);
                                break;
                            case 'shipping_services':
                                [$data['value'], $data['value_en']] = SettingLines::composeServices($data['services_items'] ?? []);
                                break;
                            case 'address':
                                $data['value'] = (string) ($data['value_single'] ?? '');
                                break;
                        }
                        unset($data['banks_items'], $data['services_items'], $data['value_single']);
                        if (array_key_exists('value_en', $data)) {
                            $data['value_en'] = filled($data['value_en']) ? $data['value_en'] : null;
                        }

                        return array_filter($data, fn ($v, $k) => $k === 'value_en' || $v !== null, ARRAY_FILTER_USE_BOTH);
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSettings::route('/'),
        ];
    }
}
