<?php

namespace App\Filament\Resources\Articles;

use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Models\Article;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static string|UnitEnum|null $navigationGroup = 'Isi situs';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Artikel';

    protected static ?string $pluralModelLabel = 'Artikel';

    protected static ?string $recordTitleAttribute = 'title_id';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Artikel')
                ->columnSpanFull()
                ->schema([
                    TextInput::make('title_id')->label('Judul')->required()->maxLength(255),
                    TextInput::make('slug')
                        ->label('Alamat di browser (boleh dikosongkan)')
                        ->maxLength(255)
                        ->unique(ignoreRecord: true)
                        ->helperText('Kosongkan agar dibuat otomatis dari judul.'),
                    FileUpload::make('cover')
                        ->label('Foto sampul')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(10240)
                        ->disk('public')
                        ->directory('artikel')
                        ->visibility('public')
                        ->imageResizeMode('cover')
                        ->imageResizeTargetWidth('1600')
                        ->imageResizeTargetHeight('900'),
                    RichEditor::make('body_id')->label('Isi artikel')->required(),
                ]),
            Section::make('Versi bahasa Inggris (boleh dikosongkan)')
                ->description('Bila kosong, pengunjung versi Inggris melihat teks Indonesia.')
                ->collapsed()
                ->columnSpanFull()
                ->schema([
                    TextInput::make('title_en')->label('Judul')->maxLength(255),
                    RichEditor::make('body_en')->label('Isi artikel'),
                ]),
            Section::make('Penerbitan')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    Toggle::make('is_published')->label('Terbitkan')->default(true),
                    DateTimePicker::make('published_at')
                        ->label('Tanggal terbit')
                        ->helperText('Boleh diisi tanggal ke depan untuk menjadwalkan.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('cover')->label('Sampul')->disk('public'),
                TextColumn::make('title_id')->label('Judul')->searchable()->limit(60),
                TextColumn::make('published_at')->label('Terbit')->dateTime('d M Y')->sortable(),
                ToggleColumn::make('is_published')->label('Tampil'),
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
            'index' => ListArticles::route('/'),
            'create' => CreateArticle::route('/create'),
            'edit' => EditArticle::route('/{record}/edit'),
        ];
    }
}
