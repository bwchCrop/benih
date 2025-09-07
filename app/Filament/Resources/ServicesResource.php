<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServicesResource\Pages;
use App\Filament\Resources\ServicesResource\RelationManagers;
use App\Models\Services;
use Illuminate\Support\Str;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Awcodes\Curator\Components\Tables\CuratorColumn;
use Closure;
use Filament\Forms;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServicesResource extends Resource
{
    use Translatable;

    protected static ?string $model = Services::class;

    protected static ?string $navigationGroup = 'data';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationIcon = 'heroicon-o-cog';

    public static function getTranslatableLocales(): array
    {
        return ['en', 'id'];
    }

    protected function getTableQuery(): Builder
    {
        return parent::getTableQuery()->with(['featured_image']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Service')
                    ->schema([
                        CuratorPicker::make('image')
                            ->label('Image')
                            ->constrained()
                            ->required(),
                        ColorPicker::make('color')
                            ->label('Color')
                            ->required(),
                        TextInput::make('text')
                            ->label('Text')
                            ->required()
                            ->reactive()
                            ->afterStateHydrated(function(Closure $get, Closure $set, ?string $state) {
                                if(!$get('is_slug_changed_manually') && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            })
                            ->afterStateUpdated(function(Closure $get, Closure $set, ?string $state) {
                                if(!$get('is_slug_changed_manually') && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->reactive()
                            ->disabled()
                            ->afterStateUpdated(function(Closure $set) {
                                $set('is_slug_changed_manually', true);
                            })
                            ->required(),
                        Hidden::make('is_slug_changed_manually')
                            ->default(false)
                            ->dehydrated(false),
                        RichEditor::make('description')
                            ->label('Description')
                            ->required(),
                        RichEditor::make('content')
                            ->label('Content')
                            ->required()
                    ]),
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('text')->label('Text'),
                CuratorColumn::make('image')->label('Image'),
                ColorColumn::make('color')->label('Color'),
                TextColumn::make('slug')->label('Slug'),
                TextColumn::make('description')->label('Description')
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateServices::route('/create'),
            'edit' => Pages\EditServices::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
