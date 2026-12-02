<?php

namespace App\Filament\Desk;

use App\Filament\Desk\NanakshahiDayResource\Pages;
use App\Models\NanakshahiDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NanakshahiDayResource extends Resource
{
    protected static ?string $model = NanakshahiDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Calendar';

    protected static ?string $modelLabel = 'Sikh Calendar';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('day_label')->label('Day')->required()->maxLength(180),
                Forms\Components\DatePicker::make('civil_on')->label('Civil date'),
                Forms\Components\Select::make('nanakshahi_month')->label('Month')->options(['cheth' => 'Cheth', 'vaisakh' => 'Vaisakh', 'jeth' => 'Jeth', 'harh' => 'Harh', 'sawan' => 'Sawan', 'bhadon' => 'Bhadon', 'assu' => 'Assu', 'katik' => 'Katik', 'maghar' => 'Maghar', 'poh' => 'Poh', 'magh' => 'Magh', 'phagun' => 'Phagun'])->required(),
                Forms\Components\TextInput::make('gurpurab')->label('Gurpurab')->required()->maxLength(180),
                Forms\Components\Toggle::make('announced')->label('Gurdwara announced'),
                Forms\Components\TextInput::make('sangat')->label('Sangat')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('day_label')->label('Day')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('civil_on')->label('Civil date')->date()->sortable(),
                Tables\Columns\TextColumn::make('nanakshahi_month')->label('Month')->badge()->searchable(),
                Tables\Columns\TextColumn::make('gurpurab')->label('Gurpurab')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('announced')->label('Gurdwara announced')->boolean(),
                Tables\Columns\TextColumn::make('sangat')->label('Sangat')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
