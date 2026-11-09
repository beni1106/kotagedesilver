<?php

namespace App\Filament\Resources\Slides;

use App\Filament\Resources\Slides\Pages\ManageSlides;
use App\Models\Slide;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class SlideResource extends Resource
{
    protected static ?string $model = Slide::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|UnitEnum|null $navigationGroup = 'Beranda';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Teks hero beranda';

    protected static ?string $pluralModelLabel = 'Teks hero beranda';

    protected static ?string $recordTitleAttribute = 'title_id';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Teks di beranda')
                ->description('Beranda memakai baris yang aktif dengan urutan paling kecil. Foto hero diambil otomatis dari kategori produk, jadi tidak perlu mengunggah foto di sini.')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('title_id')->label('Judul (Indonesia)')->required()->maxLength(255),
                    TextInput::make('title_en')->label('Judul (Inggris)')->maxLength(255),
                    Textarea::make('text_id')->label('Teks (Indonesia)')->rows(3),
                    Textarea::make('text_en')->label('Teks (Inggris)')->rows(3),
                    TextInput::make('button_label_id')->label('Tulisan tombol (Indonesia)')->maxLength(100),
                    TextInput::make('button_label_en')->label('Tulisan tombol (Inggris)')->maxLength(100),
                    TextInput::make('button_url')
                        ->label('Tautan tombol')
                        ->maxLength(500)
                        ->helperText('Alamat di situs ini, mis. /katalog atau /katalog/helm-ukir, atau alamat lengkap https://...')
                        ->columnSpanFull(),
                    TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                    Toggle::make('is_active')->label('Tampilkan')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title_id')->label('Judul')->searchable()->limit(50),
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
                ToggleColumn::make('is_active')->label('Tampil'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSlides::route('/'),
        ];
    }
}