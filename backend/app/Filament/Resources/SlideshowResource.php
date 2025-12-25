<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SlideshowResource\Pages;
use App\Models\Slideshow;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class SlideshowResource extends Resource
{
    protected static ?string $model = Slideshow::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-presentation-chart-bar';

    protected static ?string $navigationLabel = 'Slideshows';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) =>
                                $set('slug', Str::slug($state))
                            ),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->rules(['alpha_dash']),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])->columns(2),

                Section::make('Panelflow Files')
                    ->description('Upload the exported files from Panelflow')
                    ->schema([
                        FileUpload::make('html_file')
                            ->label('HTML File')
                            ->required()
                            ->acceptedFileTypes(['text/html', '.html'])
                            ->disk('public')
                            ->directory(fn ($get) => 'slideshows/' . ($get('slug') ?: Str::uuid()))
                            ->preserveFilenames()
                            ->maxSize(10240),
                        FileUpload::make('css_files')
                            ->label('CSS Files')
                            ->multiple()
                            ->acceptedFileTypes(['text/css', '.css'])
                            ->disk('public')
                            ->directory(fn ($get) => 'slideshows/' . ($get('slug') ?: Str::uuid()))
                            ->preserveFilenames()
                            ->maxSize(5120)
                            ->maxFiles(5),
                        FileUpload::make('js_files')
                            ->label('JavaScript Files')
                            ->multiple()
                            ->acceptedFileTypes(['application/javascript', 'text/javascript', '.js'])
                            ->disk('public')
                            ->directory(fn ($get) => 'slideshows/' . ($get('slug') ?: Str::uuid()))
                            ->preserveFilenames()
                            ->maxSize(5120)
                            ->maxFiles(5),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->searchable()
                    ->copyable(),
                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Action::make('preview')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Slideshow $record): string => route('slideshow.preview', $record->slug))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSlideshows::route('/'),
            'create' => Pages\CreateSlideshow::route('/create'),
            'edit' => Pages\EditSlideshow::route('/{record}/edit'),
        ];
    }
}
