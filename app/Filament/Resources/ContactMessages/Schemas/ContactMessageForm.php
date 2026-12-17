<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabled()
                    ->required(),
                TextInput::make('email')
                    ->disabled()
                    ->required(),
                TextInput::make('subject')
                    ->disabled()
                    ->required(),
                Textarea::make('message')
                    ->disabled()
                    ->required()
                    ->rows(6),
            ]);
    }
}
