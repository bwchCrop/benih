<?php

namespace App\Filament\Pages;

use App\Settings\HomeSettings;
use Filament\Pages\SettingsPage;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Fieldset;

class ManageHome extends SettingsPage
{
    protected static ?string $navigationLabel = 'Manage Home';

    protected static ?string $navigationIcon = 'heroicon-o-cog';

    protected static string $settings = HomeSettings::class;

    protected static ?string $navigationGroup = 'page settings';

    protected static ?int $navigationSort = 1;

    protected function getFormSchema(): array
    {
        return [

            Section::make('Service')
                ->schema([
                    // General Service Settings
                    CuratorPicker::make('service_header_image')
                        ->label('Image')
                        ->required(),
                    Fieldset::make('English')->schema([
                        TextInput::make('service_title_en')
                            ->label('Title')
                            ->required(),
                        TextInput::make('service_subtitle_en')
                            ->label('Subtitle')
                            ->required(),
                    ])->columns(1),
                    Fieldset::make('Indonesian')->schema([
                        TextInput::make('service_title_id')
                            ->label('Title')
                            ->required(),
                        TextInput::make('service_subtitle_id')
                            ->label('Subtitle')
                            ->required(),
                    ])->columns(1),
                ]),

            Section::make('Why Us')
                ->schema([
                    CuratorPicker::make('why_image')
                        ->label('Image')
                        ->required(),
                    Fieldset::make('English')->schema([
                        TextInput::make('why_title_en')
                            ->label('Title')
                            ->required(),
                        RichEditor::make('why_description_en')
                            ->label('Description')
                            ->disableAllToolbarButtons()
                            ->required(),
                    ])->columns(1),
                    Fieldset::make('Indonesian')->schema([
                        TextInput::make('why_title_id')
                            ->label('Title')
                            ->required(),
                        RichEditor::make('why_description_id')
                            ->label('Description')
                            ->disableAllToolbarButtons()
                            ->required(),
                    ])->columns(1),
                ]),

            Section::make('Doctor')
                ->schema([
                    TextInput::make('doctor_url')
                        ->label('Doctor button url')
                        ->required(),
                    Fieldset::make('English')->schema([
                        TextInput::make('doctor_title_en')
                            ->label('Title')
                            ->required(),
                    ])->columns(1),
                    Fieldset::make('Indonesian')->schema([
                        TextInput::make('doctor_title_id')
                            ->label('Title')
                            ->required(),
                    ])->columns(1),
                ]),

            Section::make('Promotion')
                ->schema([
                    TextInput::make('promotion_url')
                        ->label('Promotion URL')
                        ->required(),
                    Fieldset::make('English')->schema([
                        TextInput::make('promotion_title_en')
                            ->label('Title')
                            ->required(),
                    ])->columns(1),
                    Fieldset::make('Indonesian')->schema([
                        TextInput::make('promotion_title_id')
                            ->label('Title')
                            ->required(),
                    ])->columns(1),
                ]),

        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        //? Make sure image not null to make it easier to handle later, because.... php, and setting page can't have null value
        $data['service_header_image'] ??= '';

        $data['service_1_image'] ??= '';
        $data['service_2_image'] ??= '';
        $data['service_3_image'] ??= '';
        $data['service_4_image'] ??= '';

        $data['why_image'] ??= '';



        return $data;
    }
}
