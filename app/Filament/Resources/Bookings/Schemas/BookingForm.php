<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->required(),
                Select::make('service_id')
                    ->relationship('service', 'name')
                    ->required(),
                Select::make('assigned_staff_id')
                    ->relationship('assignedStaff',
                        'name',
                        modifyQueryUsing: fn ($query) => $query->where('role', 'staff')
                    ),
                DateTimePicker::make('scheduled_at')
                    ->required(),
                TextInput::make('address')
                    ->required(),
                Textarea::make('notes')
                    ->columnSpanFull(),
                Select::make('status')
                    ->options(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'])
                    ->required()
                    ->default('pending'),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                Select::make('payment_method')
                    ->options([
                        'online' => 'Online',
                        'cash' => 'Cash',
                    ])
                    ->required(),
                TextInput::make('payment_status')
                    ->required()
                    ->default('unpaid'),
            ]);
    }
}
