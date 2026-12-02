<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Riset;
use App\Models\laboratorium;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\RisetResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\RisetResource\RelationManagers;

class RisetResource extends Resource
{
    protected static ?string $model = Riset::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationLabel = 'Riset';

    protected static ?string $modelLabel = 'Riset';

    protected static ?string $navigationGroup = 'Laboratorium';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                ->schema([
                    TextInput::make('judul_riset'),
                    Select::make('id_lab')->label('laboratorium')
                    ->options(laboratorium::all()->pluck('nama_lab','id'))
                    ->searchable()
            ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul_riset')->searchable()->sortable(),
                TextColumn::make('laboratorium.nama_lab')->searchable()->sortable()
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
            // ->bulkActions([
            //     Tables\Actions\DeleteBulkAction::make(),
            // ]);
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
            'index' => Pages\ListRisets::route('/'),
            'create' => Pages\CreateRiset::route('/create'),
            'edit' => Pages\EditRiset::route('/{record}/edit'),
        ];
    }    
}
