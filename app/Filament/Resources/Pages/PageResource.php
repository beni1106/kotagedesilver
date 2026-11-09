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

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Halaman';

    protected static ?string $pluralModelLabel = 'Halaman informasi';

    protected static ?string $recordTitleAttribute = 'title_id';

    // Halaman sudah terhubung ke menu dan footer, jadi hanya isinya yang boleh diubah.
    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()
                ->columnSpanFull()
                ->schema([
                    TextInput::make('slug')
                        ->label('Alamat halaman')
                        ->disabled()
                        ->dehydrated(false),
                    TextInput::make('title_id')->label('Judul (Indonesia)')->required()->maxLength(255),
                    TextInput::make('title_en')->label('Judul (Inggris)')->maxLength(255),
                    RichEditor::make('body_id')->label('Isi (Indonesia)'),
                    RichEditor::make('body_en')->label('Isi (Inggris)')
                        ->helperText('Bila kosong, pengunjung versi Inggris melihat isi bahasa Indonesia.'),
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
