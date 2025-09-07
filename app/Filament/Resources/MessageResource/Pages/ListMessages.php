<?php

namespace App\Filament\Resources\MessageResource\Pages;

use Closure;
use Filament\Pages\Actions;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\MessageResource;

class ListMessages extends ListRecords
{
    protected static string $resource = MessageResource::class;

    // protected function getTableRecordClassesUsing(): ?Closure
    // {
    //     return fn (Model $record) => !$record->read ? 'bg-red-300 hover:bg-red-50' : '';
    // }

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
