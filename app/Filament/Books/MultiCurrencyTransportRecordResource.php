<?php

namespace App\Filament\Books;

use App\Filament\Books\MultiCurrencyTransportRecordResource\Pages;
use App\Models\MultiCurrencyTransportRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MultiCurrencyTransportRecordResource extends Resource
{
    protected static ?string $model = MultiCurrencyTransportRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Multi Currency Transport';

    protected static ?string $modelLabel = 'Multi Currency Transport';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('unit_code')->label('Unit')->required()->maxLength(180),
                Forms\Components\TextInput::make('plate_no')->label('Plate')->required()->maxLength(180),
                Forms\Components\Toggle::make('delivered')->label('Delivered'),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('unit_code')->label('Unit')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('plate_no')->label('Plate')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('delivered')->label('Delivered')->boolean(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
