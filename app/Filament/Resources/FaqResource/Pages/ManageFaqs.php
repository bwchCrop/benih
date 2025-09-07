<?php

namespace App\Filament\Resources\FaqResource\Pages;

use Filament\Pages\Actions;
use Filament\Pages\Actions\EditAction;
use App\Filament\Resources\FaqResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Tables\Actions\Modal\Actions\Action;

class ManageFaqs extends ManageRecords
{
    protected static string $resource = FaqResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
