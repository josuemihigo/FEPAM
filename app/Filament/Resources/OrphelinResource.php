<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrphelinResource\Pages;
use App\Filament\Resources\OrphelinResource\RelationManagers;
use App\Models\Orphelin;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrphelinResource extends Resource
{
    protected static ?string $model = Orphelin::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                TextInput::make('nom'),
                TextInput::make('provenance'),
                DatePicker::make('age')->displayFormat('d/m/y')->label('date de naissance'),
                TextInput::make('ecole'),
                TextInput::make('description'),
                FileUpload::make('image'),
                DatePicker::make('date_entree')->label("Date d'entree"),
                Select::make('status')->options([
                    1=>'actives ',
                    0=>'blocke',
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                TextColumn::make('nom'),
                TextColumn::make('age'),
                TextColumn::make('description'),
                TextColumn::make('ecole'),
                TextColumn::make('date_entree'),
                TextColumn::make('image'),
                TextColumn::make('provenance'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListOrphelins::route('/'),
            'create' => Pages\CreateOrphelin::route('/create'),
            'edit' => Pages\EditOrphelin::route('/{record}/edit'),
        ];
    }
}
