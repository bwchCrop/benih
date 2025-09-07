<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Pages\SettingsPage;
use App\Settings\FaqPageSettings;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;

class ManageFaqPage extends SettingsPage
{
    protected static ?string $navigationLabel = 'Manage FAQ';

    protected static ?string $navigationIcon = 'heroicon-o-cog';

    protected static string $settings = FaqPageSettings::class;

    protected static ?string $navigationGroup = 'page settings';

    protected static ?int $navigationSort = 2;

    protected function getFormSchema(): array
    {
        return [
            Section::make('FAQ')
                ->schema([
                    TextInput::make('title')
                        ->required(),
                    Fieldset::make('English')->schema([
                        RichEditor::make('description_en')
                            ->label('Description')
                            ->disableAllToolbarButtons()
                            ->required(),
                    ])->columns(1),
                    Fieldset::make('Indonesia')->schema([
                        RichEditor::make('description_id')
                            ->label('Description')
                            ->disableAllToolbarButtons()
                            ->required(),
                    ])->columns(1)
                ])
        ];
    }
}
