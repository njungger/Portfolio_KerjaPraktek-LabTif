<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\fasilitas;
use App\Models\laboratorium;
use Filament\Resources\Form;
use App\Models\Fasilitas_Lab;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\FasilitasLabResource\Pages;
use App\Filament\Resources\FasilitasLabResource\RelationManagers;

class FasilitasLabResource extends Resource
{
    protected static ?string $model = Fasilitas_Lab::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    protected static ?string $navigationLabel = '[relasi] Fasilitas-Laboratorium';

    protected static ?string $modelLabel = 'relasi antara Fasilitas & Laboratorium';

    protected static ?string $navigationGroup = 'Fasilitas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                ->schema([
                    Select::make('id_fasilitas')->label('fasilitas')
                    ->options(fasilitas::all()->pluck('nama_fasilitas','id'))
                    ->searchable(),
                    Select::make('id_lab')->label('laboratorium')
                    ->options(laboratorium::all()->pluck('nama_lab','id'))
                    ->searchable(),
                    TextInput::make('jumlah')->integer(),
            ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('laboratorium.nama_lab')->searchable(),
                TextColumn::make('fasilitas.nama_fasilitas')->searchable(),
                TextColumn::make('jumlah')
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
            'index' => Pages\ListFasilitasLabs::route('/'),
            'create' => Pages\CreateFasilitasLab::route('/create'),
            'edit' => Pages\EditFasilitasLab::route('/{record}/edit'),
        ];
    }    
}
